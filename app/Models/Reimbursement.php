<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reimbursement extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'description',
        'category',
        'amount',
        'receipt_path',
        'status',
        'rejection_reason',
        'user_id',
    ];

    /**
     * A reimbursement belongs to a user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
