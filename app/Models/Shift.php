<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Shift extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'shift_date',
        'shift_type',
        'start_time',
        'end_time',
        'notes',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'shift_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Available shift types
     */
    public const SHIFT_TYPES = [
        'morning' => 'Morning (6AM-2PM)',
        'afternoon' => 'Afternoon (2PM-10PM)',
        'evening' => 'Evening (6PM-2AM)',
        'night' => 'Night (10PM-6AM)',
    ];

    /**
     * Available shift statuses
     */
    public const SHIFT_STATUSES = [
        'scheduled' => 'Scheduled',
        'completed' => 'Completed',
        'missed' => 'Missed',
        'cancelled' => 'Cancelled',
    ];

    /**
     * Default shift times for each type
     */
    public const DEFAULT_SHIFT_TIMES = [
        'morning' => ['start' => '06:00', 'end' => '14:00'],
        'afternoon' => ['start' => '14:00', 'end' => '22:00'],
        'evening' => ['start' => '18:00', 'end' => '02:00'],
        'night' => ['start' => '22:00', 'end' => '06:00'],
    ];

    /**
     * Get the user that owns the shift.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope a query to only include shifts for a specific date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('shift_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include shifts for a specific month.
     */
    public function scopeForMonth($query, $year, $month)
    {
        return $query->whereYear('shift_date', $year)
                     ->whereMonth('shift_date', $month);
    }

    /**
     * Scope a query to only include shifts for a specific user.
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope a query to only include shifts of a specific type.
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('shift_type', $type);
    }

    /**
     * Scope a query to only include shifts with a specific status.
     */
    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Get shift duration in hours.
     */
    public function getDurationAttribute()
    {
        $start = Carbon::parse($this->start_time);
        $end = Carbon::parse($this->end_time);

        // Handle overnight shifts
        if ($end->lt($start)) {
            $end->addDay();
        }

        return $start->diffInHours($end);
    }

    /**
     * Get formatted shift time range.
     */
    public function getTimeRangeAttribute()
    {
        return $this->start_time->format('H:i') . ' - ' . $this->end_time->format('H:i');
    }

    /**
     * Check if shift is today.
     */
    public function getIsTodayAttribute()
    {
        return $this->shift_date->isToday();
    }

    /**
     * Check if shift is in the past.
     */
    public function getIsPastAttribute()
    {
        return $this->shift_date->isPast();
    }

    /**
     * Get shift type label.
     */
    public function getShiftTypeLabelAttribute()
    {
        return self::SHIFT_TYPES[$this->shift_type] ?? ucfirst($this->shift_type);
    }

    /**
     * Get status label.
     */
    public function getStatusLabelAttribute()
    {
        return self::SHIFT_STATUSES[$this->status] ?? ucfirst($this->status);
    }

    /**
     * Get the CSS class for the shift type.
     */
    public function getShiftTypeClassAttribute()
    {
        return 'shift-' . $this->shift_type;
    }

    /**
     * Auto-set shift times based on shift type when creating.
     */
    protected static function booted()
    {
        static::creating(function (Shift $shift) {
            if (empty($shift->start_time) && empty($shift->end_time) && isset(self::DEFAULT_SHIFT_TIMES[$shift->shift_type])) {
                $times = self::DEFAULT_SHIFT_TIMES[$shift->shift_type];
                $shift->start_time = $times['start'];
                $shift->end_time = $times['end'];
            }
        });
    }
}
