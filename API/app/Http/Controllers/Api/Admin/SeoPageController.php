<?php

namespace App\Http\Controllers\Api\Admin;

use App\Repository\Seo\SeoInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Seo\SeoRequest;
use App\Models\SEO as Seo;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Category;
use App\Models\Service;
use App\Models\Page;

class SeoPageController extends Controller
{
    use ApiResponseTrait;

    private SeoInterface $seo;
    
    public function __construct(SeoInterface $seo)
    {
        $this->seo = $seo;
    }

    public function index(Request $request)
    {
        $filters = $this->validateApiRequest($request, [
            'search_term' => 'nullable|string|max:255',
            'seach_term'  => 'nullable|string|max:255',
            'per_page'    => 'nullable|integer|min:1|max:100',
        ]);

        if ($filters instanceof JsonResponse) {
            return $filters;
        }

        $searchTerm = $filters['search_term'] ?? $filters['seach_term'] ?? null;
        $query = Seo::query()->orderByDesc('id');

        if ($searchTerm !== null && $searchTerm !== '') {
            $page = Page::where('status', 1)
                ->where('slug', $searchTerm)
                ->first();

            if ($page) {
                $search = $page->id;
                $type = 0;
            } else {
                $subcategory = Category::where('slug', $searchTerm)
                    ->where('parent_id', '>', 0)
                    ->where('status', 1)
                    ->first();

                if ($subcategory) {
                    $search = $subcategory->id;
                    $type = 1;
                } else {
                    $service = Service::where('slug', $searchTerm)
                        ->where('status', 1)
                        ->first();

                    $search = $service->id ?? 0;
                    $type = $service ? 2 : 0;
                }
            }

            $query->where('page_id', $search)
                ->where('page_type', $type);
        }

        $seoRecords = $query->paginate($filters['per_page'] ?? 10);
        $seoRecords->getCollection()->transform(function (Seo $seo) {
            $seo->setAttribute('page_details', $this->getPageDetails($seo));

            return $seo;
        });

        return $this->successResponse($seoRecords, 'SEO list fetched successfully.');
    }

    // public function create()
    // {
    //     return $this->successResponse([
    //         'pages' => Page::where('status', 1)->get(),
    //         'subcategories' => Category::where('parent_id', '>', 0)
    //             ->where('status', 1)
    //             ->get(),
    //     ], 'SEO form options fetched successfully.');
    // }

    public function store(Request $request)
    {
        $data = $this->validateApiRequest($request, [
            'page_id' => 'required',
            'page_type' => 'nullable|integer|in:0,1,2',
            'meta_title' => 'required|string|max:255',
            'meta_keyword' => 'required|string|max:255',
            'meta_description' => 'required|string|max:255',
        ]);

        if ($data instanceof JsonResponse) {
            return $data;
        }

        $pageReference = $this->resolvePageReference(
            $data['page_id'],
            $data['page_type'] ?? null
        );

        if ($pageReference instanceof JsonResponse) {
            return $pageReference;
        }

        if (!$this->pageExists($pageReference['page_id'], $pageReference['page_type'])) {
            return $this->validationResponse([
                'page_id' => ['The selected page is invalid or inactive.'],
            ]);
        }

        if (Seo::where($pageReference)->exists()) {
            return $this->errorResponse('SEO data already exists for this page.', 409);
        }

        $seo = Seo::create(array_merge($pageReference, [
            'meta_title' => $data['meta_title'],
            'meta_keyword' => $data['meta_keyword'],
            'meta_description' => $data['meta_description'],
        ]));

        return $this->successResponse($seo, 'SEO data created successfully.', 201);
    }

    // public function show($id)
    // {
    //     $seo = Seo::find($id);

    //     if (!$seo) {
    //         return $this->errorResponse('SEO data not found.', 404);
    //     }

    //     return $this->successResponse($seo, 'SEO data fetched successfully.');
    // }

    public function show($id)
    {
        $seo = Seo::find($id);

        if (!$seo) {
            return $this->errorResponse('SEO data not found.', 404);
        }

        $pageDetails = $this->getPageDetails($seo);
        $seo->setAttribute('page_details', $pageDetails);

        return $this->successResponse([
            'edit' => $seo,
            // 'pages' => Page::where('status', 1)->get(),
            // 'data' => $pageDetails,
        ], 'SEO data fetched successfully.');
    }

    public function update(SeoRequest $request, $id)
    {
        $seo = Seo::find($id);

        if (!$seo) {
            return $this->errorResponse('SEO data not found.', 404);
        }

        $data = $request->all();
        
        $seo = $this->seo->update($data, $id);

        if($seo) {
             return $this->successResponse($seo, 'SEO data updated successfully.');
        }
        return $this->errorResponse('Unable to update SEO data.', 500);                
    }

    public function destroy($id)
    {
        $seo = Seo::find($id);

        if (!$seo) {
            return $this->errorResponse('SEO data not found.', 404);
        }

        if (!$seo->delete()) {
            return $this->errorResponse('Unable to delete SEO data.', 500);
        }

        return $this->successResponse(['id' => $seo->id], 'SEO data deleted successfully.');
    }

    private function validateApiRequest(Request $request, array $rules): array|JsonResponse
    {
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return $this->validationResponse($validator->errors());
        }

        return $validator->validated();
    }

    private function resolvePageReference($pageId, $pageType): array|JsonResponse
    {
        if (is_string($pageId) && str_contains($pageId, ',')) {
            $parts = array_map('trim', explode(',', $pageId));

            if (count($parts) !== 2 || ($pageType !== null && (int) $pageType !== (int) $parts[1])) {
                return $this->validationResponse([
                    'page_id' => ['Use a valid page_id and page_type.'],
                ]);
            }

            $pageId = $parts[0];
            $pageType = $parts[1];
        }

        if (
            !is_numeric($pageId)
            || (int) $pageId < 1
            || !is_numeric($pageType)
            || !in_array((int) $pageType, [0, 1, 2], true)
        ) {
            return $this->validationResponse([
                'page_id' => ['A valid page_id and page_type are required.'],
            ]);
        }

        return [
            'page_id' => (int) $pageId,
            'page_type' => (int) $pageType,
        ];
    }

    private function pageExists(int $pageId, int $pageType): bool
    {
        if ($pageType === 0) {
            return Page::where('id', $pageId)->where('status', 1)->exists();
        }

        if ($pageType === 1) {
            return Category::where('id', $pageId)
                ->where('parent_id', '>', 0)
                ->where('status', 1)
                ->exists();
        }

        return Service::where('id', $pageId)->where('status', 1)->exists();
    }

    private function getPageDetails(Seo $seo)
    {
        if ((int) $seo->page_type === 0) {
            return Page::select('id', 'title', 'slug')
                ->where('id', $seo->page_id)
                ->where('status', 1)
                ->first();
        }

        if ((int) $seo->page_type === 1) {
            return Category::select('id', 'name', 'slug')
                ->where('id', $seo->page_id)
                ->where('status', 1)
                ->where('parent_id', '>', 0)
                ->first();
        }

        return Service::select('id', 'name', 'slug')
            ->where('id', $seo->page_id)
            ->where('status', 1)
            ->first();
    }
}

