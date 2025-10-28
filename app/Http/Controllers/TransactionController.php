<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    /**
     * Menampilkan semua transaksi
     */
    public function index()
    {
        $transactions = Transaction::with('user', 'book')->get();

        if ($transactions->isEmpty()) {
            return response()->json([
                "success" => true,
                "message" => "Resource data not found!"
            ], 200);
        }

        return response()->json([
            "success" => true,
            "message" => "Get all resources",
            "data" => $transactions
        ]);
    }

    /**
     * Menyimpan transaksi baru
     */
    public function store(Request $request)
    {
        // 1. Validasi request
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:books,id',
            'quantity' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'data' => $validator->errors()
            ], 422);
        }

        // 2. Generate order number unik
        $uniqueCode = 'ORD-' . strtoupper(Str::random(10));

        // 3. Ambil user yang sedang login
        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized!'
            ], 401);
        }

        // 4. Cari data buku dari request
        $book = Book::find($request->id);

        // 5. Cek stok buku
        if ($book->stock < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient stock!'
            ], 400);
        }

        // 6. Hitung total harga
        $total = $book->price * $request->quantity;

        // 7. Kurangi stok buku
        $book->stock -= $request->quantity;
        $book->save();

        // 8. Simpan data transaksi
        $transaction = Transaction::create([
            'order_number' => $uniqueCode,
            'user_id' => $user->id,
            'book_id' => $book->id,
            'total_amount' => $total
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Transaction successful!',
            'data' => $transaction
        ], 201);
    }
}