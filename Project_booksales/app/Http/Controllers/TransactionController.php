<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TransactionController extends Controller
{
    // ==========================================================
    // READ ALL (ADMIN ONLY)
    // ==========================================================
    public function index()
    {
        // Ambil semua transaksi + relasi (book dan customer)
        $transactions = Transaction::with(['book.author', 'book.genre', 'customer'])->get();

        if ($transactions->isEmpty()) {
            return response()->json([
                "success" => true,
                "message" => "Resource data not found"
            ], 200);
        }

        return response()->json([
            "success" => true,
            "message" => "Get All Resources",
            "data" => $transactions
        ], 200);
    }

    // ==========================================================
    // CREATE (CUSTOMER ONLY)
    // ==========================================================
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'book_id' => 'required|exists:books,id',
            'quantity' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'data' => $validator->errors()
            ], 422);
        }

        $uniqueCode = "ORD-" . strtoupper(uniqid());

        $user = auth('api')->user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        $book = Book::find($request->book_id);

        if ($book->stock < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Stock not enough'
            ], 400);
        }

        $totalAmount = $book->price * $request->quantity;

        $book->stock -= $request->quantity;
        $book->save();

        $transaction = Transaction::create([
            'order_number' => $uniqueCode,
            'customer_id' => $user->id,
            'book_id' => $request->book_id,
            'total_amount' => $totalAmount
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Transaction created successfully',
            'data' => $transaction
        ], 201);
    }

    // ==========================================================
    // SHOW (CUSTOMER ONLY)
    // ==========================================================
    public function show($id)
    {
        $transaction = Transaction::with(['book.author', 'book.genre', 'customer'])->find($id);

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Transaction retrieved successfully',
            'data' => $transaction
        ], 200);
    }

    // ==========================================================
    // UPDATE (CUSTOMER ONLY)
    // ==========================================================
    public function update(Request $request, $id)
{
    $transaction = Transaction::find($id);

    if (!$transaction) {
        return response()->json([
            'success' => false,
            'message' => 'Transaction not found'
        ], 404);
    }

    $validator = Validator::make($request->all(), [
        'book_id' => 'exists:books,id',
        'quantity' => 'integer|min:1'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validation error',
            'data' => $validator->errors()
        ], 422);
    }

    // Update langsung dari request
    $transaction->fill($request->only(['book_id', 'quantity']));

    // Ambil data buku terbaru (kalau book_id diganti)
    $book = Book::find($transaction->book_id);

    // Hitung ulang total amount
    $transaction->total_amount = $book->price * $transaction->quantity;

    $transaction->save();

    return response()->json([
        'success' => true,
        'message' => 'Transaction updated successfully',
        'data' => $transaction
    ]);
}


    // ==========================================================
    // DESTROY (ADMIN ONLY)
    // ==========================================================
    public function destroy($id)
    {
        $transaction = Transaction::find($id);

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction not found'
            ], 404);
        }

        $transaction->delete();

        return response()->json([
            'success' => true,
            'message' => 'Transaction deleted successfully'
        ], 200);
    }
}
