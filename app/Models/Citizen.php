<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Citizen extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'password',
        'email',
        'aadhaar',
        'gender',
        'dob',
        'state_id',
        'district_id',
        'block_id',
        'gp_id',
        'village',
        'pincode',
        'address',
        'is_verified',
        'citizen_code',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'dob' => 'date',
        'is_verified' => 'boolean',
    ];

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function block()
    {
        return $this->belongsTo(Block::class);
    }

    public function gp()
    {
        return $this->belongsTo(Gp::class);
    }
}
