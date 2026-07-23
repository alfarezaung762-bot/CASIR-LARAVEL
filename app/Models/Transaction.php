<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaction extends Model
{
    use HasFactory;

    protected $table = 'transactions';

    protected $fillable = [
        'transaction_code',
        'cashier_id',
        'cashier_name_snap',
        'cashier_role_snap',
        'total_amount',
        'payment_method',
        'payment_status',
        'status',
        'notes',
        'is_deleted',
        'deleted_at',
        'deleted_by',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'is_deleted' => 'boolean',
        'deleted_at' => 'datetime',
    ];

    public function cashier()
    {
        return $this->belongsTo(Employee::class, 'cashier_id');
    }

    public function deleter()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function items()
    {
        return $this->hasMany(TransactionItem::class, 'transaction_id');
    }
}
