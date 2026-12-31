<?php

// Location: app/Models/Product.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';

    protected $primaryKey = 'productid';

    protected $fillable = [
        'productname',
        'price',
        'quantity',
        'description',
        'categoryid',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    // Include 'amount' in the JSON (the table has no amount column)
    protected $appends = ['amount'];

    public function getAmountAttribute(): string
    {
        return number_format($this->price * $this->quantity, 2, '.', '');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'categoryid', 'categoryid');
    }
}