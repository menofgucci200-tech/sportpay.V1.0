<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Publication extends Model
{
    use HasFactory;

    protected $fillable = [
        'publisher_type',
        'publisher_id',
        'title',
        'description',
        'type',
        'amount',
        'currency',
        'due_date',
        'is_active',
        'metadata',
    ];

    protected $casts = [
        'amount'    => 'decimal:2',
        'due_date'  => 'date',
        'is_active' => 'boolean',
        'metadata'  => 'array',
    ];

    // ─── Relations ──────────────────────────────────────────────────────────

    /**
     * Polymorphic publisher — either App\Models\Club or App\Models\Federation
     */
    public function publisher()
    {
        return $this->morphTo();
    }

    // ─── Scopes ─────────────────────────────────────────────────────────────

    /** Only active publications */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Publications visible to a given athlete.
     * An athlete can see publications from their club AND their federation.
     */
    public function scopeForAthlete(Builder $query, User $user): Builder
    {
        return $query->where(function ($q) use ($user) {
            // Global Admin publications
            $q->where('publisher_type', User::class);

            if ($user->club_id) {
                $q->orWhere(function ($sub) use ($user) {
                    $sub->where('publisher_type', Club::class)
                        ->where('publisher_id', $user->club_id);
                });
            }
            if ($user->federation_id) {
                $q->orWhere(function ($sub) use ($user) {
                    $sub->where('publisher_type', Federation::class)
                        ->where('publisher_id', $user->federation_id);
                });
            }
        });
    }

    // ─── Helpers ────────────────────────────────────────────────────────────

    /** Human-readable type label */
    public function typeLabel(): string
    {
        return match($this->type) {
            'payment'      => __('app.pub_type_payment'),
            'event'        => __('app.pub_type_event'),
            'announcement' => __('app.pub_type_announcement'),
            default        => $this->type,
        };
    }

    /** Tailwind color classes per type */
    public function typeBadgeClass(): string
    {
        return match($this->type) {
            'payment'      => 'bg-emerald-100 text-emerald-800',
            'event'        => 'bg-blue-100 text-blue-800',
            'announcement' => 'bg-amber-100 text-amber-800',
            default        => 'bg-gray-100 text-gray-800',
        };
    }

    /** Emoji icon per type */
    public function typeIcon(): string
    {
        return match($this->type) {
            'payment'      => '💰',
            'event'        => '📅',
            'announcement' => '📢',
            default        => '📌',
        };
    }

    /** True if published within last 3 days */
    public function isNew(): bool
    {
        return $this->created_at->diffInDays(now()) <= 3;
    }

    /** Formatted amount with currency */
    public function formattedAmount(): string
    {
        if (!$this->amount) return '';
        return number_format((float) $this->amount, 0, '.', ' ') . ' ' . $this->currency;
    }
}
