<?php

namespace App\Models;

use Database\Factories\ContactMessageFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    /** @use HasFactory<ContactMessageFactory> */
    use HasFactory;

    public const string STATUS_UNREAD = 'unread';

    public const string STATUS_READ = 'read';

    public const string STATUS_IN_PROGRESS = 'in_progress';

    public const string STATUS_RESOLVED = 'resolved';

    /**
     * @var array<string, string>
     */
    public const array STATUS_LABELS = [
        self::STATUS_UNREAD => 'Belum Dibaca',
        self::STATUS_READ => 'Sudah Dibaca',
        self::STATUS_IN_PROGRESS => 'Sedang Diproses',
        self::STATUS_RESOLVED => 'Selesai',
    ];

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => self::STATUS_UNREAD,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'company',
        'phone',
        'service',
        'message',
        'status',
        'read_at',
        'admin_notes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    /**
     * Scope a query to only include unread contact messages.
     */
    public function scopeUnread(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_UNREAD);
    }

    /**
     * Mark the contact message as read if it is currently unread.
     */
    public function markAsRead(): void
    {
        if ($this->status === self::STATUS_UNREAD) {
            $this->update([
                'status' => self::STATUS_READ,
                'read_at' => $this->read_at ?? now(),
            ]);
        }
    }
}
