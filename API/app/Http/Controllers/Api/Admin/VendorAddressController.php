<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\VendorAddress;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class VendorAddressController extends Controller
{
    use ApiResponseTrait;

    public function index(Request $request, $vendor_id)
    {
        try {
            $query = VendorAddress::with(['vendor:id,business_name,owner_name,phone,email', 'country:id,name', 'state:id,name', 'city:id,name', 'deliveryZone:id,city_name,pincode'])
                ->latest('id');

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('address_1', 'like', "%{$search}%")
                        ->orWhere('sector', 'like', "%{$search}%")
                        ->orWhere('business_email', 'like', "%{$search}%")
                        ->orWhere('gst_number', 'like', "%{$search}%")
                        ->orWhere('pan_number', 'like', "%{$search}%")
                        ->orWhere('pincode', 'like', "%{$search}%");
                });
            }

            $query->where('vendor_id', $vendor_id);
            
            if ($request->has('status') && $request->status !== '') {
                $query->where('status', $request->status);
            }

            /** @var \Illuminate\Pagination\LengthAwarePaginator $addresses */
            $addresses = $query->paginate($request->get('per_page', 10));

            $addresses->getCollection()->transform(function ($address) {
                foreach (['shop_image', 'pan_card_image', 'aadhaar_front_image', 'aadhaar_back_image'] as $field) {
                    if ($address->{$field}) {
                        $address->{$field} = $address->{$field};
                    }
                }

                return $address;
            });

            return $this->successResponse($addresses, 'Vendor address list fetched successfully.');
        } catch (\Throwable $e) {
            Log::error('Vendor Address List Error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            throw $e;
        }
    }

    public function store(Request $request, $vendor_id)
    {
        try {
            $request->validate([
                'address_1' => 'required|string|max:255',
                'address_2' => 'nullable|string|max:255',
                'sector' => 'nullable|string|max:100',
                'landmark' => 'required|string|max:255',
                'country_id' => 'required|exists:countries,id',
                'state_id' => 'required|exists:states,id',
                'city_id' => 'required|exists:cities,id',
                'pincode' => 'nullable',
                'delivery_zone_id' => 'nullable|exists:delivery_zones,id',
                'shop_image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
                'pan_card_image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
                'aadhaar_front_image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
                'aadhaar_back_image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
                'pan_number' => 'required|string|max:50'                
            ]);

            $data = [
                'vendor_id' => $vendor_id,
                'address_1' => $request->address_1,
                'address_2' => $request->address_2,
                'sector' => $request->sector,
                'landmark' => $request->landmark,
                'country_id' => $request->country_id,
                'state_id' => $request->state_id,
                'city_id' => $request->city_id,
                'pincode' => $request->pincode,
                'delivery_zone_id' => $request->input('delivery_zone_id'),
                'gst_number' => $request->gst_number,
                'pan_number' => $request->pan_number,
                'alternate_phone' => $request->alternate_phone,
                'business_email' => $request->business_email,
                'website' => $request->website,
                'description' => $request->description,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'fssai_number' => $request->fssai_number,
                'fssai_expiry_date' => $request->fssai_expiry_date ? date('Y-m-d', strtotime($request->fssai_expiry_date)) : null,
                'status' => $request->has('status') ? $request->status : true,
            ];


            $shop_image = '';
            if($request->hasFile('shop_image'))
            {
                $file = $request->file('shop_image');
                $filename = $file->getClientOriginalName();
                $extesion = $file->getClientOriginalExtension();
                if($extesion=='jpg' || $extesion=='jpeg' || $extesion=='png' || $extesion=='webp')
                {
                    $shop_image = uniqid().$filename;
                    $destinationPath = public_path('/vendor-addresses/');
                    $file->move($destinationPath, $shop_image);
                }
                else
                {
                    return $this->errorResponse('Shop Image Extension is not valid, Please upload the jpg, jpeg and png file only.', 422);
                }
            }
            $data['image'] = !empty($shop_image) ? asset('public/vendor-addresses/'.$shop_image) : null;   

            $pan_card_image = '';
            if($request->hasFile('pan_card_image'))
            {
                $file = $request->file('pan_card_image');
                $filename = $file->getClientOriginalName();
                $extesion = $file->getClientOriginalExtension();
                if($extesion=='jpg' || $extesion=='jpeg' || $extesion=='png' || $extesion=='webp')
                {
                    $pan_card_image = uniqid().$filename;
                    $destinationPath = public_path('/vendor-addresses/');
                    $file->move($destinationPath, $pan_card_image);
                }
                else
                {
                    return $this->errorResponse('Pan Card Image Extension is not valid, Please upload the jpg, jpeg and png file only.', 422);
                }
            }
            $data['pan_card_image'] = !empty($pan_card_image) ? asset('public/vendor-addresses/'.$pan_card_image) : null;   

            $aadhaar_front_image = '';
            if($request->hasFile('aadhaar_front_image'))
            {
                $file = $request->file('aadhaar_front_image');
                $filename = $file->getClientOriginalName();
                $extesion = $file->getClientOriginalExtension();
                if($extesion=='jpg' || $extesion=='jpeg' || $extesion=='png' || $extesion=='webp')
                {
                    $aadhaar_front_image = uniqid().$filename;
                    $destinationPath = public_path('/vendor-addresses/');
                    $file->move($destinationPath, $aadhaar_front_image);
                }
                else
                {
                    return $this->errorResponse('Aadhaar Front Image Extension is not valid, Please upload the jpg, jpeg and png file only.', 422);
                }
            }
            $data['aadhaar_front_image'] = !empty($aadhaar_front_image) ? asset('public/vendor-addresses/'.$aadhaar_front_image) : null;   

            $aadhaar_back_image = '';
            if($request->hasFile('aadhaar_back_image'))
            {
                $file = $request->file('aadhaar_back_image');
                $filename = $file->getClientOriginalName();
                $extesion = $file->getClientOriginalExtension();
                if($extesion=='jpg' || $extesion=='jpeg' || $extesion=='png' || $extesion=='webp')
                {
                    $aadhaar_back_image = uniqid().$filename;
                    $destinationPath = public_path('/vendor-addresses/');
                    $file->move($destinationPath, $aadhaar_back_image);
                }
                else
                {
                    return $this->errorResponse('Aadhaar Back Image Extension is not valid, Please upload the jpg, jpeg and png file only.', 422);
                }
            }
            $data['aadhaar_back_image'] = !empty($aadhaar_back_image) ? asset('public/vendor-addresses/'.$aadhaar_back_image) : null;   

            $address = VendorAddress::create($data);

            return $this->successResponse($address, 'Vendor address created successfully.', 201);
        } catch (\Throwable $e) {
            Log::error('Vendor Address Create Error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            throw $e;
        }
    }

    public function show($id, $vendor_id)
    {
        $address = VendorAddress::with(['vendor:id,business_name,owner_name,phone,email', 'country:id,name', 'state:id,name', 'city:id,name', 'deliveryZone:id,city_name,pincode'])->where('id', $id)->where('vendor_id', $vendor_id)->first();

        if (!$address) {
            return $this->errorResponse('Vendor address not found.', 404);
        }

        foreach (['shop_image', 'pan_card_image', 'aadhaar_front_image', 'aadhaar_back_image'] as $field) {
            if ($address->{$field}) {
                $address->{$field} = $address->{$field};
            }
        }

        return $this->successResponse($address, 'Vendor address fetched successfully.');
    }

    public function update(Request $request, $id, $vendor_id)
    {
        try {
            $address = VendorAddress::find($id);

            if (!$address) {
                return $this->errorResponse('Vendor address not found.', 404);
            }

            $request->validate([
                'address_1' => 'nullable|string|max:255',
                'address_2' => 'nullable|string|max:255',
                'sector' => 'nullable|string|max:100',
                'landmark' => 'nullable|string|max:255',
                'country_id' => 'nullable|exists:countries,id',
                'state_id' => 'nullable|exists:states,id',
                'city_id' => 'nullable|exists:cities,id',
                'pincode' => 'nullable',
                'delivery_zone_id' => 'nullable|exists:delivery_zones,id',
                'pan_number' => 'nullable|string|max:50',
                'fssai_expiry_date' => 'nullable|date',
                'status' => 'nullable|boolean',
            ]);

            $data = [];

            foreach ([
                        'address_1', 'address_2', 'sector', 'landmark',
                        'country_id', 'state_id', 'city_id', 'delivery_zone_id',
                        'gst_number', 'pan_number', 'alternate_phone', 'business_email',
                        'website', 'description', 'latitude', 'longitude',
                        'fssai_number', 'fssai_expiry_date', 'status', 'pincode'
                    ] as $field) {
                        if ($request->has($field)) {
                            $data[$field] = $field === 'fssai_expiry_date' && $request->filled($field)
                                ? date('Y-m-d', strtotime($request->input($field)))
                                : $request->input($field);
                        }
                    }


            if($request->hasFile('shop_image'))
            {
                $oldshop_image = VendorAddress::where('id', $id)->value('shop_image');
                $arr = explode("/", $oldshop_image);
                

                File::delete('vendor-addresses/' . $arr[count($arr) - 1]);

                $file = $request->file('shop_image');
                $filename = $file->getClientOriginalName();
                $extesion = $file->getClientOriginalExtension();
                if($extesion=='jpg' || $extesion=='jpeg' || $extesion=='png' || $extesion=='webp')
                {
                    $shop_image = uniqid().$filename;
                    $destinationPath = public_path('/vendor-addresses/');
                    $file->move($destinationPath, $shop_image);
                }
                else
                {
                    return $this->errorResponse('Shop image Extension is not valid, Please upload the jpg, jpeg and png file only.', 422);
                }
            }else{
                $shop_imagenull = VendorAddress::where('id', $id)->value('shop_image');
            }

            $data['shop_image'] = !empty($shop_image) ? asset('public/vendor-addresses/'.$shop_image) : $shop_imagenull;

            // Pan Card Image
            if($request->hasFile('pan_card_image'))
            {
                $oldpan_card_image = VendorAddress::where('id', $id)->value('pan_card_image');
                $arr = explode("/", $oldpan_card_image);
                

                File::delete('vendor-addresses/' . $arr[count($arr) - 1]);

                $file = $request->file('pan_card_image');
                $filename = $file->getClientOriginalName();
                $extesion = $file->getClientOriginalExtension();
                if($extesion=='jpg' || $extesion=='jpeg' || $extesion=='png' || $extesion=='webp')
                {
                    $pan_card_image = uniqid().$filename;
                    $destinationPath = public_path('/vendor-addresses/');
                    $file->move($destinationPath, $pan_card_image);
                }
                else
                {
                    return $this->errorResponse('Pan card image Extension is not valid, Please upload the jpg, jpeg and png file only.', 422);
                }
            }else{
                $pan_card_imagenull = VendorAddress::where('id', $id)->value('pan_card_image');
            }

            $data['pan_card_image'] = !empty($pan_card_image) ? asset('public/vendor-addresses/'.$pan_card_image) : $pan_card_imagenull;

            // Adhar Front Image
            if($request->hasFile('aadhaar_front_image'))
            {
                $oldaadhaar_front_image = VendorAddress::where('id', $id)->value('aadhaar_front_image');
                $arr = explode("/", $oldaadhaar_front_image);
                

                File::delete('vendor-addresses/' . $arr[count($arr) - 1]);

                $file = $request->file('aadhaar_front_image');
                $filename = $file->getClientOriginalName();
                $extesion = $file->getClientOriginalExtension();
                if($extesion=='jpg' || $extesion=='jpeg' || $extesion=='png' || $extesion=='webp')
                {
                    $aadhaar_front_image = uniqid().$filename;
                    $destinationPath = public_path('/vendor-addresses/');
                    $file->move($destinationPath, $aadhaar_front_image);
                }
                else
                {
                    return $this->errorResponse('Aadhaar front image Extension is not valid, Please upload the jpg, jpeg and png file only.', 422);
                }
            }else{
                $aadhaar_front_imagenull = VendorAddress::where('id', $id)->value('aadhaar_front_image');
            }

            $data['aadhaar_front_image'] = !empty($aadhaar_front_image) ? asset('public/vendor-addresses/'.$aadhaar_front_image) : $aadhaar_front_imagenull;

            // Adhar Back Image
            if($request->hasFile('aadhaar_back_image'))
            {
                $oldaadhaar_back_image = VendorAddress::where('id', $id)->value('aadhaar_back_image');
                $arr = explode("/", $oldaadhaar_back_image);
                

                File::delete('vendor-addresses/' . $arr[count($arr) - 1]);

                $file = $request->file('aadhaar_back_image');
                $filename = $file->getClientOriginalName();
                $extesion = $file->getClientOriginalExtension();
                if($extesion=='jpg' || $extesion=='jpeg' || $extesion=='png' || $extesion=='webp')
                {
                    $aadhaar_back_image = uniqid().$filename;
                    $destinationPath = public_path('/vendor-addresses/');
                    $file->move($destinationPath, $aadhaar_back_image);
                }
                else
                {
                    return $this->errorResponse('Aadhaar back image Extension is not valid, Please upload the jpg, jpeg and png file only.', 422);
                }
            }else{
                $aadhaar_back_imagenull = VendorAddress::where('id', $id)->value('aadhaar_back_image');
            }

            $data['aadhaar_back_image'] = !empty($aadhaar_back_image) ? asset('public/vendor-addresses/'.$aadhaar_back_image) : $aadhaar_back_imagenull;
            
            $address->update($data);

            return $this->successResponse($address->fresh(), 'Vendor address updated successfully.');
        } catch (\Throwable $e) {
            Log::error('Vendor Address Update Error', [
                'vendor_address_id' => $id,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            throw $e;
        }
    }

    public function destroy(Request $request, $id, $vendor_id)
    {
        try {
            $address = VendorAddress::where('id', $id)->where('vendor_id', $vendor_id)->first();

            if (!$address) {
                return $this->errorResponse('Vendor address not found.', 404);
            }


            $address->delete();

            return $this->successResponse(null, 'Vendor address deleted successfully.');
        } catch (\Throwable $e) {
            Log::error('Vendor Address Delete Error', [
                'vendor_address_id' => $id,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            throw $e;
        }
    }
}