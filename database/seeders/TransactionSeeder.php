<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Book;
use Illuminate\Support\Str;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil user dan buku secara acak
        $user = User::inRandomOrder()->first();
        $book = Book::inRandomOrder()->first();

        // Pastikan data tersedia
        if (!$user || !$book) {
            $this->command->warn('User atau Book belum tersedia. Seeder dilewati.');
            return;
        }

        // Hitung total harga
        $quantity = 1;
        $total = $book->price * $quantity;

        // Buat transaksi
        Transaction::create([
            'order_number' => 'ORD-' . strtoupper(Str::random(10)),
            'user_id' => $user->id,
            'book_id' => $book->id,
            'total_amount' => $total,
        ]);
    }
}