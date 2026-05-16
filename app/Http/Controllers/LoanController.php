<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Fine;
use App\Models\FineSetting;
use App\Models\Loan;
use App\Models\Member;
use Dedoc\Scramble\Attributes\BodyParameter;
use Dedoc\Scramble\Attributes\Endpoint;
use Dedoc\Scramble\Attributes\Group;
use Dedoc\Scramble\Attributes\HeaderParameter;
use Dedoc\Scramble\Attributes\QueryParameter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

#[Group('5. Peminjaman dan Pengembalian', 'Untuk mencatat anggota meminjam buku dan mengembalikan buku. Stok dan denda dihitung otomatis.', weight: 5)]
#[HeaderParameter('Authorization', 'Isi dengan Bearer token dari hasil login.', required: true, example: 'Bearer TOKEN_ANDA')]
class LoanController extends Controller
{
    #[Endpoint(title: 'Lihat daftar peminjaman', description: 'Menampilkan data peminjaman. Bisa difilter berdasarkan status borrowed atau returned.')]
    #[QueryParameter('search', 'Cari berdasarkan nama anggota atau judul buku.', required: false, example: 'Budi')]
    #[QueryParameter('status', 'Filter status peminjaman: borrowed atau returned.', required: false, example: 'borrowed')]
    #[QueryParameter('member_id', 'Filter berdasarkan ID anggota.', required: false, example: 1)]
    #[QueryParameter('book_id', 'Filter berdasarkan ID buku.', required: false, example: 1)]
    #[QueryParameter('borrowed_from', 'Filter tanggal pinjam mulai dari.', required: false, example: '2026-05-01')]
    #[QueryParameter('borrowed_to', 'Filter tanggal pinjam sampai.', required: false, example: '2026-05-31')]
    #[QueryParameter('due_from', 'Filter batas kembali mulai dari.', required: false, example: '2026-05-08')]
    #[QueryParameter('due_to', 'Filter batas kembali sampai.', required: false, example: '2026-06-08')]
    #[QueryParameter('returned_from', 'Filter tanggal kembali mulai dari.', required: false, example: '2026-05-12')]
    #[QueryParameter('returned_to', 'Filter tanggal kembali sampai.', required: false, example: '2026-06-12')]
    #[QueryParameter('sort_by', 'Urutkan berdasarkan: borrowed_at, due_at, returned_at, status, created_at.', required: false, example: 'due_at')]
    #[QueryParameter('sort_dir', 'Arah urutan: asc atau desc.', required: false, example: 'asc')]
    #[QueryParameter('per_page', 'Jumlah data per halaman.', required: false, example: 15)]
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(['borrowed', 'returned'])],
            'member_id' => ['nullable', 'integer', 'exists:members,id'],
            'book_id' => ['nullable', 'integer', 'exists:books,id'],
            'borrowed_from' => ['nullable', 'date'],
            'borrowed_to' => ['nullable', 'date'],
            'due_from' => ['nullable', 'date'],
            'due_to' => ['nullable', 'date'],
            'returned_from' => ['nullable', 'date'],
            'returned_to' => ['nullable', 'date'],
            'sort_by' => ['nullable', Rule::in(['borrowed_at', 'due_at', 'returned_at', 'status', 'created_at'])],
            'sort_dir' => ['nullable', Rule::in(['asc', 'desc'])],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $loans = Loan::query()
            ->with('member', 'book', 'fine')
            ->when($filters['search'] ?? null, function ($query, string $search) {
                $query->where(function ($query) use ($search) {
                    $query->whereHas('member', function ($query) use ($search) {
                        $query->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })->orWhereHas('book', function ($query) use ($search) {
                        $query->where('title', 'like', "%{$search}%")
                            ->orWhere('author', 'like', "%{$search}%")
                            ->orWhere('isbn', 'like', "%{$search}%");
                    });
                });
            })
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('status', $status))
            ->when($filters['member_id'] ?? null, fn ($query, int $memberId) => $query->where('member_id', $memberId))
            ->when($filters['book_id'] ?? null, fn ($query, int $bookId) => $query->where('book_id', $bookId))
            ->when($filters['borrowed_from'] ?? null, fn ($query, string $date) => $query->whereDate('borrowed_at', '>=', $date))
            ->when($filters['borrowed_to'] ?? null, fn ($query, string $date) => $query->whereDate('borrowed_at', '<=', $date))
            ->when($filters['due_from'] ?? null, fn ($query, string $date) => $query->whereDate('due_at', '>=', $date))
            ->when($filters['due_to'] ?? null, fn ($query, string $date) => $query->whereDate('due_at', '<=', $date))
            ->when($filters['returned_from'] ?? null, fn ($query, string $date) => $query->whereDate('returned_at', '>=', $date))
            ->when($filters['returned_to'] ?? null, fn ($query, string $date) => $query->whereDate('returned_at', '<=', $date))
            ->orderBy($filters['sort_by'] ?? 'created_at', $filters['sort_dir'] ?? 'desc')
            ->paginate((int) ($filters['per_page'] ?? 15));

        return response()->json($loans);
    }

    #[Endpoint(title: 'Catat peminjaman buku', description: 'Mencatat bahwa anggota meminjam buku. Sistem mengecek stok, membuat batas pengembalian, lalu mengurangi stok tersedia.')]
    #[BodyParameter('member_id', 'ID anggota yang meminjam.', example: 1)]
    #[BodyParameter('book_id', 'ID buku yang dipinjam.', example: 1)]
    #[BodyParameter('borrowed_at', 'Tanggal pinjam. Boleh kosong, otomatis hari ini.', required: false, example: '2026-05-01')]
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'book_id' => ['required', 'exists:books,id'],
            'borrowed_at' => ['nullable', 'date'],
        ]);

        $loan = DB::transaction(function () use ($data) {
            $member = Member::query()->lockForUpdate()->findOrFail($data['member_id']);
            $book = Book::query()->lockForUpdate()->findOrFail($data['book_id']);
            $setting = FineSetting::current();

            if ($member->status !== 'active') {
                abort(422, 'Anggota tidak aktif.');
            }

            if ($book->available_stock < 1) {
                abort(422, 'Buku tidak tersedia.');
            }

            $borrowedAt = isset($data['borrowed_at'])
                ? Carbon::parse($data['borrowed_at'])->startOfDay()
                : Carbon::today();

            $book->decrement('available_stock');

            return Loan::query()->create([
                'member_id' => $member->id,
                'book_id' => $book->id,
                'borrowed_at' => $borrowedAt,
                'due_at' => $borrowedAt->copy()->addDays($setting->max_loan_days),
                'status' => 'borrowed',
            ]);
        });

        return response()->json($loan->load('member', 'book'), 201);
    }

    #[Endpoint(title: 'Lihat detail peminjaman', description: 'Menampilkan detail peminjaman, termasuk anggota, buku, dan denda jika ada.')]
    public function show(Loan $loan): JsonResponse
    {
        return response()->json($loan->load('member', 'book', 'fine'));
    }

    #[Endpoint(title: 'Catat pengembalian buku', description: 'Mencatat buku sudah kembali. Sistem menambah stok. Jika terlambat, sistem membuat denda otomatis.')]
    #[BodyParameter('returned_at', 'Tanggal kembali. Boleh kosong, otomatis hari ini.', required: false, example: '2026-05-12')]
    public function returnBook(Request $request, Loan $loan): JsonResponse
    {
        $data = $request->validate([
            'returned_at' => ['nullable', 'date'],
        ]);

        $loan = DB::transaction(function () use ($loan, $data) {
            $loan = Loan::query()->with('book')->lockForUpdate()->findOrFail($loan->id);

            if ($loan->status === 'returned') {
                abort(422, 'Buku sudah dikembalikan.');
            }

            $returnedAt = isset($data['returned_at'])
                ? Carbon::parse($data['returned_at'])->startOfDay()
                : Carbon::today();

            $setting = FineSetting::current();
            $dueAt = $loan->due_at->copy()->startOfDay();
            $overdueDays = $returnedAt->greaterThan($dueAt) ? $dueAt->diffInDays($returnedAt) : 0;
            $chargedDays = max(0, $overdueDays - $setting->grace_period_days);
            $amount = $chargedDays * (float) $setting->fine_per_day;

            $loan->update([
                'returned_at' => $returnedAt,
                'status' => 'returned',
            ]);

            $loan->book->increment('available_stock');

            if ($amount > 0) {
                Fine::query()->create([
                    'loan_id' => $loan->id,
                    'member_id' => $loan->member_id,
                    'overdue_days' => $overdueDays,
                    'grace_period_days' => $setting->grace_period_days,
                    'charged_days' => $chargedDays,
                    'fine_per_day' => $setting->fine_per_day,
                    'amount' => $amount,
                    'status' => 'unpaid',
                ]);
            }

            return $loan;
        });

        return response()->json($loan->fresh()->load('member', 'book', 'fine'));
    }

    #[Endpoint(title: 'Hapus riwayat peminjaman', description: 'Menghapus riwayat peminjaman yang sudah selesai. Peminjaman aktif tidak bisa dihapus.')]
    public function destroy(Loan $loan): JsonResponse
    {
        if ($loan->status === 'borrowed') {
            return response()->json(['message' => 'Peminjaman aktif tidak bisa dihapus. Kembalikan buku dulu.'], 422);
        }

        $loan->delete();

        return response()->json(['message' => 'Riwayat peminjaman berhasil dihapus.']);
    }
}
