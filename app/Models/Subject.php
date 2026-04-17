<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    //dan mapel bisa dimiliki oleh banyak siswa
    public function students(){
        return $this->belongsToMany(Student::class);
    }
}
