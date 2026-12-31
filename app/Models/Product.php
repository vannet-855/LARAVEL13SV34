<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $primaryKey = 'productid';

    protected $fillable = [
        'productname',
        'price',
        'quantity',
        'description',
        'catid',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'catid', 'categoryid');
    }
}
