<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

#[Fillable(['name', 'email', 'password', 'role', 'avatar'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function productReviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    /** Warna avatar otomatis: [latar, huruf]. Dipilih stabil dari email akun. */
    public const AVATAR_PALETTE = [
        ['#d7e1d3', '#26342d'],
        ['#f3d9cf', '#8a3b24'],
        ['#e5ddc8', '#5b4a1f'],
        ['#cfdde6', '#274456'],
        ['#e3d3e6', '#563a5c'],
        ['#cfe3dc', '#1f5143'],
        ['#f1e0b8', '#6b4a0b'],
        ['#d9d7ef', '#3a3870'],
    ];

    public function initials(): string
    {
        $words = preg_split('/\s+/u', trim($this->name), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $letters = collect($words)->take(2)->map(fn (string $word) => mb_substr($word, 0, 1));

        return mb_strtoupper($letters->implode('')) ?: '?';
    }

    /** @return array{0: string, 1: string} */
    public function avatarColors(): array
    {
        return self::AVATAR_PALETTE[crc32(mb_strtolower($this->email)) % count(self::AVATAR_PALETTE)];
    }

    /** URL gambar bila ada: foto unggahan user, atau gambar tetap untuk admin. Null = pakai avatar inisial. */
    public function avatarImageUrl(): ?string
    {
        if ($this->role === 'admin') {
            return asset('images/admin-avatar.svg');
        }

        return $this->avatar ? Storage::disk('public')->url($this->avatar) : null;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
