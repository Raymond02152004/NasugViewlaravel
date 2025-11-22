<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Event extends Model
{
  use HasFactory;

  protected $table = 'events';
  protected $primaryKey = 'event_id';
  public $incrementing = true;
  protected $keyType = 'int';
  public $timestamps = true;

  protected $fillable = [
    'signup_id',
    'certificate_id',
    'title',
    'category',
    'mode',
    'venue',
    'meeting_link',
    'start_at',
    'end_at',
    'resource_speaker',
    'target_audience',
    'budget',
    'funding_source',
    'description',
    'event_code',
    'status',
    'remark',
    'remark_reason',
    'remark_set_at',
  ];

  protected $casts = [
    'start_at'     => 'datetime',
    'end_at'       => 'datetime',
    'created_at'   => 'datetime',
    'updated_at'   => 'datetime',
    'remark_set_at'=> 'datetime',
    'budget'       => 'decimal:2',
  ];

  /**
   * Order newest first by created_at then PK.
   */
  public function scopeNewFirst($q)
  {
    $pk = $q->getModel()->getKeyName();
    return $q->orderByDesc('created_at')->orderByDesc($pk);
  }

  /**
   * Safe computed lifecycle status.
   * - If either date is missing (e.g., postponed/TBA), use stored status or default.
   * - Otherwise compute based on current time vs. schedule.
   */
  public function getStatusAttribute()
  {
    $now = Carbon::now();

    if (empty($this->start_at) || empty($this->end_at)) {
      // When dates are NULL (postponed/TBA), fall back to persisted status or a neutral default.
      $status = $this->attributes['status'] ?? 'Implementation';
      return $status === 'Implementation' ? 'For Implementation' : $status;
    }

    if ($now->lt($this->start_at)) {
      return 'For Implementation';
    }

    if ($now->between($this->start_at, $this->end_at)) {
      return 'Ongoing';
    }

    return 'Implemented';
  }

  // Relationships
  public function signup()
  {
    return $this->belongsTo(Signup::class, 'signup_id', 'signup_id');
  }

  public function certificate()
  {
    return $this->belongsTo(Certificate::class, 'certificate_id', 'certificate_id');
  }

  /**
   * Optional helper accessor for views:
   * Returns a human label for schedule when postponed/TBA.
   */
  public function getScheduleLabelAttribute(): string
  {
    if ($this->remark === 'Postponed' && (empty($this->start_at) || empty($this->end_at))) {
      return 'To be Announced';
    }

    if ($this->start_at && $this->end_at) {
      return $this->start_at->format('m/d/Y') . ' - ' . $this->end_at->format('m/d/Y');
    }

    return '—';
  }
}
