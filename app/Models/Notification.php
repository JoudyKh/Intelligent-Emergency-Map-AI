<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class Notification extends Model
{
    protected $fillable = [
        'title',
        'description',
        'type',
        'user_id',
        'data',
        'read_at',
        'created_at',
    ];

    protected $casts = [
        'data' => 'array',
        'read_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    /**
     * Get the title for the current locale
     */
    public function getTitleAttribute($value): string
    {
        $locale = App::getLocale();
        $translations = json_decode($value, true) ?? [];
        
        return $translations[$locale] ?? $translations['en'] ?? $translations['ar'] ?? $value ?? '';
    }

    /**
     * Get the description for the current locale
     */
    public function getDescriptionAttribute($value): string
    {
        $locale = App::getLocale();
        $translations = json_decode($value, true) ?? [];
        
        return $translations[$locale] ?? $translations['en'] ?? $translations['ar'] ?? $value ?? '';
    }

    /**
     * Set title with translations
     */
    public function setTitleAttribute($value): void
    {
        if (is_array($value)) {
            $this->attributes['title'] = json_encode($value);
        } else {
            $this->attributes['title'] = $value;
        }
    }

    /**
     * Set description with translations
     */
    public function setDescriptionAttribute($value): void
    {
        if (is_array($value)) {
            $this->attributes['description'] = json_encode($value);
        } else {
            $this->attributes['description'] = $value;
        }
    }

    /**
     * Get title for specific locale
     */
    public function getTitleForLocale(string $locale): string
    {
        $translations = json_decode($this->getRawOriginal('title'), true) ?? [];
        return $translations[$locale] ?? '';
    }

    /**
     * Get description for specific locale
     */
    public function getDescriptionForLocale(string $locale): string
    {
        $translations = json_decode($this->getRawOriginal('description'), true) ?? [];
        return $translations[$locale] ?? '';
    }

    /**
     * Set title translations
     */
    public function setTitleTranslations(array $translations): self
    {
        $this->title = $translations;
        return $this;
    }

    /**
     * Set description translations
     */
    public function setDescriptionTranslations(array $translations): self
    {
        $this->description = $translations;
        return $this;
    }

    /**
     * Get all available locales for this notification
     */
    public function getAvailableLocales(): array
    {
        $titleTranslations = json_decode($this->getRawOriginal('title'), true) ?? [];
        $descriptionTranslations = json_decode($this->getRawOriginal('description'), true) ?? [];
        
        $titleLocales = array_keys($titleTranslations);
        $descriptionLocales = array_keys($descriptionTranslations);
        
        return array_unique(array_merge($titleLocales, $descriptionLocales));
    }

    /**
     * Check if notification has translation for specific locale
     */
    public function hasTranslationForLocale(string $locale): bool
    {
        $titleTranslations = json_decode($this->getRawOriginal('title'), true) ?? [];
        $descriptionTranslations = json_decode($this->getRawOriginal('description'), true) ?? [];
        
        return isset($titleTranslations[$locale]) || isset($descriptionTranslations[$locale]);
    }

    /**
     * Get raw title value (JSON string)
     */
    public function getRawTitle(): string
    {
        return $this->getRawOriginal('title') ?? '';
    }

    /**
     * Get raw description value (JSON string)
     */
    public function getRawDescription(): string
    {
        return $this->getRawOriginal('description') ?? '';
    }

    /**
     * Mark the notification as read.
     */
    public function markAsRead(): void
    {
        if (is_null($this->read_at)) {
            $this->forceFill(['read_at' => $this->freshTimestamp()])->save();
        }
    }

    /**
     * Mark the notification as unread.
     */
    public function markAsUnread(): void
    {
        if (! is_null($this->read_at)) {
            $this->forceFill(['read_at' => null])->save();
        }
    }

    /**
     * Determine if a notification has been read.
     */
    public function read(): bool
    {
        return $this->read_at !== null;
    }

    /**
     * Determine if a notification has not been read.
     */
    public function unread(): bool
    {
        return $this->read_at === null;
    }

    /**
     * Scope a query to only include read notifications.
     */
    public function scopeRead(Builder $query): Builder
    {
        return $query->whereNotNull('read_at');
    }

    /**
     * Scope a query to only include unread notifications.
     */
    public function scopeUnread(Builder $query): Builder
    {
        return $query->whereNull('read_at');
    }

    /**
     * Scope to filter notifications by various criteria
     */
    public function scopeFilter(Builder $query, array $filters = []): Builder
    {
        return $query
            ->when(isset($filters['is_read']), function ($q) use ($filters) {
                return $filters['is_read'] ? $q->read() : $q->unread();
            })
            ->when($filters['type'] ?? null, fn ($q, $type) => $q->where('type', $type))
            ->when($filters['search'] ?? null, function ($q, $search) {
                return $q->where(function ($subQuery) use ($search) {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($filters['date_from'] ?? null, fn ($q, $date) => $q->whereDate('created_at', '>=', $date))
            ->when($filters['date_to'] ?? null, fn ($q, $date) => $q->whereDate('created_at', '<=', $date))
            ->when($filters['locale'] ?? null, function ($q, $locale) {
                return $q->where(function ($subQuery) use ($locale) {
                    $subQuery->where('title', 'like', "%\"{$locale}\"%")
                        ->orWhere('description', 'like', "%\"{$locale}\"%");
                });
            });
    }

    /**
     * Get the user that owns the notification
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

