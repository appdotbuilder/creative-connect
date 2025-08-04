<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\ServicePackage
 *
 * @property int $id
 * @property int $provider_id
 * @property int $category_id
 * @property string $name
 * @property string $description
 * @property float $price
 * @property int $duration_hours
 * @property int $deliverables_count
 * @property string $includes
 * @property string|null $excludes
 * @property int $revision_limit
 * @property int $delivery_days
 * @property array|null $add_ons
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\ProviderProfile $provider
 * @property-read \App\Models\ServiceCategory $category
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Order> $orders
 * @property-read int|null $orders_count
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|ServicePackage newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ServicePackage newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ServicePackage query()
 * @method static \Illuminate\Database\Eloquent\Builder|ServicePackage whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ServicePackage whereProviderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ServicePackage whereCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ServicePackage whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ServicePackage whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ServicePackage wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ServicePackage whereDurationHours($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ServicePackage whereDeliverablesCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ServicePackage whereIncludes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ServicePackage whereExcludes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ServicePackage whereRevisionLimit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ServicePackage whereDeliveryDays($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ServicePackage whereAddOns($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ServicePackage whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ServicePackage whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ServicePackage whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ServicePackage active()
 * @method static \Database\Factories\ServicePackageFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class ServicePackage extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'provider_id',
        'category_id',
        'name',
        'description',
        'price',
        'duration_hours',
        'deliverables_count',
        'includes',
        'excludes',
        'revision_limit',
        'delivery_days',
        'add_ons',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'decimal:2',
        'duration_hours' => 'integer',
        'deliverables_count' => 'integer',
        'revision_limit' => 'integer',
        'delivery_days' => 'integer',
        'add_ons' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Get the provider that owns the package.
     */
    public function provider(): BelongsTo
    {
        return $this->belongsTo(ProviderProfile::class, 'provider_id');
    }

    /**
     * Get the category that owns the package.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    /**
     * Get the orders for the package.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'package_id');
    }

    /**
     * Scope a query to only include active packages.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}