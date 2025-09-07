<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'alamat',
        'nomor_hp',
        'email',
        'kategori',
        'deskripsi',
        'foto_video',
        'status',
        'catatan_tindak_lanjut'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Sensor email untuk tampilan
     */
    public function getEmailSensorAttribute()
    {
        $email = $this->email;
        $atIndex = strpos($email, '@');
        if ($atIndex !== false) {
            $username = substr($email, 0, $atIndex);
            $domain = substr($email, $atIndex);
            
            if (strlen($username) > 2) {
                $sensor = substr($username, 0, 2) . str_repeat('*', strlen($username) - 2);
            } else {
                $sensor = substr($username, 0, 1) . str_repeat('*', strlen($username) - 1);
            }
            
            return $sensor . $domain;
        }
        
        return $email;
    }
}
