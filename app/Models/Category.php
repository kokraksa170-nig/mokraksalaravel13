<?php

// Location: app/Models/Category.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';

    protected $primaryKey = 'categoryid';

    protected $fillable = [
        'categoryname',
        'description',
    ];

    public function products()
    {
        return $this->hasMany(Product::class, 'categoryid', 'categoryid');
    }
}