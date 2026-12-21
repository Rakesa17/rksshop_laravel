<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'harga',
        'deskripsi',
        'foto',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'harga' => 'integer',
        ];
    }

    /**
     * Format harga ke Rupiah (contoh: Rp 150.000).
     */
    protected function formattedHarga(): Attribute
    {
        return Attribute::make(
            get: fn () => 'Rp '.number_format((int) $this->harga, 0, ',', '.'),
        );
    }

    /**
     * Dapatkan URL publik foto jika file benar-benar tersedia di disk public.
     */
    protected function fotoUrl(): Attribute
    {
        return Attribute::make(
            get: function (): ?string {
                if (blank($this->foto)) {
                    return null;
                }

                if (! Storage::disk('public')->exists($this->foto)) {
                    return null;
                }

                return asset('storage/'.$this->foto);
            },
        );
    }

    /**
     * Scope pencarian produk berdasarkan nama.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $keyword = trim((string) $term);

        if ($keyword === '') {
            return $query;
        }

        return $query->where('nama', 'like', "%{$keyword}%");
    }
}
