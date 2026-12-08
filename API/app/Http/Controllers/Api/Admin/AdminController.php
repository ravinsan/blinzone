<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Vendor;
use App\Models\Category;
use App\Models\Enquiry;
use App\Traits\ApiResponseTrait;

class AdminController extends Controller
{
    use ApiResponseTrait;
    public function dashboard()
    {
        $totalServices = Service::count();
        $totalVendors = Vendor::count();
        $totalCategories = Category::count();
        $totalEnquiries = Enquiry::count();

        $recentEnquiries = Enquiry::with('service:id,name,slug')->select('id', 'service_id', 'name', 'phone', 'email', 'description', 'area', 'address', 'pincode', 'status', 'created_at')->orderBy('created_at', 'desc')->take(10)->get();

        return $this->successResponse([
            'total_enquiries' => $totalEnquiries,
            'total_categories' => $totalCategories,
            'total_vendors' => $totalVendors,
            'total_services' => $totalServices,
            'recent_enquiries' => $recentEnquiries,
        ]);
    }
}
