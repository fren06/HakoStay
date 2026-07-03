<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceIssue extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'room_id',
        'reported_by',
        'issue_description',
        'issue_type',
        'priority',
        'status',
        'reported_at',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'reported_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function reportedBy()
    {
        return $this->belongsTo(User::class, 'reported_by');
    }
}
