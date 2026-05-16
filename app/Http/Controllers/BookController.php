<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Dedoc\Scramble\Attributes\BodyParameter;
use Dedoc\Scramble\Attributes\Endpoint;
use Dedoc\Scramble\Attributes\Group;
use Dedoc\Scramble\Attributes\HeaderParameter;
use Dedoc\Scramble\Attributes\QueryParameter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

#[Group('2. Data Buku', 'Untuk mencatat buku yang dimiliki perpustakaan dan melihat stok yang masih tersedia.', weight: 2)]
#[HeaderParameter('Authorization', 'Isi dengan Bearer token dari hasil login.', required: true, example: 'Bearer TOKEN_ANDA')]
class BookController extends Controller
{
    #[Endpoint(title: 'Lihat daftar buku', description: 'Menampilkan buku yang sudah dicatat. Bisa dipakai untuk mencari judul, penulis, atau ISBN.')]
    #[QueryParameter('search', 'Kata kunci pencarian judul, penulis, atau ISBN.', required: false, example: 'Laskar')]
    #[QueryParameter('author', 'Filter berdasarkan nama penulis.', required: false, example: 'Andrea')]
    #[QueryParameter('published_year', 'Filter berdasarkan tahun terbit.', required: false, example: 2005)]
    #[QueryParameter('availability', 'Filter stok: available, empty, atau borrowed.', required: false, example: 'available')]
    #[QueryParameter('sort_by', 'Urutkan berdasarkan: title, author, published_year, stock, available_stock, created_at.', required: false, example: 'title')]
    #[QueryParameter('sort_dir', 'Arah urutan: asc atau desc.', required: false, example: 'asc')]
    #[QueryParameter('per_page', 'Jumlah data per halaman.', required: false, example: 15)]
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'author' => ['nullable', 'string', 'max:255'],
            'published_year' => ['nullable', 'integer', 'min:1000', 'max:2100'],
            'availability' => ['nullable', Rule::in(['available', 'empty', 'borrowed'])],
            'sort_by' => ['nullable', Rule::in(['title', 'author', 'published_year', 'stock', 'available_stock', 'created_at'])],
            'sort_dir' => ['nullable', Rule::in(['asc', 'desc'])],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $books = Book::query()
            ->when($filters['search'] ?? null, function ($query, string $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%")
                        ->orWhere('publisher', 'like', "%{$search}%")
                        ->orWhere('isbn', 'like', "%{$search}%");
                });
            })
            ->when($filters['author'] ?? null, fn ($query, string $author) => $query->where('author', 'like', "%{$author}%"))
            ->when($filters['published_year'] ?? null, fn ($query, int $year) => $query->where('published_year', $year))
            ->when($filters['availability'] ?? null, function ($query, string $availability) {
                match ($availability) {
                    'available' => $query->where('available_stock', '>', 0),
                    'empty' => $query->where('available_stock', 0),
                    'borrowed' => $query->whereColumn('available_stock', '<', 'stock'),
                };
            })
            ->orderBy($filters['sort_by'] ?? 'created_at', $filters['sort_dir'] ?? 'desc')
            ->paginate((int) ($filters['per_page'] ?? 15));

        return response()->json($books);
    }

    #[Endpoint(title: 'Tambah buku', description: 'Mencatat buku baru. Stok tersedia otomatis sama dengan stok awal.')]
    #[BodyParameter('title', 'Judul buku.', example: 'Laskar Pelangi')]
    #[BodyParameter('author', 'Nama penulis.', example: 'Andrea Hirata')]
    #[BodyParameter('publisher', 'Nama penerbit, boleh kosong.', required: false, example: 'Bentang Pustaka')]
    #[BodyParameter('published_year', 'Tahun terbit, boleh kosong.', required: false, example: 2005)]
    #[BodyParameter('isbn', 'Kode ISBN, boleh kosong.', required: false, example: '9789793062792')]
    #[BodyParameter('stock', 'Jumlah eksemplar buku.', example: 3)]
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate($this->rules());
        $data['available_stock'] = $data['stock'];

        return response()->json(Book::query()->create($data), 201);
    }

    #[Endpoint(title: 'Lihat detail buku', description: 'Menampilkan satu buku beserta riwayat peminjamannya.')]
    public function show(Book $book): JsonResponse
    {
        return response()->json($book->load('loans.member'));
    }

    #[Endpoint(title: 'Ubah data buku', description: 'Mengubah data buku. Stok tidak boleh dibuat lebih kecil dari jumlah buku yang sedang dipinjam.')]
    #[BodyParameter('title', 'Judul buku.', example: 'Laskar Pelangi')]
    #[BodyParameter('author', 'Nama penulis.', example: 'Andrea Hirata')]
    #[BodyParameter('publisher', 'Nama penerbit, boleh kosong.', required: false, example: 'Bentang Pustaka')]
    #[BodyParameter('published_year', 'Tahun terbit, boleh kosong.', required: false, example: 2005)]
    #[BodyParameter('isbn', 'Kode ISBN, boleh kosong.', required: false, example: '9789793062792')]
    #[BodyParameter('stock', 'Jumlah eksemplar buku.', example: 5)]
    public function update(Request $request, Book $book): JsonResponse
    {
        $data = $request->validate($this->rules($book));
        $borrowed = $book->stock - $book->available_stock;

        if ($data['stock'] < $borrowed) {
            return response()->json([
                'message' => 'Stok tidak boleh lebih kecil dari jumlah buku yang sedang dipinjam.',
            ], 422);
        }

        $data['available_stock'] = $data['stock'] - $borrowed;
        $book->update($data);

        return response()->json($book);
    }

    #[Endpoint(title: 'Hapus buku', description: 'Menghapus buku jika belum punya riwayat peminjaman.')]
    public function destroy(Book $book): JsonResponse
    {
        if ($book->loans()->exists()) {
            return response()->json(['message' => 'Buku yang sudah punya riwayat peminjaman tidak bisa dihapus.'], 422);
        }

        $book->delete();

        return response()->json(['message' => 'Buku berhasil dihapus.']);
    }

    private function rules(?Book $book = null): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'published_year' => ['nullable', 'integer', 'min:1000', 'max:2100'],
            'isbn' => ['nullable', 'string', 'max:30', Rule::unique('books', 'isbn')->ignore($book)],
            'stock' => ['required', 'integer', 'min:0'],
        ];
    }
}
