<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCartRequest extends FormRequest
{
    public function authorize() { return true; }

    public function rules()
    {
        return [
            // Jika user kirim 0, arahkan mereka untuk menggunakan endpoint DELETE saja
            'quantity' => 'required|integer|min:1' 
        ];
    }
}
?>