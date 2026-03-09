<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_number',
        'total_amount',
        'status',
        'payment_status',
        'notes',
        'class_name',
        'pickup_time',
        'pickup_token',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public static function generateOrderNumber(): string
    {
        return 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
    }

    public static function generatePickupToken(): string
    {
        do {
            $token = str_pad(random_int(0, 9999), 4, '0', STR_PAD_LEFT);
        } while (self::where('pickup_token', $token)->whereNotIn('status', ['completed', 'cancelled'])->exists());

        return $token;
    }

    /**
     * Derive overall order status from per-item statuses.
     * Logic: use the "lowest" status among all items.
     */
    public function syncStatusFromItems(): void
    {
        $priority = ['pending' => 0, 'confirmed' => 1, 'preparing' => 2, 'ready' => 3, 'completed' => 4, 'cancelled' => 5];

        $items = $this->items()->get();
        if ($items->isEmpty()) return;

        // Exclude cancelled items from determining status (unless ALL are cancelled)
        $active = $items->where('status', '!=', 'cancelled');
        if ($active->isEmpty()) {
            $this->update(['status' => 'cancelled']);
            return;
        }

        // The overall status = the minimum (least progressed) active item status
        $minStatus = $active->sortBy(fn($i) => $priority[$i->status] ?? 0)->first()->status;
        $this->update(['status' => $minStatus]);
    }
}
