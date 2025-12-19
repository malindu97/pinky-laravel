<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Product extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $primaryKey = 'product_id';
    public $incrementing = true;

    protected $fillable = [
        'product_title',
        'product_description',
        'product_keywords',
        'category_id',
        'brand_id',
        'business_id',
        'product_image1',
        'product_image2',
        'product_image3',
        'product_price',
        'status',
    ];

    protected $casts = [
        'product_price' => 'decimal:2',
        'date' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    public function business()
    {
        return $this->belongsTo(Business::class, 'business_id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'product_id');
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('product_images')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
    }

    /**
     * Get the first product image URL from Spatie Media Library
     * Accessible as $product->image1_url
     */
    public function getImage1UrlAttribute()
    {
        // Use the getImageUrl method for consistency
        return $this->getImageUrl(0);
    }
    
    /**
     * Get product image URL by index (1, 2, 3, etc.)
     */
    public function getImagePath($imageNumber = 1)
    {
        // Try Spatie Media Library first
        try {
            $mediaItems = $this->getMedia('product_images');
            if (isset($mediaItems[$imageNumber - 1])) {
                return $mediaItems[$imageNumber - 1]->getUrl();
            }
        } catch (\Exception $e) {
            // If media library fails, fall back to old method
        }
        
        // Fallback to old method for backward compatibility
        $imageField = 'product_image' . $imageNumber;
        if ($this->$imageField) {
            $folder = $this->status === 'pending' ? 'pending_images/' : 'product_images/';
            $path = $folder . $this->$imageField;
            // Check if file exists
            if (file_exists(storage_path('app/public/' . $path))) {
                return asset('storage/' . $path);
            }
        }
        
            return null;
        }
    
    /**
     * Get all product images from Spatie Media Library
     */
    public function getProductImages()
    {
        try {
            return $this->getMedia('product_images');
        } catch (\Exception $e) {
            return collect([]);
        }
    }
    
    /**
     * Get product image URL by index (helper method)
     * @param int $index Zero-based index (0 = first image, 1 = second image, etc.)
     * @return string|null
     */
    public function getImageUrl($index = 0)
    {
        // Try Spatie Media Library first
        try {
            $mediaItems = $this->getMedia('product_images');
            if ($mediaItems && $mediaItems->count() > $index) {
                $media = $mediaItems[$index];
                if ($media) {
                    // Spatie stores files in storage/app/public/{id}/filename.jpg
                    // We need to construct URL as /storage/{id}/filename.jpg
                    $mediaId = $media->id;
                    $fileName = $media->file_name;
                    
                    // Construct the URL: /storage/{id}/filename.jpg
                    $url = '/storage/' . $mediaId . '/' . $fileName;
                    
                    // Convert to full URL using url() helper
                    return url($url);
                }
            }
        } catch (\Exception $e) {
            // If media library fails, fall back to old method
            // Log error in development
            if (config('app.debug')) {
                \Log::error('Error getting media URL for product ' . $this->product_id . ': ' . $e->getMessage());
            }
        }
        
        // Fallback to old method for backward compatibility
        $imageNumber = $index + 1;
        $imageField = 'product_image' . $imageNumber;
        $imageValue = $this->getAttribute($imageField);
        
        if (!empty($imageValue) && is_string($imageValue)) {
        $folder = $this->status === 'pending' ? 'pending_images/' : 'product_images/';
            $path = trim($folder . $imageValue, '/');
            // Return the asset URL
            return asset('storage/' . $path);
        }
        
        return null;
    }
}

