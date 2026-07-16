<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class kurir extends Model
{
    use HasFactory;
    
    protected $fillable = ['nama', 'handphone', 'plat_nomor', 'level'];
}
