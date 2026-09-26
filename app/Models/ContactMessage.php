<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'phone', 'email', 'service', 'message', 'status', 'locale', 'ip_hash', 'user_agent', 'read_at', 'replied_at'])]
class ContactMessage extends Model
{
    public const STATUSES = ['new', 'read', 'replied'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime', 'replied_at' => 'datetime'];
    }

    public function scopeUnread(Builder $query): Builder
    {
        return $query->where('status', 'new');
    }

    public function markRead(): void
    {
        if ($this->status === 'new') {
            $this->update(['status' => 'read', 'read_at' => now()]);
        }
    }

    public function markReplied(): void
    {
        $this->update(['status' => 'replied', 'replied_at' => now(), 'read_at' => $this->read_at ?? now()]);
    }

    /** WhatsApp link to reply to the sender (Saudi local numbers normalised to +966). */
    public function whatsappUrl(): string
    {
        $digits = preg_replace('/\D/', '', $this->phone);
        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        } elseif (str_starts_with($digits, '05')) {
            $digits = '966'.substr($digits, 1);
        }

        return 'https://wa.me/'.$digits;
    }
}
