<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessOwnerAccount extends Model
{
    protected $table = 'businessowneraccount';
    protected $primaryKey = 'business_id';
    public $timestamps = false;

    protected $fillable = [
        'signup_id',
        'business_name',
        'business_line',
        'business_address',
        'email',
        'status',
        'ownername'
    ];

    /**
     * Get the signup (Negosyo Center) that this business owner account belongs to
     */
    public function signup()
    {
        return $this->belongsTo(Signup::class, 'signup_id', 'signup_id');
    }
}
