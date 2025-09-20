<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class LeaveRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'leave_type',
        'start_date',
        'end_date',
        'reason',
        'contact_availability',
        'handover_notes',
        'status',
        'days_requested',
        'approved_by',
        'approved_at',
        'rejection_reason'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'approved_at' => 'datetime',
    ];

    /**
     * Get the employee that made the leave request.
     */

    /**
     * Get the manager who approved the request.
     */
   

    /**
     * Calculate the number of days for this leave request.
     */
    public function getDaysAttribute()
    {
        return Carbon::parse($this->start_date)->diffInDays(Carbon::parse($this->end_date)) + 1;
    }

    /**
     * Check if the leave request can be cancelled.
     */
    public function canBeCancelled()
    {
        return $this->status === 'pending' && Carbon::parse($this->start_date)->isFuture();
    }

    /**
     * Get the status badge color.
     */
    public function getStatusColorAttribute()
    {
        switch ($this->status) {
            case 'approved':
                return 'green';
            case 'rejected':
                return 'red';
            case 'cancelled':
                return 'gray';
            default:
                return 'yellow';
        }
    }

    /**
     * Get formatted date range.
     */
    public function getFormattedDateRangeAttribute()
    {
        $start = Carbon::parse($this->start_date)->format('M j, Y');
        $end = Carbon::parse($this->end_date)->format('M j, Y');

        if ($this->start_date === $this->end_date) {
            return $start . ' (1 day)';
        }

        return $start . ' - ' . $end . ' (' . $this->days . ' days)';
    }

    /**
     * Scope for pending requests.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for approved requests.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope for current year requests.
     */
    public function scopeCurrentYear($query)
    {
        return $query->whereYear('start_date', Carbon::now()->year);
    }
}
