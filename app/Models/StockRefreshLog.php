<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockRefreshLog extends Model
{
    protected $table = 'stock_refresh_logs';

    public $timestamps = false;

    protected $fillable = [
        'menu_item_id',
        'old_qty',
        'new_qty',
        'type',
        'triggered_by',
        'refreshed_at',
    ];

    protected $casts = [
        'refreshed_at' => 'datetime',
    ];

    public function menuItem()
    {
        return $this->belongsTo(MenuItem::class, 'menu_item_id');
    }

    public function triggerUser()
    {
        return $this->belongsTo(User::class, 'triggered_by');
    }
}
