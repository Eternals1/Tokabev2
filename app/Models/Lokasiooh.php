<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Lokasiooh extends Model
{
    use HasFactory, HasTranslations;

    protected $guarded = ['id'];

    public $translatable = ['nama', 'deskripsi_lokasi'];

    // TAMBAHKAN INI: Supaya Laravel tahu kolom ini isinya JSON/Array
    protected $casts = [
        'nama' => 'array',
        'deskripsi_lokasi' => 'array',
    ];
}