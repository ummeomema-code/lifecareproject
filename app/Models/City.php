<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasFactory;

    protected $primaryKey = 'city_id';
    protected $fillable = ['city_name'];
    public function doctors()
{
    return $this->hasMany(Doctor::class, 'city_id', 'city_id');
}

}
