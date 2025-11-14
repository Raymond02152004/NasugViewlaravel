<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// app/Models/Region.php
class Region extends Model
{
    protected $table = 'table_region';
    protected $primaryKey = 'region_id';
    public $timestamps = false;

    protected $fillable = ['region_name', 'region_description'];

    // force default page size = 6 kapag may gumamit ng paginate() nang walang number
    protected $perPage = 6;
}

