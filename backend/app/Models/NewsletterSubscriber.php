<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsletterSubscriber extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'is_active',
        'subscribed_at',
        'unsubscribed_at'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'subscribed_at' => 'datetime',
        'unsubscribed_at' => 'datetime'
    ];

    /**
     * Scope a query to only include active subscribers.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include inactive subscribers.
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    /**
     * Subscribe an email address.
     */
    public static function subscribe($email)
    {
        $subscriber = static::where('email', $email)->first();
        
        if ($subscriber) {
            if (!$subscriber->is_active) {
                $subscriber->update([
                    'is_active' => true,
                    'unsubscribed_at' => null
                ]);
            }
            return $subscriber;
        }
        
        return static::create([
            'email' => $email,
            'is_active' => true,
            'subscribed_at' => now()
        ]);
    }

    /**
     * Unsubscribe an email address.
     */
    public function unsubscribe()
    {
        $this->update([
            'is_active' => false,
            'unsubscribed_at' => now()
        ]);
    }

    /**
     * Get the formatted subscribed date.
     */
    public function getFormattedSubscribedAtAttribute()
    {
        return $this->subscribed_at->format('M d, Y');
    }

    /**
     * Get the formatted unsubscribed date.
     */
    public function getFormattedUnsubscribedAtAttribute()
    {
        return $this->unsubscribed_at ? $this->unsubscribed_at->format('M d, Y') : null;
    }
}
