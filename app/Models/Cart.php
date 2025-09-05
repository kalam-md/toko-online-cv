<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'price' => 'decimal:2',
        'sub_total' => 'decimal:2',
    ];

    /**
     * Get the product that owns the cart item.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the user that owns the cart item.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the formatted sub total attribute
     */
    public function getFormattedSubTotalAttribute()
    {
        return 'Rp ' . number_format($this->sub_total, 0, ',', '.');
    }

    /**
     * Get the formatted price attribute
     */
    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    /**
     * Calculate total for specific user
     */
    public static function getTotalForUser($userId)
    {
        return static::where('user_id', $userId)->sum('sub_total');
    }

    /**
     * Get item count for specific user
     */
    public static function getItemCountForUser($userId)
    {
        return static::where('user_id', $userId)->sum('qty');
    }
}
