<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CertificateSetting extends Model
{
    protected $fillable = [
        'template_path',
        'certificate_code',
        'download_deadline',
        'unlimited_download',
        'is_active',

        // Layout nomor sertifikat
        'number_top',
        'number_right',
        'number_font_size',

        // Layout nama mahasiswa
        'name_top',
        'name_left',
        'name_font_size',

        // Layout deskripsi
        'description_top',
        'description_left',
        'description_width',
        'description_font_size',
    ];

    protected $casts = [
        'download_deadline' => 'datetime',
        'unlimited_download' => 'boolean',
        'is_active' => 'boolean',

        'number_top' => 'float',
        'number_right' => 'float',

        'name_top' => 'float',
        'name_left' => 'float',

        'description_top' => 'float',
        'description_left' => 'float',
        'description_width' => 'float',
    ];
}   