<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VoterRegistration extends Model
{
    protected $fillable = [
        'user_id',
        'full_name',
        'dob',
        'gender',
        'address',
        'phone',
        'gov_id',
        'constituency',
        'photo',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}