<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NegosyoCenter extends Model
{
    use HasFactory;

    // Table name (non-standard plural)
    protected $table = 'negosyo_center';

    // Primary key
    protected $primaryKey = 'negosyo_center_id';

    // No created_at / updated_at columns
    public $timestamps = false;

    // Mass assignable fields
    protected $fillable = [
        'municipality_id',
        'center_name',
        'address',
        'business_councilors',
        'provincial_director',
        'contact_number',
        'email_address',
        'signup_id',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Each Negosyo Center belongs to one Municipality
    public function municipality()
    {
        return $this->belongsTo(Municipality::class, 'municipality_id', 'municipality_id');
    }
}

