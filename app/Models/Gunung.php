<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gunung extends Model
{
    use HasFactory;

    protected $table = 'gunung';
    protected $primaryKey = 'id_gunung';
    protected $fillable = [
        'nama_gunung',
        'lokasi',
        'ketinggian',
        'latitude',
        'longitude',
        'harga_simaksi',
        'deskripsi',
        'gambar',
    ];

    /**
     * Photo URL for this mountain, used by every page that shows one:
     * a curated large photo in images/gunung/hd/ when there is one for this mountain,
     * else the uploaded/seeded file in images/gunung/, else a neutral placeholder.
     */
    public function getGambarUrlAttribute(): string
    {
        $key = self::photoKey($this->nama_gunung);
        if ($key && is_file(public_path("images/gunung/hd/{$key}.jpg"))) {
            return asset("images/gunung/hd/{$key}.jpg");
        }
        if ($this->gambar && is_file(public_path('images/gunung/'.$this->gambar))) {
            return asset('images/gunung/'.$this->gambar);
        }

        return asset('images/gunung/default.jpg');
    }

    /** "Gunung Ciremai" -> "ciremai": the name without the "Gunung"/"Mount" prefix, slugged. */
    public static function photoKey(?string $name): ?string
    {
        $slug = \Illuminate\Support\Str::slug(preg_replace('/^\s*(gunung|gn\.?|mount|mt\.?)\s+/i', '', (string) $name));

        return $slug !== '' ? $slug : null;
    }

    // Relasi ke rute pendakian
    public function rutePendakian()
    {
         return $this->hasMany(\App\Models\RutePendakian::class, 'gunung_id', 'id_gunung');
    }

    // Relasi ke pendaftaran
    public function pendaftaran()
    {
        return $this->hasMany(Pendaftaran::class, 'id_gunung', 'id_gunung');
    }
}
