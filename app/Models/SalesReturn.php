
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalesReturn extends Model
{
    protected $table = 'returns';

    protected $fillable = [
        'sale_id',
        'user_id',
        'approved_by',
        'return_number',
        'return_date',
        'reason',
        'total',
        'refund_amount',
        'refund_method',
        'status',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'return_date' => 'datetime',
            'approved_at' => 'datetime',
            'total' => 'decimal:2',
            'refund_amount' => 'decimal:2',
        ];
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ReturnItem::class, 'return_id');
    }
}
