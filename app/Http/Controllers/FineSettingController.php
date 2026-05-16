<?php

namespace App\Http\Controllers;

use App\Models\FineSetting;
use Dedoc\Scramble\Attributes\BodyParameter;
use Dedoc\Scramble\Attributes\Endpoint;
use Dedoc\Scramble\Attributes\Group;
use Dedoc\Scramble\Attributes\HeaderParameter;
use Dedoc\Scramble\Attributes\QueryParameter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

#[Group('4. Aturan Denda', 'Untuk mengatur berapa hari buku boleh dipinjam, toleransi telat, dan denda per hari.', weight: 4)]
#[HeaderParameter('Authorization', 'Isi dengan Bearer token dari hasil login.', required: true, example: 'Bearer TOKEN_ANDA')]
class FineSettingController extends Controller
{
    #[Endpoint(title: 'Lihat semua aturan denda', description: 'Menampilkan riwayat aturan denda yang pernah dibuat.')]
    #[QueryParameter('is_active', 'Filter aturan aktif atau tidak aktif.', required: false, example: true)]
    #[QueryParameter('sort_by', 'Urutkan berdasarkan: max_loan_days, grace_period_days, fine_per_day, created_at.', required: false, example: 'created_at')]
    #[QueryParameter('sort_dir', 'Arah urutan: asc atau desc.', required: false, example: 'desc')]
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'is_active' => ['nullable', 'boolean'],
            'sort_by' => ['nullable', Rule::in(['max_loan_days', 'grace_period_days', 'fine_per_day', 'created_at'])],
            'sort_dir' => ['nullable', Rule::in(['asc', 'desc'])],
        ]);

        return response()->json(
            FineSetting::query()
                ->when($request->has('is_active'), fn ($query) => $query->where('is_active', $request->boolean('is_active')))
                ->orderBy($filters['sort_by'] ?? 'created_at', $filters['sort_dir'] ?? 'desc')
                ->get()
        );
    }

    #[Endpoint(title: 'Lihat aturan denda yang aktif', description: 'Menampilkan aturan denda yang sedang dipakai untuk menghitung denda saat buku dikembalikan.')]
    public function current(): JsonResponse
    {
        return response()->json(FineSetting::current());
    }

    #[Endpoint(title: 'Tambah aturan denda', description: 'Membuat aturan denda baru. Jika dibuat aktif, aturan lama otomatis dinonaktifkan.')]
    #[BodyParameter('max_loan_days', 'Berapa hari buku boleh dipinjam.', example: 7)]
    #[BodyParameter('grace_period_days', 'Toleransi telat yang tidak dikenakan denda.', example: 2)]
    #[BodyParameter('fine_per_day', 'Denda per hari setelah toleransi habis.', example: 2000)]
    #[BodyParameter('is_active', 'Jadikan aturan ini sebagai aturan aktif.', required: false, example: true)]
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'max_loan_days' => ['required', 'integer', 'min:1'],
            'grace_period_days' => ['required', 'integer', 'min:0'],
            'fine_per_day' => ['required', 'numeric', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $data['is_active'] = $data['is_active'] ?? true;

        if ($data['is_active']) {
            FineSetting::query()->update(['is_active' => false]);
        }

        return response()->json(FineSetting::query()->create($data), 201);
    }

    #[Endpoint(title: 'Lihat detail aturan denda', description: 'Menampilkan satu aturan denda.')]
    public function show(FineSetting $fineSetting): JsonResponse
    {
        return response()->json($fineSetting);
    }

    #[Endpoint(title: 'Ubah aturan denda', description: 'Mengubah aturan denda. Jika diaktifkan, aturan lain otomatis dinonaktifkan.')]
    #[BodyParameter('max_loan_days', 'Berapa hari buku boleh dipinjam.', example: 7)]
    #[BodyParameter('grace_period_days', 'Toleransi telat yang tidak dikenakan denda.', example: 2)]
    #[BodyParameter('fine_per_day', 'Denda per hari setelah toleransi habis.', example: 2000)]
    #[BodyParameter('is_active', 'Jadikan aturan ini sebagai aturan aktif.', required: false, example: true)]
    public function update(Request $request, FineSetting $fineSetting): JsonResponse
    {
        $data = $request->validate([
            'max_loan_days' => ['required', 'integer', 'min:1'],
            'grace_period_days' => ['required', 'integer', 'min:0'],
            'fine_per_day' => ['required', 'numeric', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        if (($data['is_active'] ?? false) === true) {
            FineSetting::query()->whereKeyNot($fineSetting->getKey())->update(['is_active' => false]);
        }

        $fineSetting->update($data);

        return response()->json($fineSetting);
    }

    #[Endpoint(title: 'Hapus aturan denda', description: 'Menghapus aturan denda yang tidak dipakai.')]
    public function destroy(FineSetting $fineSetting): JsonResponse
    {
        $fineSetting->delete();

        return response()->json(['message' => 'Aturan denda berhasil dihapus.']);
    }
}
