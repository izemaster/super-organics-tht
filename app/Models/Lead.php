<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = ['name', 'email'];

    public function leadNotes()
    {
        return $this->hasMany(LeadNote::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }
}
