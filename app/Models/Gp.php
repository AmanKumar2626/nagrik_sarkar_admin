<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Gp extends Model
{
    use HasFactory;

    protected $table = 'grampanchayat'; 

    protected $fillable = ['block_id','name'];

    public function block()
    {
        return $this->belongsTo(Block::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}
