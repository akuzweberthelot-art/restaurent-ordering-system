<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    const STATUS_PENDING = 'pending';
    const STATUS_PREPARING = 'preparing';
    const STATUS_READY = 'ready';
    const STATUS_SERVED = 'served';
    const STATUS_PAID = 'paid';

    const STATUSES = [
        self::STATUS_PENDING => 'Pending',
        self::STATUS_PREPARING => 'Preparing',
        self::STATUS_READY => 'Ready',
        self::STATUS_SERVED => 'Served',
        self::STATUS_PAID => 'Paid',
    ];

    protected $primaryKey = 'order_id';
    protected $fillable = [
        'cust_id',
        'order_date',
        'status',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'cust_id', 'cust_id');
    }

    public function details()
    {
        return $this->hasMany(OrderDetail::class, 'order_id', 'order_id');
    }

    public function getTotalAttribute()
    {
        return $this->details->sum(fn($d) => $d->quantity * ($d->item?->price ?? 0));
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function statusBadge(): string
    {
        $colors = [
            self::STATUS_PENDING => '#6c757d',
            self::STATUS_PREPARING => '#ffc107',
            self::STATUS_READY => '#17a2b8',
            self::STATUS_SERVED => '#28a745',
            self::STATUS_PAID => '#e94560',
        ];
        $color = $colors[$this->status] ?? '#6c757d';
        return "<span style=\"display:inline-block;padding:3px 10px;border-radius:10px;font-size:11px;font-weight:600;background:{$color}20;color:{$color};border:1px solid {$color}40;\">{$this->statusLabel()}</span>";
    }
}
