<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\ProviderProfile
 *
 * @property int $id
 * @property int $user_id
 * @property string $business_name
 * @property string $bio
 * @property array $specializations
 * @property string $location
 * @property float|null $hourly_rate
 * @property int $years_experience
 * @property array|null $equipment
 * @property array|null $portfolio_images
 * @property string|null $website
 * @property string|null $instagram
 * @property string|null $portfolio_url
 * @property float $rating
 * @property int $reviews_count
 * @property int $jobs_completed
 * @property float $response_rate
 * @property string|null $response_time
 * @property bool $is_verified
 * @property bool $is_available
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ServicePackage> $packages
 * @property-read int|null $packages_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Review> $reviews
 * @property-read int|null $reviews_count
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|ProviderProfile newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProviderProfile newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProviderProfile query()
 * @method static \Illuminate\Database\Eloquent\Builder|ProviderProfile whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProviderProfile whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProviderProfile whereBusinessName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProviderProfile whereBio($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProviderProfile whereSpecializations($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProviderProfile whereLocation($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProviderProfile whereHourlyRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProviderProfile whereYearsExperience($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProviderProfile whereEquipment($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProviderProfile wherePortfolioImages($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProviderProfile whereWebsite($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProviderProfile whereInstagram($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProviderProfile wherePortfolioUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProviderProfile whereRating($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProviderProfile whereReviewsCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProviderProfile whereJobsCompleted($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProviderProfile whereResponseRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProviderProfile whereResponseTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProviderProfile whereIsVerified($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProviderProfile whereIsAvailable($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProviderProfile whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProviderProfile whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProviderProfile whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProviderProfile verified()
 * @method static \Illuminate\Database\Eloquent\Builder|ProviderProfile available()
 * @method static \Illuminate\Database\Eloquent\Builder|ProviderProfile approved()
 * @method static \Database\Factories\ProviderProfileFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class ProviderProfile extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'business_name',
        'bio',
        'specializations',
        'location',
        'hourly_rate',
        'years_experience',
        'equipment',
        'portfolio_images',
        'website',
        'instagram',
        'portfolio_url',
        'rating',
        'reviews_count',
        'jobs_completed',
        'response_rate',
        'response_time',
        'is_verified',
        'is_available',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'specializations' => 'array',
        'equipment' => 'array',
        'portfolio_images' => 'array',
        'hourly_rate' => 'decimal:2',
        'rating' => 'decimal:2',
        'response_rate' => 'decimal:2',
        'is_verified' => 'boolean',
        'is_available' => 'boolean',
        'years_experience' => 'integer',
        'reviews_count' => 'integer',
        'jobs_completed' => 'integer',
    ];

    /**
     * Get the user that owns the provider profile.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the service packages for the provider.
     */
    public function packages(): HasMany
    {
        return $this->hasMany(ServicePackage::class, 'provider_id');
    }

    /**
     * Get the reviews for the provider.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'provider_id', 'user_id');
    }

    /**
     * Scope a query to only include verified providers.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    /**
     * Scope a query to only include available providers.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    /**
     * Scope a query to only include approved providers.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }
}