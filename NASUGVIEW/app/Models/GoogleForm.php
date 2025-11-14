<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoogleForm extends Model
{
    protected $primaryKey = 'google_form_id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'signup_id',
        'event_id',
    ];

    public function signup()
    {
        return $this->belongsTo(\App\Models\Signup::class, 'signup_id', 'signup_id');
    }

    public function event()
    {
        return $this->belongsTo(\App\Models\Event::class, 'event_id', 'event_id');
    }

    public function registrations()
    {
        return $this->hasMany(\App\Models\Registration::class, 'google_form_id', 'google_form_id');
    }
}
