<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddToCartRequest extends FormRequest
{
    public function authorize() { return true; }

    public function rules()
    {
        return [
            // Produk harus ada di tabel products
            'product_id' => 'required|integer|exists:products,id', 
            // Minimal quantity adalah 1
            'quantity' => 'required|integer|min:1' 
        ];
    }
}
?>