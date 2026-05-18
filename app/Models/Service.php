<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations; // 1. Tambahkan import ini di atas

class Service extends Model
{
    use HasFactory;
    use HasTranslations; // 2. Tambahkan trait ini di dalam class

    // 3. Daftarkan kolom bahasa Indonesianya di sini
    public $translatable = ['judul', 'deskripsi'];

    // Pastikan fillable kamu mencakup semua kolom (sesuaikan dengan yang sudah ada di file kamu)
    protected $fillable = [
        'judul', 
        'deskripsi', 
        'gambar', 
        'ikon', 
        'status', 
        'disetujui'
    ];
}