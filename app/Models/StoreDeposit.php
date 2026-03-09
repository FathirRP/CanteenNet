<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreDeposit extends Model
{
    protected $fillable = [
        'store_id',
        'admin_id',
        'gross_amount',
        'tax_percent',
        'tax_amount',
        'net_amount',
        'period_start',
        'period_end',
        'items_sold',
        'notes',
        'status',
        'confirmed_at',
    ];

    protected function casts(): array
    {
        return [
            'gross_amount' => 'decimal:2',
            'tax_percent' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'net_amount' => 'decimal:2',
            'period_start' => 'date',
            'period_end' => 'date',
            'confirmed_at' => 'datetime',
        ];
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
