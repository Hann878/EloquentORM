<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    //satu siswa hanya memiliki 1 kartu
    public function card(){
        return $this->hasOne(StudentCard::class);
    }
    
    //satu siswa hanya memiliki 1 guru
    public function teacher(){
        return $this->belongsTo(Teacher::class);
    }

    //siswa bisa memiliki banyak mapel
    public function subjects(){
        return $this->belongsToMany(Subject::class);
    }
}
