<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    use HasFactory;

    // جدول admins
    protected $table = 'admins';

    // الحقول اللي ممكن تتعبأ من mass assignment
    protected $fillable = [
        'username',
        'password',
    ];

    // ما خصناش timestamps إلا بغيتو
    // public $timestamps = true; // افتراضي true
}
