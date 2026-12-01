<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['whatsapp_number', 'address', 'map_embed_url', 'opening_hours'];

    protected function whatsappNumber(): Attribute
    {
        return Attribute::set(function (string $value): string {
            $digits = preg_replace('/\D/', '', $value);

            return str_starts_with($digits, '0') ? '62'.substr($digits, 1) : $digits;
        });
    }

    public static function current(): self
    {
        return static::firstOrFail();
    }

    public function whatsappUrl(?string $message = null): string
    {
        $url = 'https://wa.me/'.$this->whatsapp_number;

        return $message ? $url.'?text='.rawurlencode($message) : $url;
    }

    public function greetingUrl(): string
    {
        return $this->whatsappUrl('Halo kak, saya mau tanya tentang produk '.config('app.name'));
    }

    public function formattedNumber(): string
    {
        return preg_replace('/^(\d{2})(\d{3})(\d{4})(.*)$/', '+$1 $2 $3 $4', $this->whatsapp_number);
    }

    public static function mapSrcFromIframe(string $code): ?string
    {
        $pattern = '/^<iframe\s(?:[^>]*\s)?src="([^"]+)"[^>]*><\/iframe>$/i';

        if (! preg_match($pattern, trim($code), $matches)) {
            return null;
        }

        $src = html_entity_decode($matches[1]);

        return str_starts_with($src, 'https://www.google.com/maps/embed?') ? $src : null;
    }

    public function mapEmbedCode(): string
    {
        return '<iframe src="'.e($this->map_embed_url).'" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>';
    }
}
