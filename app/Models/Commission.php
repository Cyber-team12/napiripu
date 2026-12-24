<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class Commission extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'commission_number', 'service_type', 'usage_type', 'type',
        'style', 'person_count', 'background', 'add_accessories', 'is_rush',
        'description', 'delivery_contact', 'preferred_deadline',
        'agreed_to_terms', 'agreed_at', 'reference_images',
        'base_price', 'background_fee', 'accessories_fee', 'rush_fee',
        'total_price', 'status', 'result_images', 'revision_count',
        'max_revisions', 'deadline_at', 'admin_notes', 'revision_notes',
    ];

    protected function casts(): array
    {
        return [
            'reference_images' => 'array',
            'result_images' => 'array',
            'add_accessories' => 'boolean',
            'is_rush' => 'boolean',
            'agreed_to_terms' => 'boolean',
            'agreed_at' => 'datetime',
            'preferred_deadline' => 'date:Y-m-d',
            'base_price' => 'integer',
            'background_fee' => 'integer',
            'accessories_fee' => 'integer',
            'rush_fee' => 'integer',
            'total_price' => 'integer',
            'person_count' => 'integer',
            'revision_count' => 'integer',
            'max_revisions' => 'integer',
            'deadline_at' => 'datetime',
        ];
    }

    /* ------------------------------------------------------------------ */
    /*  Relationships                                                     */
    /* ------------------------------------------------------------------ */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    /* ------------------------------------------------------------------ */
    /*  Static Methods                                                    */
    /* ------------------------------------------------------------------ */

    /**
     * Generate a unique commission number in COM-XXXXXX format.
     */
    public static function generateCommissionNumber(): string
    {
        do {
            $number = 'COM-' . strtoupper(Str::random(6));
        } while (static::where('commission_number', $number)->exists());

        return $number;
    }

    /* ------------------------------------------------------------------ */
    /*  Scopes                                                            */
    /* ------------------------------------------------------------------ */

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    public function scopePendingReview(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', 'accepted');
    }

    public function scopeInProgress(Builder $query): Builder
    {
        return $query->where('status', 'in_progress');
    }
}
