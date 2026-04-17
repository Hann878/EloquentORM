<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    //sedangkan 1 guru bisa memiliki banyak siswa
    public function students(){
        return $this->hasMany(Student::class);
    }
}
