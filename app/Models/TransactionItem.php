<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionItem extends Model
{
    protected $table = 'transaction_items';

    protected $fillable = [
        'transaction_id',
        'menu_item_id',
        'item_name_snap',
        'sell_price_snap',
        'cost_price_snap',
        'qty',
        'subtotal',
    ];

    protected $casts = [
        'sell_price_snap' => 'decimal:2',
        'cost_price_snap' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }

    public function menuItem()
    {
        return $this->belongsTo(MenuItem::class, 'menu_item_id');
    }
}
