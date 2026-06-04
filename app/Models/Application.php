<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'citizen_id',
        'state_id',
        'district_id',
        'block_id',
        'gp_id',
        'title',
        'reference_no',
        'category_id',
        'department_id',
        'description',
        'document_path',
        'priority',
        'status',
        'assigned_to',
        'remarks',
        'submitted_at',
        'resolved_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    const STATUS_SUBMITTED = 'submitted';
    const STATUS_IN_REVIEW = 'in_review';
    const STATUS_ASSIGNED = 'assigned';
    const STATUS_RESOLVED = 'resolved';
    const STATUS_REJECTED = 'rejected';
    const STATUS_CLOSED = 'closed';

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {

            if (!$model->reference_no) {
                $model->reference_no = 'GRV-'.date('Y').'-'.strtoupper(uniqid());
            }

            if (!$model->submitted_at) {
                $model->submitted_at = now();
            }

            // Default status if not set
            if (!$model->status) {
                $model->status = self::STATUS_SUBMITTED;
            }
        });
    }

    public function citizen()
    {
        return $this->belongsTo(Citizen::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function assignedOfficer()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function histories()
    {
        return $this->hasMany(GrievanceHistory::class);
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


    public function markResolved()
    {
        $this->update([
            'status' => self::STATUS_RESOLVED,
            'resolved_at' => now(),
        ]);
    }

    public static function statuses(): array
    {
        return [
            self::STATUS_SUBMITTED,
            self::STATUS_IN_REVIEW,
            self::STATUS_ASSIGNED,
            self::STATUS_RESOLVED,
            self::STATUS_REJECTED,
            self::STATUS_CLOSED,
        ];
    }
}
