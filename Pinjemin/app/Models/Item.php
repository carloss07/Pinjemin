<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    use HasFactory;

    protected $table = 'item';

    protected $fillable = [
        'IC',
        'nama',
        'jumlah',
        'type',
        'category_id',
        'location',
        'stock_total',
        'stock_available',
        'condition_status',
        'specifications',
        'photo_path',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'stock_total' => 'integer',
            'stock_available' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'IC');
    }
}