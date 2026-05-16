<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Dedoc\Scramble\Attributes\BodyParameter;
use Dedoc\Scramble\Attributes\Endpoint;
use Dedoc\Scramble\Attributes\Group;
use Dedoc\Scramble\Attributes\HeaderParameter;
use Dedoc\Scramble\Attributes\QueryParameter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

#[Group('3. Data Anggota', 'Untuk mencatat orang yang menjadi anggota perpustakaan.', weight: 3)]
#[HeaderParameter('Authorization', 'Isi dengan Bearer token dari hasil login.', required: true, example: 'Bearer TOKEN_ANDA')]
class MemberController extends Controller
{
    #[Endpoint(title: 'Lihat daftar anggota', description: 'Menampilkan anggota perpustakaan. Bisa dicari berdasarkan nama, email, atau nomor telepon.')]
    #[QueryParameter('search', 'Kata kunci pencarian nama, email, atau nomor telepon.', required: false, example: 'Budi')]
    #[QueryParameter('status', 'Filter status anggota: active atau inactive.', required: false, example: 'active')]
    #[QueryParameter('sort_by', 'Urutkan berdasarkan: name, email, status, created_at.', required: false, example: 'name')]
    #[QueryParameter('sort_dir', 'Arah urutan: asc atau desc.', required: false, example: 'asc')]
    #[QueryParameter('per_page', 'Jumlah data per halaman.', required: false, example: 15)]
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
            'sort_by' => ['nullable', Rule::in(['name', 'email', 'status', 'created_at'])],
            'sort_dir' => ['nullable', Rule::in(['asc', 'desc'])],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $members = Member::query()
            ->when($filters['search'] ?? null, function ($query, string $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%");
                });
            })
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('status', $status))
            ->orderBy($filters['sort_by'] ?? 'created_at', $filters['sort_dir'] ?? 'desc')
            ->paginate((int) ($filters['per_page'] ?? 15));

        return response()->json($members);
    }

    #[Endpoint(title: 'Tambah anggota', description: 'Mencatat anggota baru perpustakaan.')]
    #[BodyParameter('name', 'Nama anggota.', example: 'Budi')]
    #[BodyParameter('email', 'Email anggota. Harus unik.', example: 'budi@example.test')]
    #[BodyParameter('phone', 'Nomor telepon, boleh kosong.', required: false, example: '08123456789')]
    #[BodyParameter('address', 'Alamat anggota, boleh kosong.', required: false, example: 'Jl. Melati No. 10')]
    #[BodyParameter('status', 'Status anggota: active atau inactive.', required: false, example: 'active')]
    public function store(Request $request): JsonResponse
    {
        return response()->json(Member::query()->create($this->validated($request)), 201);
    }

    #[Endpoint(title: 'Lihat detail anggota', description: 'Menampilkan satu anggota beserta riwayat pinjaman dan dendanya.')]
    public function show(Member $member): JsonResponse
    {
        return response()->json($member->load('loans.book', 'fines'));
    }

    #[Endpoint(title: 'Ubah data anggota', description: 'Mengubah data anggota, misalnya nomor telepon, alamat, atau status.')]
    #[BodyParameter('name', 'Nama anggota.', example: 'Budi')]
    #[BodyParameter('email', 'Email anggota. Harus unik.', example: 'budi@example.test')]
    #[BodyParameter('phone', 'Nomor telepon, boleh kosong.', required: false, example: '08123456789')]
    #[BodyParameter('address', 'Alamat anggota, boleh kosong.', required: false, example: 'Jl. Melati No. 10')]
    #[BodyParameter('status', 'Status anggota: active atau inactive.', required: false, example: 'active')]
    public function update(Request $request, Member $member): JsonResponse
    {
        $member->update($this->validated($request, $member));

        return response()->json($member);
    }

    #[Endpoint(title: 'Hapus anggota', description: 'Menghapus anggota jika belum punya riwayat peminjaman.')]
    public function destroy(Member $member): JsonResponse
    {
        if ($member->loans()->exists()) {
            return response()->json(['message' => 'Anggota yang sudah punya riwayat peminjaman tidak bisa dihapus.'], 422);
        }

        $member->delete();

        return response()->json(['message' => 'Anggota berhasil dihapus.']);
    }

    private function validated(Request $request, ?Member $member = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('members', 'email')->ignore($member)],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'status' => ['sometimes', Rule::in(['active', 'inactive'])],
        ]);
    }
}
