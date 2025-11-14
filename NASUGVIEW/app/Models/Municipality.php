<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Municipality extends Model
{
    // Dapat tumutugma sa database structure
    protected $table = 'table_municipality';
    protected $primaryKey = 'municipality_id';
    public $timestamps = false;

    protected $fillable = ['municipality_name', 'province_id'];

    // default page size kapag walang number sa paginate()
    protected $perPage = 6;
}
