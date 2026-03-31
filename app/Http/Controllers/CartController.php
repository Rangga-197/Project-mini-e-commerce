<?php
namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\UpdateCartRequest;
use App\Http\Resources\CartItemResource;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // 1. Lihat isi cart & total price (Hanya untuk user yang sedang login)
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $cartItems = CartItem::with('product')->where('user_id', $userId)->get();

        // Hitung total price
        $totalPrice = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        return response()->json([
            'data' => CartItemResource::collection($cartItems),
            'total_price' => $totalPrice
        ]);
    }

    // 2. Tambah ke Cart
    public function store(AddToCartRequest $request)
    {
        $userId = $request->user()->id;
        $product = Product::find($request->product_id);

        // Cek apakah stok awal mencukupi
        if ($product->stock < $request->quantity) {
            return response()->json(['message' => 'Insufficient stock'], 400);
        }

        // Cek apakah produk sudah ada di cart user tersebut
        $cartItem = CartItem::where('user_id', $userId)
                            ->where('product_id', $product->id)
                            ->first();

        if ($cartItem) {
            // Jika sudah ada, tambahkan quantity-nya
            $newQuantity = $cartItem->quantity + $request->quantity;

            // Cek lagi apakah stok masih cukup dengan penambahan ini
            if ($product->stock < $newQuantity) {
                return response()->json(['message' => 'Insufficient stock for the requested total quantity'], 400);
            }

            $cartItem->update(['quantity' => $newQuantity]);
            $message = 'Cart quantity updated';
        } else {
            // Jika belum ada, buat item baru
            $cartItem = CartItem::create([
                'user_id' => $userId,
                'product_id' => $product->id,
                'quantity' => $request->quantity
            ]);
            $message = 'Item added to cart';
        }

        // Load relasi product agar Resource bisa merender dengan benar
        $cartItem->load('product');

        return response()->json([
            'message' => $message,
            'data' => new CartItemResource($cartItem)
        ], 200);
    }

    // 3. Update Quantity di Cart
    public function update(UpdateCartRequest $request, $id)
    {
        $userId = $request->user()->id;
        
        // Pastikan hanya bisa update cart miliknya sendiri
        $cartItem = CartItem::with('product')->where('user_id', $userId)->find($id);

        if (!$cartItem) {
            return response()->json(['message' => 'Cart item not found'], 404);
        }

        // Cek ketersediaan stok
        if ($cartItem->product->stock < $request->quantity) {
            return response()->json(['message' => 'Insufficient stock'], 400);
        }

        $cartItem->update(['quantity' => $request->quantity]);

        return response()->json([
            'message' => 'Cart item updated',
            'data' => new CartItemResource($cartItem)
        ]);
    }

    // 4. Hapus 1 item dari cart
    public function destroy(Request $request, $id)
    {
        $userId = $request->user()->id;
        
        // Pastikan hanya bisa hapus cart miliknya sendiri
        $cartItem = CartItem::where('user_id', $userId)->find($id);

        if (!$cartItem) {
            return response()->json(['message' => 'Cart item not found'], 404);
        }

        $cartItem->delete();

        return response()->json(['message' => 'Item removed from cart']);
    }

    // 5. Clear semua isi cart user tersebut
    public function clear(Request $request)
    {
        $userId = $request->user()->id;
        
        CartItem::where('user_id', $userId)->delete();

        return response()->json(['message' => 'Cart cleared successfully']);
    }
}
?>