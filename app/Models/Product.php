<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = ['name', 'description', 'photo', 'status'];

    protected $attributes = ['status' => 'tersedia'];

    public function sizes(): HasMany
    {
        return $this->hasMany(ProductSize::class)->orderBy('id');
    }

    public function isAvailable(): bool
    {
        return $this->status === 'tersedia';
    }

    public function canBeOrdered(): bool
    {
        return $this->isAvailable() && $this->sizes->isNotEmpty();
    }

    public function statusLabel(): string
    {
        return $this->isAvailable() ? 'Tersedia' : 'Habis';
    }

    public function defaultSize(): ?ProductSize
    {
        return $this->sizes->first();
    }

    public function photoUrl(): ?string
    {
        return $this->photo ? asset('storage/'.$this->photo) : null;
    }

    public function sizeRows(): array
    {
        $rows = $this->exists
            ? $this->sizes->map(fn ($size) => [
                'size' => $size->size,
                'sale_type' => $size->sale_type,
                'price' => $size->price,
            ])->all()
            : [];

        return $rows ?: [['size' => '', 'sale_type' => 'eceran', 'price' => '']];
    }
}
