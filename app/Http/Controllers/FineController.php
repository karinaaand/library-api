<?php

namespace App\Http\Controllers;

use App\Models\Fine;
use Dedoc\Scramble\Attributes\Endpoint;
use Dedoc\Scramble\Attributes\Group;
use Dedoc\Scramble\Attributes\HeaderParameter;
use Dedoc\Scramble\Attributes\QueryParameter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

#[Group('6. Denda', 'Untuk melihat denda keterlambatan dan menandai denda sebagai sudah dibayar.', weight: 6)]
#[HeaderParameter('Authorization', 'Isi dengan Bearer token dari hasil login.', required: true, example: 'Bearer TOKEN_ANDA')]
class FineController extends Controller
{
    #[Endpoint(title: 'Lihat daftar denda', description: 'Menampilkan denda yang tercatat. Bisa difilter berdasarkan status unpaid atau paid.')]
    #[QueryParameter('search', 'Cari berdasarkan nama anggota atau judul buku.', required: false, example: 'Budi')]
    #[QueryParameter('status', 'Filter status denda: unpaid atau paid.', required: false, example: 'unpaid')]
    #[QueryParameter('member_id', 'Filter berdasarkan ID anggota.', required: false, example: 1)]
    #[QueryParameter('loan_id', 'Filter berdasarkan ID peminjaman.', required: false, example: 1)]
    #[QueryParameter('min_amount', 'Filter nominal denda minimal.', required: false, example: 2000)]
    #[QueryParameter('max_amount', 'Filter nominal denda maksimal.', required: false, example: 10000)]
    #[QueryParameter('paid_from', 'Filter tanggal bayar mulai dari.', required: false, example: '2026-05-01')]
    #[QueryParameter('paid_to', 'Filter tanggal bayar sampai.', required: false, example: '2026-05-31')]
    #[QueryParameter('sort_by', 'Urutkan berdasarkan: amount, status, paid_at, created_at.', required: false, example: 'amount')]
    #[QueryParameter('sort_dir', 'Arah urutan: asc atau desc.', required: false, example: 'desc')]
    #[QueryParameter('per_page', 'Jumlah data per halaman.', required: false, example: 15)]
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(['unpaid', 'paid'])],
            'member_id' => ['nullable', 'integer', 'exists:members,id'],
            'loan_id' => ['nullable', 'integer', 'exists:loans,id'],
            'min_amount' => ['nullable', 'numeric', 'min:0'],
            'max_amount' => ['nullable', 'numeric', 'min:0'],
            'paid_from' => ['nullable', 'date'],
            'paid_to' => ['nullable', 'date'],
            'sort_by' => ['nullable', Rule::in(['amount', 'status', 'paid_at', 'created_at'])],
            'sort_dir' => ['nullable', Rule::in(['asc', 'desc'])],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $fines = Fine::query()
            ->with('member', 'loan.book')
            ->when($filters['search'] ?? null, function ($query, string $search) {
                $query->where(function ($query) use ($search) {
                    $query->whereHas('member', function ($query) use ($search) {
                        $query->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })->orWhereHas('loan.book', function ($query) use ($search) {
                        $query->where('title', 'like', "%{$search}%")
                            ->orWhere('author', 'like', "%{$search}%")
                            ->orWhere('isbn', 'like', "%{$search}%");
                    });
                });
            })
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('status', $status))
            ->when($filters['member_id'] ?? null, fn ($query, int $memberId) => $query->where('member_id', $memberId))
            ->when($filters['loan_id'] ?? null, fn ($query, int $loanId) => $query->where('loan_id', $loanId))
            ->when($filters['min_amount'] ?? null, fn ($query, float $amount) => $query->where('amount', '>=', $amount))
            ->when($filters['max_amount'] ?? null, fn ($query, float $amount) => $query->where('amount', '<=', $amount))
            ->when($filters['paid_from'] ?? null, fn ($query, string $date) => $query->whereDate('paid_at', '>=', $date))
            ->when($filters['paid_to'] ?? null, fn ($query, string $date) => $query->whereDate('paid_at', '<=', $date))
            ->orderBy($filters['sort_by'] ?? 'created_at', $filters['sort_dir'] ?? 'desc')
            ->paginate((int) ($filters['per_page'] ?? 15));

        return response()->json($fines);
    }

    #[Endpoint(title: 'Lihat detail denda', description: 'Menampilkan detail denda, anggota, dan buku yang terlambat dikembalikan.')]
    public function show(Fine $fine): JsonResponse
    {
        return response()->json($fine->load('member', 'loan.book'));
    }

    #[Endpoint(title: 'Tandai denda sudah dibayar', description: 'Dipakai petugas setelah anggota membayar. Catatan denda tetap tersimpan sebagai riwayat.')]
    public function pay(Fine $fine): JsonResponse
    {
        if ($fine->status === 'paid') {
            return response()->json(['message' => 'Denda sudah dibayar.', 'fine' => $fine]);
        }

        $fine->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        return response()->json([
            'message' => 'Pembayaran denda berhasil dicatat.',
            'fine' => $fine->fresh()->load('member', 'loan.book'),
        ]);
    }
}
