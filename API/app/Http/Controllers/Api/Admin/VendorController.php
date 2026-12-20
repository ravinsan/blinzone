<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Vendor;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class VendorController extends Controller
{
    use ApiResponseTrait;

    public function index(Request $request)
    {
        try {
            $query = Vendor::with([
                'user:id,name,email',
                'addresses',
                'bankDetails',
                'vendorCategories.category:id,name',
                'vendorCategories.subcategory:id,name',
            ])
                ->latest('id');

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('business_name', 'like', "%{$search}%")
                        ->orWhere('owner_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('pin_code', 'like', "%{$search}%")
                        ->orWhere('service_area', 'like', "%{$search}%")
                        ->orWhere('local_address', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            }

            if ($request->has('status') && $request->status !== '') {
                $query->where('status', $request->status);
            }

            if ($request->has('service_area')) {
                $query->where('service_area', $request->service_area);
            }

            if ($request->filled('user_id')) {
                $query->where('user_id', $request->user_id);
            }

            /** @var \Illuminate\Pagination\LengthAwarePaginator $vendors */
            $vendors = $query->paginate($request->get('per_page', 10));

            $vendors->getCollection()->transform(function ($vendor) {
                if ($vendor->logo) {
                    $vendor->logo = $vendor->logo;
                }

                return $vendor;
            });

            return $this->successResponse($vendors, 'Vendor list fetched successfully.');
        } catch (\Throwable $e) {
            Log::error('Vendor List Error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            throw $e;
        }
    }

    public function store(Request $request)
    {
        try {
            $categoryAssignments = $this->validatedCategoryAssignments($request);

            $request->validate([
                'business_name' => 'required|string|max:255',
                'owner_name' => 'required|string|max:255',
                'phone' => 'required|string|max:30',
                'email' => 'required|email|max:255',
                'reference_by' => 'nullable|string|max:255',
                'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'    
            ]);

            $serviceAreaData = $this->validatedServiceAreaData($request);

            $password = 12345678;
            $data = [
                'user_id'=> Auth::user()->id,
                'business_name' => $request->business_name,
                'owner_name' => $request->owner_name,
                'phone' => $request->phone,
                'email' => $request->email,
                'reference_by' => $request->input('reference_by'),
                'password' => Hash::make($request->password),
                'text-password' => $password,
                'description' => $request->description,
                'offers' => $request->offers,
                'total_distance_cover' => $request->total_distance_cover,
                'delivery_free_km' => $request->delivery_free_km,
                'delivery_charge_per_km' => $request->delivery_charge_per_km,
                'delivery_time' => $request->delivery_time,
                ...$serviceAreaData,
                'status' => $request->has('status') ? $request->status : true,
            ];

           $logo = '';
            if($request->hasFile('logo'))
            {
                $file = $request->file('logo');
                $filename = $file->getClientOriginalName();
                $extesion = $file->getClientOriginalExtension();
                if($extesion=='jpg' || $extesion=='jpeg' || $extesion=='png' || $extesion=='webp')
                {
                    $logo = uniqid().$filename;
                    $destinationPath = public_path('/vendor/');
                    $file->move($destinationPath, $logo);
                }
                else
                {
                    return $this->errorResponse('Image Extension is not valid, Please upload the jpg, jpeg and png file only.', 422);
                }
            }
        
        $data['logo'] = !empty($logo) ? asset('public/vendor/'.$logo) : null;

            $vendor = DB::transaction(function () use ($data, $categoryAssignments) {
                $vendor = Vendor::create($data);
                if ($categoryAssignments !== null) {
                    $this->syncVendorCategories($vendor, $categoryAssignments);
                }

                return $vendor;
            });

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

    public function show($id)
    {
        $vendor = Vendor::with([
            'user:id,name,email',
            'addresses',
            'bankDetails',
            'vendorCategories.category:id,name,slug',
            'vendorCategories.subcategory:id,name,slug,parent_id',
        ])->find($id);

        if (!$vendor) {
            return $this->errorResponse('Vendor not found.', 404);
        }

        if ($vendor->logo) {
            $vendor->logo = $vendor->logo;
        }

        return $this->successResponse($vendor, 'Vendor fetched successfully.');
    }

    public function update(Request $request, $id)
    {
        try {
            $vendor = Vendor::find($id);

            if (!$vendor) {
                return $this->errorResponse('Vendor not found.', 404);
            }

            $request->validate([
                'business_name' => 'nullable|string|max:255',
                'owner_name' => 'nullable|string|max:255',
                'phone' => 'nullable|string|max:30',
                'email' => 'nullable|email|max:255',
                'reference_by' => 'nullable|string|max:255',
                'status' => 'nullable|boolean',
            ]);

            $categoryAssignments = $this->validatedCategoryAssignments($request);
            $serviceAreaData = $this->validatedServiceAreaData($request, $vendor);
            $data = [];

            if ($request->has('business_name')) {
                $data['business_name'] = $request->business_name;
            }
            if ($request->has('owner_name')) {
                $data['owner_name'] = $request->owner_name;
            }
            if ($request->has('phone')) {
                $data['phone'] = $request->phone;
            }
            if ($request->has('email')) {
                $data['email'] = $request->email;
            }
            if ($request->has('reference_by')) {
                $data['reference_by'] = $request->input('reference_by');
            }
            if ($request->has('description')) {
                $data['description'] = $request->description;
            }
            if ($request->has('offers')) {
                $data['offers'] = $request->offers;
            }
            if ($request->has('total_distance_cover')) {
                $data['total_distance_cover'] = $request->total_distance_cover;
            }
            if ($request->has('delivery_free_km')) {
                $data['delivery_free_km'] = $request->delivery_free_km;
            }
            if ($request->has('delivery_charge_per_km')) {
                $data['delivery_charge_per_km'] = $request->delivery_charge_per_km;
            }
            if ($request->has('delivery_time')) {
                $data['delivery_time'] = $request->delivery_time;
            }
            if (!empty($serviceAreaData)) {
                $data = array_merge($data, $serviceAreaData);
            }
            if ($request->has('status')) {
                $data['status'] = $request->status;
            }


            if($request->hasFile('logo'))
            {
                $oldlogo = Vendor::where('id', $id)->value('logo');
                $arr = explode("/", $oldlogo);
                

                File::delete('vendor/' . $arr[count($arr) - 1]);

                $file = $request->file('logo');
                $filename = $file->getClientOriginalName();
                $extesion = $file->getClientOriginalExtension();
                if($extesion=='jpg' || $extesion=='jpeg' || $extesion=='png' || $extesion=='webp')
                {
                    $logo = uniqid().$filename;
                    $destinationPath = public_path('/vendor/');
                    $file->move($destinationPath, $logo);
                }
                else
                {
                    return $this->errorResponse('Logo Extension is not valid, Please upload the jpg, jpeg and png file only.', 422);
                }
            }else{
                $logonull = Vendor::where('id', $id)->value('logo');
            }

            $data['logo'] = !empty($logo) ? asset('public/vendor/'.$logo) : $logonull;

            DB::transaction(function () use ($vendor, $data, $categoryAssignments) {
                $vendor->update($data);
                if ($categoryAssignments !== null) {
                    $this->syncVendorCategories($vendor, $categoryAssignments);
                }
            });

            return $this->successResponse($vendor->fresh(), 'Vendor updated successfully.');
        } catch (\Throwable $e) {
            Log::error('Vendor Update Error', [
                'vendor_id' => $id,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            throw $e;
        }
    }

    public function destroy(Request $request, $id)
    {
        try {
            $vendor = Vendor::find($id);

            if (!$vendor) {
                return $this->errorResponse('Vendor not found.', 404);
            }

            $vendor->addresses()->delete();
            $vendor->bankDetails()->delete();

            $vendor->delete();

            return $this->successResponse(null, 'Vendor deleted successfully.');
        } catch (\Throwable $e) {
            Log::error('Vendor Delete Error', [
                'vendor_id' => $id,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            throw $e;
        }
    }

    public function changeStatus(Request $request, $id)
    {
        try {
            $vendor = Vendor::find($id);

            if (!$vendor) {
                return $this->errorResponse('Vendor not found.', 404);
            }

            $vendor->update([
                'status' => $vendor->status == 1 ? 0 : 1,
            ]);

            return $this->successResponse($vendor->fresh(), 'Vendor status updated successfully.');
        } catch (\Throwable $e) {
            Log::error('Vendor Status Error', [
                'vendor_id' => $id,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            throw $e;
        }
    }

    private function validatedCategoryAssignments(Request $request): ?array
    {
        if (!$request->has('categories')) {
            return null;
        }

        $categories = $request->input('categories');
        if (is_string($categories)) {
            $categories = json_decode($categories, true);
        }

        $validated = Validator::make(
            ['categories' => $categories],
            [
                'categories' => ['array'],
                'categories.*.category_id' => ['required', 'integer', 'exists:categories,id'],
                'categories.*.subcategory_id' => ['nullable', 'integer', 'exists:categories,id'],
            ],
        )->validate();

        $assignments = $validated['categories'] ?? [];
        $seen = [];

        foreach ($assignments as $index => $assignment) {
            $categoryId = (int) $assignment['category_id'];
            $subcategoryId = isset($assignment['subcategory_id'])
                ? (int) $assignment['subcategory_id']
                : null;

            if (
                $subcategoryId !== null &&
                !Category::whereKey($subcategoryId)
                    ->where('parent_id', $categoryId)
                    ->exists()
            ) {
                throw ValidationException::withMessages([
                    "categories.{$index}.subcategory_id" =>
                        'The selected subcategory does not belong to the selected category.',
                ]);
            }

            $pair = "{$categoryId}:" . ($subcategoryId ?? '');
            if (isset($seen[$pair])) {
                throw ValidationException::withMessages([
                    "categories.{$index}.category_id" =>
                        'This category and subcategory combination is already selected.',
                ]);
            }

            $seen[$pair] = true;
            $assignments[$index] = [
                'category_id' => $categoryId,
                'subcategory_id' => $subcategoryId,
            ];
        }

        return array_values($assignments);
    }

    private function syncVendorCategories(Vendor $vendor, array $assignments): void
    {
        $vendor->vendorCategories()->delete();
        $vendor->vendorCategories()->createMany($assignments);
    }

    private function validatedServiceAreaData(Request $request, ?Vendor $existing = null): array
    {
        $hasAreaFields = $request->hasAny(['service_area', 'pin_code', 'local_address']);
        if ($existing !== null && !$hasAreaFields) {
            return [];
        }

        $serviceAreaInput = $request->has('service_area')
            ? $request->input('service_area')
            : ($existing?->service_area ?? Vendor::SERVICE_AREA_PAN_INDIA);

        $rawPinCode = $request->has('pin_code')
            ? $request->input('pin_code')
            : $existing?->pin_code;
        $rawLocalAddress = $request->has('local_address')
            ? $request->input('local_address')
            : $existing?->local_address;

        $isLocal = (int) $serviceAreaInput === Vendor::SERVICE_AREA_LOCAL;

        $validated = Validator::make(
            [
                'service_area' => $serviceAreaInput,
                'pin_code' => is_string($rawPinCode) ? trim($rawPinCode) : $rawPinCode,
                'local_address' => is_string($rawLocalAddress) ? trim($rawLocalAddress) : $rawLocalAddress,
            ],
            [
                'service_area' => [
                    'required',
                    'integer',
                    Rule::in([Vendor::SERVICE_AREA_PAN_INDIA, Vendor::SERVICE_AREA_LOCAL]),
                ],
                'pin_code' => [
                    Rule::requiredIf($isLocal),
                    'nullable',
                    'string',
                    'max:100',
                ],
                'local_address' => [
                    Rule::requiredIf($isLocal),
                    'nullable',
                    'string',
                    'max:1000',
                ],
            ]
        )->validate();

        $serviceArea = (int) $validated['service_area'];
        if ($serviceArea === Vendor::SERVICE_AREA_PAN_INDIA) {
            return [
                'service_area' => Vendor::SERVICE_AREA_PAN_INDIA,
                'pin_code' => null,
                'local_address' => null,
            ];
        }

        return [
            'service_area' => Vendor::SERVICE_AREA_LOCAL,
            'pin_code' => (string) $validated['pin_code'],
            'local_address' => (string) $validated['local_address'],
        ];
    }
}