<?php

namespace App\Models;

use App\Enums\EnquiryCategory;
use App\Enums\EnquiryStatus;
use Database\Factories\ContactEnquiryFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class ContactEnquiry extends Model
{
    /** @use HasFactory<ContactEnquiryFactory> */
    use HasFactory, SoftDeletes;

    /**
     * Only the public form fields are mass assignable. Workflow fields
     * (status, assigned_to, admin_notes, ...) are changed explicitly.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'subject',
        'category',
        'message',
        'meta',
        'ip_address',
        'user_agent',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $enquiry): void {
            $enquiry->reference ??= self::generateReference();
            $enquiry->status ??= EnquiryStatus::New;
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => EnquiryStatus::class,
            'category' => EnquiryCategory::class,
            'meta' => 'array',
            'acknowledged_at' => 'datetime',
            'resolved_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    /**
     * Unique, human friendly reference, e.g. EP-20261218-K7Q2ZM.
     */
    public static function generateReference(): string
    {
        do {
            $reference = 'EP-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
        } while (self::withTrashed()->where('reference', $reference)->exists());

        return $reference;
    }

    /* ---------------------------------------------------------------
     | Relationships
     | ------------------------------------------------------------- */

    /** The authenticated user who submitted the enquiry (nullable). */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** The staff/admin member the enquiry is assigned to (nullable). */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /* ---------------------------------------------------------------
     | Scopes
     | ------------------------------------------------------------- */

    public function scopeStatus(Builder $query, EnquiryStatus $status): Builder
    {
        return $query->where('status', $status->value);
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereIn('status', array_map(
            fn (EnquiryStatus $status) => $status->value,
            EnquiryStatus::open()
        ));
    }

    public function scopeCategory(Builder $query, EnquiryCategory $category): Builder
    {
        return $query->where('category', $category->value);
    }

    public function scopeAssignedTo(Builder $query, User|int $user): Builder
    {
        return $query->where('assigned_to', $user instanceof User ? $user->getKey() : $user);
    }

    public function scopeUnassigned(Builder $query): Builder
    {
        return $query->whereNull('assigned_to');
    }

    /* ---------------------------------------------------------------
     | Workflow helpers (used by the future admin dashboard)
     | ------------------------------------------------------------- */

    public function transitionTo(EnquiryStatus $status): bool
    {
        $this->status = $status;

        $this->resolved_at = match ($status) {
            EnquiryStatus::Resolved, EnquiryStatus::Closed => $this->resolved_at ?? now(),
            default => null,
        };

        $this->closed_at = $status === EnquiryStatus::Closed ? now() : null;

        return $this->save();
    }

    public function assignTo(User|int|null $user): bool
    {
        $this->assigned_to = $user instanceof User ? $user->getKey() : $user;

        if ($this->assigned_to !== null && $this->status === EnquiryStatus::New) {
            $this->status = EnquiryStatus::InProgress;
        }

        return $this->save();
    }
}
