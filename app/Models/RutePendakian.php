<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RutePendakian extends Model
{
    use HasFactory;

    protected $table = 'rute_pendakian';
    protected $primaryKey = 'id_rute';
    protected $fillable = ['gunung_id', 'nama_rute', 'deskripsi', 'harga'];

    /**
     * Photo URL for this route: images/rute/{gunung}-{rute}.jpg when the route has its own
     * photo (keyed by mountain too, since e.g. "Selo" is a route on both Merapi and Merbabu),
     * else the mountain's photo.
     */
    public function getGambarUrlAttribute(): string
    {
        $gunungKey = Gunung::photoKey($this->gunung?->nama_gunung);
        $ruteKey = \Illuminate\Support\Str::slug((string) $this->nama_rute);
        if ($gunungKey && $ruteKey !== '' && is_file(public_path("images/rute/{$gunungKey}-{$ruteKey}.jpg"))) {
            return asset("images/rute/{$gunungKey}-{$ruteKey}.jpg");
        }

        return $this->gunung?->gambar_url ?? asset('images/gunung/default.jpg');
    }

    // Relasi ke Gunung
    public function gunung()
    {
        return $this->belongsTo(Gunung::class, 'gunung_id', 'id_gunung');
    }

    // Relasi ke Pendaftaran
    public function pendaftaran()
    {
        return $this->hasMany(Pendaftaran::class, 'rute_pendakian_id', 'id_rute');
    }

}

