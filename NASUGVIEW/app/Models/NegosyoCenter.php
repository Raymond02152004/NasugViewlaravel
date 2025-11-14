<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NegosyoCenter extends Model
{
    use HasFactory;

    // ✅ Table name (kung hindi standard plural ni Laravel)
    protected $table = 'negosyo_center';

    // ✅ Primary key
    protected $primaryKey = 'negosyo_center_id';

    // ✅ Kung walang created_at / updated_at columns
    public $timestamps = false;

    // ✅ Allow mass assignment for these fields
    protected $fillable = [
        'municipality_id',
        'center_name',
        'address',
        'contact_person',   // ← label mo sa Blade: Negosyo Center Business Councilors
        'contact_number',
        'email_address',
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
