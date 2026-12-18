<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vendor extends Model
{
    use HasFactory, SoftDeletes;

    public const SERVICE_AREA_PAN_INDIA = 1;
    public const SERVICE_AREA_LOCAL = 2;

    protected $fillable = [
        'user_id',
        'business_name',
        'owner_name',
        'phone',
        'email',
        'password',
        'text_password',
        'logo',
        'description',
        'reference_by',
        'offers',
        'total_distance_cover',
        'delivery_free_km',
        'delivery_charge_per_km',
        'delivery_time',
        'service_area',
        'pin_code',
        'local_address',
        'status'
    ];

    protected $casts = [
        'service_area' => 'integer',
    ];

    // Vendor belongs to User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function addresses()
    {
        return $this->hasMany(VendorAddress::class);
    }

    public function bankDetails()
    {
        return $this->hasMany(VendorBankDetail::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'vendor_categories', 'vendor_id', 'category_id');
    }

    public function subcategories()
    {
        return $this->belongsToMany(Category::class, 'vendor_categories', 'vendor_id', 'subcategory_id');
    }

    public function vendorCategories()
    {
        return $this->hasMany(VendorCategory::class);
    }

}