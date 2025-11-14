<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permit extends Model
{
    use HasFactory;

    protected $table = 'permits';
    protected $primaryKey = 'permit_id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'signup_id',
        'business_id',
        'businessIdNo',
        'businessTin',
        'businessPermitNo',
        'dateIssued',
        'validUntil',
        'permit_image',
    ];

    protected $casts = [
        'dateIssued' => 'date',
        'validUntil' => 'date',
    ];

    /**
     * Get the signup (Negosyo Center) that this permit belongs to
     */
    public function signup()
    {
        return $this->belongsTo(Signup::class, 'signup_id', 'signup_id');
    }

    /**
     * Get the business owner account that this permit belongs to
     */
    public function businessOwner()
    {
        return $this->belongsTo(BusinessOwnerAccount::class, 'business_id', 'business_id');
    }
}