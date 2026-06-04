<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GrievanceHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'updated_by',
        'old_status',
        'new_status',
        'comment'
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
