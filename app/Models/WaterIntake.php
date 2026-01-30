<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class WaterIntake extends Model
{
    use HasFactory;

    protected $table = 'water_intake';

    protected $fillable = [
        'user_id',
        'amount_ml',
        'date',
    ];

    protected $casts = [
        'date' => 'date',
        'amount_ml' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
