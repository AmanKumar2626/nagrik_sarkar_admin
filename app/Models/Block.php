<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Block extends Model
{
    use HasFactory;

    protected $fillable = ['district_id', 'name', 'code'];

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function gps()
    {
        return $this->hasMany(Gp::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}
