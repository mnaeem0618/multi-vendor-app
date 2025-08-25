<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Products_model extends Model
{
    use HasFactory;
    protected $table = 'products';


    protected $fillable = [
        'vendor_id',
        'product_code',
        'title',
        'image',
        'detail',
        'price',
        'status'
    ];

    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }
}
