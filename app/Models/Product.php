<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public $timestamps = false; // Karena di SQL tidak ada created_at/updated_at
    protected $fillable = ['name', 'price', 'stock', 'description'];

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }
}
?>