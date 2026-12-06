<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable(['nama', 'deskripsi', 'harga', 'stok', 'gambar', 'kategori_id', 'dimensi', 'jenis_kayu', 'berat', 'galeri'])]
class Product extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'stok' => 'integer',
            'berat' => 'decimal:2',
            'galeri' => 'array',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'kategori_id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class)->latest();
    }

    public function getGambarUrlAttribute(): ?string
    {
        return $this->imageUrl($this->gambar);
    }

    public function getGaleriUrlsAttribute(): array
    {
        return collect(array_merge([$this->gambar], $this->galeri ?? []))
            ->filter()
            ->unique()
            ->map(fn (string $path) => $this->imageUrl($path))
            ->filter()
            ->values()
            ->all();
    }

    private function imageUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return filter_var($path, FILTER_VALIDATE_URL)
            ? $path
            : Storage::disk('public')->url($path);
    }
}
