<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectContribution extends Model
{
    protected $fillable = [
        'project_id',
        'user_id',
        'amount',
        'proof_of_payment',
        'proof_path',
        'status',
        'confirmed_by',
        'confirmed_at',
        'donor_name',
        'donor_email',
        'donor_phone',
        'is_anonymous',
        'message',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'confirmed_at' => 'datetime',
        'is_anonymous' => 'boolean',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}