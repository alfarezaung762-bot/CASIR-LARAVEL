<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MenuItem extends Model
{
    use HasFactory;

    protected $table = 'menu_items';

    protected $fillable = [
        'name',
        'cost_price',
        'sell_price',
        'category_id',
        'photo_url',
        'description',
        'stock_qty',
        'stock_default_qty',
        'auto_refresh_enabled',
        'refresh_time',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'cost_price' => 'decimal:2',
        'sell_price' => 'decimal:2',
        'auto_refresh_enabled' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function stockRefreshLogs()
    {
        return $this->hasMany(StockRefreshLog::class, 'menu_item_id');
    }
}
