<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lomba extends Model
{
    protected $table = 'lombas';

    protected $fillable = [
        'slug',
        'nama',
        'tagline',
        'deskripsi',
        'kategori',
        'gambar',
        'buka_pendaftaran',
        'batas_pendaftaran',
        'cakupan',
        'ketentuan',
        'status',
        'dibuat_oleh',
    ];

    protected function casts(): array
    {
        return [
            'buka_pendaftaran' => 'datetime',
            'batas_pendaftaran' => 'datetime',
            'ketentuan' => 'array',
        ];
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function rts(): BelongsToMany
    {
        return $this->belongsToMany(
            Rt::class,
            'lomba_rt',
            'lomba_id',
            'rt_id'
        )->withTimestamps();
    }

    public function karya(): HasMany
    {
        return $this->hasMany(Karya::class, 'lomba_id');
    }
}
