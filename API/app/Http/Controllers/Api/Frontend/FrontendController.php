<?php

namespace App\Http\Controllers\Api\Frontend;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Enquiry;
use App\Models\SEO;
use App\Models\Service;
use App\Models\Vendor;
use App\Models\VendorAddress;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class FrontendController extends Controller
{
    use ApiResponseTrait;

    public function categories()
    {
        $parent_categories = Category::select('id', 'name', 'slug', 'parent_id', 'image', 'description', 'order_no')
            ->with([
                'subcategory' => function ($query) {
                    $query->select('id', 'name', 'slug', 'image', 'description', 'parent_id')
                        ->whereHas('subcategoryServices', function ($query) {
                            $query->where('status', 1)
                                ->where('is_verified', 1);
                        });
                },
                'seo:id,page_id,meta_title,meta_keyword,meta_description',
                'services' => function ($query) {
                    $query->select('id', 'category_id', 'subcategory_id', 'name', 'slug', 'short_description', 'image')
                        ->with('subcategory:id,name')
                        ->where('status', 1)
                        ->where('is_verified', 1);
                },
            ])
            ->withCount([
                'services' => function ($query) {
                    $query->where('status', 1)
                        ->where('is_verified', 1);
                },
            ])
            ->where('status', 1)
            ->where('parent_id', 0)
            ->whereHas('services', function ($query) {
                $query->where('status', 1)
                    ->where('is_verified', 1);
            })
            ->orderBy('order_no', 'asc')
            ->get();

        
        return $this->successResponse($parent_categories, 'Categories retrieved successfully.');
    }

    public function categoryWithServices()
    {
        $categories = Category::select('id', 'name', 'slug', 'image', 'description')
            ->where('status', 1)
            ->whereHas('services', function ($query) {
                $query->where('status', 1)
                    ->where('is_verified', 1);
            })
            ->orderBy('order_no', 'asc')
            ->limit(8)
            ->get();

        foreach ($categories as $category) {
            $category->setRelation('services', Service::select('name', 'slug', 'image')
                ->where('category_id', $category->id)
                ->where('status', 1)
                ->where('is_verified', 1)
                ->limit(10)
                ->get());
        }

        return $this->successResponse($categories, 'Categories with services retrieved successfully.');
    }

    public function categoryNameList()
    {
        $categories = Category::select('id', 'name')
            ->where('status', 1)
            ->where('parent_id', 0)
            ->orderBy('order_no', 'asc')
            ->get();

        return $this->successResponse($categories, 'Category name list retrieved successfully.');
    }

    public function subcategories($slug)
    {
        $category = Category::select('id', 'name', 'slug')->where('slug', $slug)->where('status', 1)->first();

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Category not found'
            ], 404);
        }

        $subcategories = Category::select('id', 'name', 'slug', 'parent_id', 'image', 'description', 'order_no', 'status')
            ->with([
                'subcategoryServices' => function ($query) {
                    $query->select('id', 'category_id', 'subcategory_id', 'name', 'slug', 'description', 'image')
                        ->where('status', 1)
                        ->where('is_verified', 1);
                },
                'parent:id,name,slug',
            ])
            ->where('parent_id', $category->id)
            ->where('status', 1)
            ->orderBy('order_no', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $subcategories
        ]);
        return $this->successResponse($subcategories, 'Subcategories retrieved successfully.');
    }

    public function services($serviceSlug)
    {
        $service = Service::select('id', 'category_id', 'subcategory_id', 'name', 'slug', 'short_description', 'description', 'image')
            ->with('seo:id,page_id,meta_title,meta_keyword,meta_description')
            ->where('slug', $serviceSlug)
            ->where('status', 1)
            ->where('is_verified', 1)
            ->first();

        if (!$service) {
            return response()->json([
                'success' => false,
                'message' => 'Service not found'
            ], 404);
        }

        return $this->successResponse($service, 'Service retrieved successfully.');
    }

    public function serviceList()
    {
        $categories = Category::select('id', 'name')
            ->with([
                'services' => function ($query) {
                    $query->select('id', 'category_id', 'name')
                        ->where('status', 1)
                        ->where('is_verified', 1)
                        ->orderBy('name', 'asc');
                },
            ])
            ->whereHas('services', function ($query) {
                $query->where('status', 1)
                    ->where('is_verified', 1);
            })
            ->orderBy('name', 'asc')
            ->get();

        return $this->successResponse($categories, 'Services retrieved successfully.');
    }

    public function states($countryId)
    {
        $states = DB::table('states')
            ->select('id', 'name')
            ->where('country_id', $countryId)
            ->orderBy('name', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $states
        ]);
    }

    public function cities($stateId)
    {
        $cities = DB::table('cities')
            ->select('id', 'name')
            ->where('state_id', $stateId)
            ->orderBy('name', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $cities
        ]);
    }

    public function enquiry(Request $request)
    {
        $data = $request->all();
        $request->validate([
            'service_id' => 'required|integer|exists:services,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:255',
            'pincode' => 'nullable|string|max:6',
            'state_id' => 'nullable|integer|exists:states,id',
            'city_id' => 'nullable|integer|exists:cities,id',
        ]);

        // Create a new enquiry record
        $data['country_id'] = 76; // Assuming country_id is always 76 for India
        $data['description'] = $request->input('message', null); // Optional description field  
        $enquiry = Enquiry::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Enquiry submitted successfully.',
            'data' => $enquiry
        ]);
    }

    public function seoPage($slug)
    {
        $seoPage = SEO::select('meta_title', 'meta_keyword', 'meta_description')
            ->where('slug', $slug)
            ->where('page_type', 0)
            ->first();

        if (!$seoPage) {
            return response()->json([
                'success' => false,
                'message' => 'SEO page not found'
            ], 404);
        }

        return $this->successResponse($seoPage, 'SEO page retrieved successfully.');
    }

    public function page($slug)
    {
        $page = DB::table('pages')
            ->select('id', 'title', 'slug', 'image', 'status', 'short_description', 'description', 'long_description')
            ->where('slug', $slug)
            ->where('status', 1)
            ->first();

        if (!$page) {
            return response()->json([
                'success' => false,
                'message' => 'Page not found'
            ], 404);
        }

        $page->seo = SEO::select('meta_title', 'meta_keyword', 'meta_description')
            ->where('page_id', $page->id)
            ->where('page_type', 0)
            ->first();

        return $this->successResponse($page, 'Page retrieved successfully.');
    }

    public function searchServices(Request $request)
    {
        $query = $request->input('query');
        $searchTerm = is_string($query) ? trim($query) : '';

        if ($searchTerm === '') {
            return response()->json([
                'success' => false,
                'message' => 'Query parameter is required'
            ], 400);
        }

        $serviceQuery = function () {
            return Service::select('id', 'name', 'slug', 'short_description', 'image')
                ->where('status', 1)
                ->where('is_verified', 1);
        };

        $services = $serviceQuery()
            ->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', '%' . $searchTerm . '%')
                    ->orWhere('slug', 'like', '%' . $searchTerm . '%')
                    ->orWhere('short_description', 'like', '%' . $searchTerm . '%')
                    ->orWhere('description', 'like', '%' . $searchTerm . '%');
            })
            ->orderBy('name', 'asc')
            ->get();

        if ($services->isEmpty()) {
            $subcategoryIds = Category::where('status', 1)
                ->where('parent_id', '>', 0)
                ->where(function ($q) use ($searchTerm) {
                    $q->where('name', 'like', '%' . $searchTerm . '%')
                        ->orWhere('description', 'like', '%' . $searchTerm . '%');
                })
                ->pluck('id');

            if ($subcategoryIds->isNotEmpty()) {
                $services = $serviceQuery()
                    ->whereIn('subcategory_id', $subcategoryIds)
                    ->orderBy('name', 'asc')
                    ->get();
            }
        }

        if ($services->isEmpty()) {
            $categoryIds = Category::where('status', 1)
                ->where(function ($q) {
                    $q->whereNull('parent_id')
                        ->orWhere('parent_id', 0);
                })
                ->where(function ($q) use ($searchTerm) {
                    $q->where('name', 'like', '%' . $searchTerm . '%')
                        ->orWhere('description', 'like', '%' . $searchTerm . '%');
                })
                ->pluck('id');

            if ($categoryIds->isNotEmpty()) {
                $services = $serviceQuery()
                    ->whereIn('category_id', $categoryIds)
                    ->orderBy('name', 'asc')
                    ->get();
            }
        }

        if ($services->isEmpty()) {
            $services = $serviceQuery()
                ->orderBy('sort_order', 'asc')
                ->orderBy('name', 'asc')
                ->limit(10)
                ->get();
        }

        return response()->json([
            'success' => true,
            'data' => $services
        ]);
    }

    public function vendorRegistration(Request $request)
    {
        try {
            $request->validate([
                'business_name' => 'required|string|max:255',
                'owner_name' => 'required|string|max:255',
                'phone' => 'required|string|max:30',
                'email' => 'required|email|max:255',
                'address_1' => 'nullable|string|max:255',
                'address_2' => 'nullable|string|max:255',
                'sector' => 'nullable|string|max:100',
                'landmark' => 'nullable|string|max:255',
                'state_id' => 'nullable|exists:states,id',
                'city_id' => 'nullable|exists:cities,id',
            ]);

            $password = 12345678;
            $data = [
                'user_id'=> 1,
                'business_name' => $request->business_name,
                'owner_name' => $request->owner_name,
                'phone' => $request->phone,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'text-password' => $password,
                'description' => $request->description,
                'status' => $request->has('status') ? $request->status : true,
            ];

            if ($request->hasFile('logo')) {
                $data['logo'] = $request->file('logo')->store('vendors', 'public');
            }

            $vendor = Vendor::create($data);

            $address = [
                'vendor_id' => $vendor->id,
                'address_1' => $request->address_1,
                'address_2' => $request->address_2,
                'sector' => $request->sector,
                'landmark' => $request->landmark,
                'country_id' => 76,
                'state_id' => $request->state_id,
                'city_id' => $request->city_id,
                'status' => $request->has('status') ? $request->status : true,
            ];
            $address = VendorAddress::create($address);

            return $this->successResponse($vendor, 'Vendor created successfully.', 201);
        } catch (\Throwable $e) {
            Log::error('Vendor Create Error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            throw $e;
        }
    }
}
