<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentCard extends Model
{
    use HasFactory;

    //dan satu kartu hanya dimiliki oleh 1 siswa
    public function student(){
        return $this->belongsTo(Student::class);
    }
}
