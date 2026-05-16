<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LibraryApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_borrowing_and_returning_late_book_creates_fine(): void
    {
        $token = $this->postJson('/api/register', [
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'password',
        ])->assertCreated()->json('token.access_token');

        $headers = ['Authorization' => "Bearer {$token}"];

        $this->withHeaders($headers)->postJson('/api/fine-settings', [
            'max_loan_days' => 7,
            'grace_period_days' => 2,
            'fine_per_day' => 2000,
        ])->assertCreated();

        $bookId = $this->withHeaders($headers)->postJson('/api/books', [
            'title' => 'Laskar Pelangi',
            'author' => 'Andrea Hirata',
            'stock' => 1,
        ])->assertCreated()->json('id');

        $memberId = $this->withHeaders($headers)->postJson('/api/members', [
            'name' => 'Budi',
            'email' => 'budi@example.test',
        ])->assertCreated()->json('id');

        $loanId = $this->withHeaders($headers)->postJson('/api/loans', [
            'book_id' => $bookId,
            'member_id' => $memberId,
            'borrowed_at' => '2026-05-01',
        ])->assertCreated()->json('id');

        $this->withHeaders($headers)->postJson("/api/loans/{$loanId}/return", [
            'returned_at' => '2026-05-12',
        ])
            ->assertOk()
            ->assertJsonPath('fine.overdue_days', 4)
            ->assertJsonPath('fine.charged_days', 2)
            ->assertJsonPath('fine.amount', '4000.00');
    }

    public function test_token_can_be_refreshed_and_logged_out(): void
    {
        $token = $this->postJson('/api/register', [
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'password',
        ])->assertCreated()->json('token.access_token');

        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('email', 'admin@example.test');

        $newToken = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/refresh')
            ->assertOk()
            ->json('token.access_token');

        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/me')
            ->assertUnauthorized();

        $this->withHeader('Authorization', "Bearer {$newToken}")
            ->postJson('/api/logout')
            ->assertOk()
            ->assertJsonPath('message', 'Logout berhasil.');

        $this->withHeader('Authorization', "Bearer {$newToken}")
            ->getJson('/api/me')
            ->assertUnauthorized();
    }
}
