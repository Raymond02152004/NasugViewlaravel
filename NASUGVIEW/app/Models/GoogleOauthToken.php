<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class GoogleOauthToken extends Model
{
    // custom PK
    protected $primaryKey = 'google_oauth_token_id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = ['signup_id','access_token','refresh_token','expires_at','scopes'];
    protected $casts = ['expires_at' => 'datetime'];

    public function setAccessTokenAttribute($value)
    {
        $this->attributes['access_token'] = is_string($value) ? $value : json_encode($value);
    }

    public function getAccessTokenArrayAttribute(): array
    {
        return json_decode($this->access_token ?? '{}', true) ?: [];
    }

    public function isExpired(): bool
    {
        return !$this->expires_at || Carbon::now()->greaterThanOrEqualTo($this->expires_at);
    }

    public function signup()
    {
        return $this->belongsTo(\App\Models\Signup::class, 'signup_id', 'signup_id');
    }
}
