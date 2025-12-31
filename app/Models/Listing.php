<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Listing extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'description',
        'city',
        'weight',
        'dimensions',
        'status',
        'upvotes_count',
        'downvotes_count',
        'comments_count',
        'gifted_at',
        'is_featured',
        'is_published',
        'views_count',
        'published_at'
    ];

    protected $casts = [
        'gifted_at' => 'datetime',
        'weight' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'views_count' => 'integer',
    ];

    // Add these accessors for blog functionality
    protected $appends = [
        'featured_image_url',
        'thumbnail_image_url',
        'excerpt',
        'read_time',
        'formatted_date'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function photo()
    {
        return $this->hasOne(ListingPhoto::class);
    }

    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class)->whereNull('parent_id');
    }

    public function allComments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    public function markAsGifted(): void
    {
        $this->update([
            'status' => 'gifted',
            'gifted_at' => now()
        ]);
    }

    // Blog-specific methods
    public function isPublished(): bool
    {
        return $this->is_published && $this->status === 'available';
    }

    public function isFeatured(): bool
    {
        return $this->is_featured && $this->isPublished();
    }

    public function incrementViews(): void
    {
        $this->increment('views_count');
    }

    // Image URL Accessors
    public function getFeaturedImageUrlAttribute(): string
    {
        // First, check if listing has photo in database
        if ($this->photo->count() > 0) {
            $photo = $this->photo->first();
            $path = 'public/' . $photo->path;

            // Check if file exists in storage
            if (Storage::exists($path)) {
                return Storage::url($photo->path);
            }
        }

        // Fallback to numbered image based on listing ID or title
        $imageNumber = ($this->id % 6) + 1;
        $fallbackPath = "listings/blog{$imageNumber}.jpg";

        // Check if fallback exists in storage
        if (Storage::exists('public/' . $fallbackPath)) {
            return Storage::url($fallbackPath);
        }

        // Final fallback to public images
        return asset("images/blog{$imageNumber}.jpg");
    }

    public function getThumbnailImageUrlAttribute(): string
    {
        // First, check if listing has thumbnail photo
        if ($this->photo->count() > 0) {
            $photo = $this->photo->first();
            $path = 'public/' . ($photo->thumbnail_path ?: $photo->path);

            if (Storage::exists($path)) {
                return Storage::url($photo->thumbnail_path ?: $photo->path);
            }
        }

        // Use featured image as fallback
        return $this->featured_image_url;
    }

    // Content helpers for blog display
    public function getExcerptAttribute(): string
    {
        $plainText = strip_tags($this->description);
        return Str::limit($plainText, 150);
    }

    public function getReadTimeAttribute(): string
    {
        $wordCount = str_word_count(strip_tags($this->description));
        $minutes = ceil($wordCount / 200); // Average reading speed: 200 words per minute
        return "{$minutes} MIN READ";
    }

    public function getFormattedDateAttribute(): string
    {
        if ($this->published_at) {
            return $this->published_at->format('M d, Y');
        }

        return $this->created_at->format('M d, Y');
    }

    // Scopes for blog functionality
    public function scopePublished($query)
    {
        return $query->where('is_published', true)
                     ->where('status', 'available');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)
                     ->published();
    }

    public function scopeMostViewed($query, $limit = 5)
    {
        return $query->published()
                     ->orderBy('views_count', 'desc')
                     ->limit($limit);
    }

    public function scopeRecent($query, $limit = 10)
    {
        return $query->published()
                     ->orderBy('published_at', 'desc')
                     ->orderBy('created_at', 'desc')
                     ->limit($limit);
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId)
                     ->published();
    }

    // Original scopes (keep for compatibility)
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    public function scopeGifted($query)
    {
        return $query->where('status', 'gifted');
    }

    public function scopeSearch($query, $search)
    {
        return $query->whereFullText(['title', 'description'], $search);
    }

    public function scopeFilterByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeFilterByCity($query, $city)
    {
        return $query->where('city', 'like', "%{$city}%");
    }

    // Event handlers
    protected static function booted()
    {
        static::creating(function ($listing) {
            // Generate slug if not provided
            if (empty($listing->slug)) {
                $listing->slug = Str::slug($listing->title) . '-' . Str::random(6);
            }

            // Set published_at if publishing for first time
            if ($listing->is_published && !$listing->published_at) {
                $listing->published_at = now();
            }
        });

        static::updating(function ($listing) {
            // Update published_at when publishing
            if ($listing->is_published && !$listing->published_at) {
                $listing->published_at = now();
            }
        });
    }
}
