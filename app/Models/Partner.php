<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    protected $table = 'partner'; 
    protected $primaryKey = 'id_partner';
    public $timestamps = true;

    protected $fillable = [
        'nama_partner', 
        'alamat', 
        'email', 
        'no_telepon', 
        'logo'
    ];
}