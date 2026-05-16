<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Fine;
use App\Models\Loan;
use App\Models\Member;
use Dedoc\Scramble\Attributes\Endpoint;
use Dedoc\Scramble\Attributes\Group;
use Dedoc\Scramble\Attributes\HeaderParameter;
use Illuminate\Http\JsonResponse;

#[Group('7. Laporan Ringkas', 'Untuk melihat ringkasan cepat kondisi perpustakaan.', weight: 7)]
#[HeaderParameter('Authorization', 'Isi dengan Bearer token dari hasil login.', required: true, example: 'Bearer TOKEN_ANDA')]
class ReportController extends Controller
{
    #[Endpoint(title: 'Lihat ringkasan perpustakaan', description: 'Menampilkan jumlah buku, stok tersedia, anggota aktif, peminjaman aktif, dan total denda yang belum dibayar.')]
    public function summary(): JsonResponse
    {
        return response()->json([
            'books_total' => Book::query()->count(),
            'book_copies_total' => Book::query()->sum('stock'),
            'book_copies_available' => Book::query()->sum('available_stock'),
            'members_total' => Member::query()->count(),
            'active_members_total' => Member::query()->where('status', 'active')->count(),
            'active_loans_total' => Loan::query()->where('status', 'borrowed')->count(),
            'unpaid_fines_total' => Fine::query()->where('status', 'unpaid')->count(),
            'unpaid_fines_amount' => Fine::query()->where('status', 'unpaid')->sum('amount'),
        ]);
    }
}
