<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    /**
     * Get all transactions for the authenticated user.
     *
     * @group Transactions
     * @authenticated
     *
     * @response 200 {
     *   "message": "Data transaksi berhasil diambil.",
     *   "data": {
     *     "data": [
     *       {
     *         "id": 1,
     *         "invoice_number": "INV-ABCD1234",
     *         "total_price": 150000,
     *         "status": "pending",
     *         "items": []
     *       }
     *     ]
     *   }
     * }
     */
    public function index(Request $request)
    {
        $transactions = Transaction::with('items.product')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return response()->json([
            'message' => 'Data transaksi berhasil diambil.',
            'data'    => $transactions,
        ]);
    }

    /**
     * Create a new transaction (checkout).
     *
     * @group Transactions
     * @authenticated
     * @bodyParam items array required List of product IDs and quantities.
     * @bodyParam items[].product_id int required Product ID. Example: 1
     * @bodyParam items[].quantity int required Quantity. Example: 2
     *
     * @response 201 {
     *   "message": "Transaksi berhasil dibuat.",
     *   "data": { "id": 1, "invoice_number": "INV-ABCD1234", "total_price": 150000 }
     * }
     */
    public function store(Request $request)
    {
        $request->validate([
            'items'                  => 'required|array|min:1',
            'items.*.product_id'     => 'required|exists:products,id',
            'items.*.quantity'       => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            $totalPrice = 0;
            $itemsToCreate = [];

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);

                if ($product->stock < $item['quantity']) {
                    return response()->json([
                        'message' => "Stok produk '{$product->name}' tidak mencukupi.",
                    ], 422);
                }

                $subtotal = $product->price * $item['quantity'];
                $totalPrice += $subtotal;

                $itemsToCreate[] = [
                    'product_id' => $product->id,
                    'quantity'   => $item['quantity'],
                    'price'      => $product->price,
                ];

                $product->decrement('stock', $item['quantity']);
            }

            $transaction = Transaction::create([
                'user_id'     => $request->user()->id,
                'total_price' => $totalPrice,
                'status'      => 'pending',
            ]);

            $transaction->items()->createMany($itemsToCreate);
            DB::commit();

            return response()->json([
                'message' => 'Transaksi berhasil dibuat.',
                'data'    => $transaction->load('items.product'),
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Gagal membuat transaksi: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Show a single transaction detail.
     *
     * @group Transactions
     * @authenticated
     *
     * @response 200 {
     *   "message": "Detail transaksi.",
     *   "data": { "id": 1, "invoice_number": "INV-ABCD1234", "items": [] }
     * }
     */
    public function show(Request $request, Transaction $transaction)
    {
        if ($transaction->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        return response()->json([
            'message' => 'Detail transaksi.',
            'data'    => $transaction->load('items.product'),
        ]);
    }
}
