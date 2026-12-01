<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        "nama",
        "deskripsi",
        "service_id",
        "berat_kg",
        "harga",
        "aktif",
    ];

    protected function casts(): array
    {
        return [
            "berat_kg" => "decimal:2",
            "harga" => "decimal:0",
            "aktif" => "boolean",
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
