<?php

namespace App\Http\Controllers\Api\Admin;

use Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Support\Facades\File as FacadesFile;
use App\Http\Requests\Page\UpdatePageRequest;
use App\Http\Requests\Page\PageRequest;
use App\Repository\Page\PageInterface;
use App\Http\Controllers\Controller;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Page;
use App\Models\SEO;
use Storage;
use File;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    use ApiResponseTrait;
    protected $page;

    public function __construct(PageInterface $page)
    {
        $this->page = $page;
    }

    public function index()
    {
        $records = $this->page->getAll();        
        return $this->successResponse(
                $records,
                'Page list fetched successfully.'
            );
    }
    
    public function store(PageRequest $request)
    {
        $data = $request->all();
        
        $image = '';
            if($request->hasFile('image'))
            {
                $file = $request->file('image');
                $filename = $file->getClientOriginalName();
                $extesion = $file->getClientOriginalExtension();
                if($extesion=='jpg' || $extesion=='png' || $extesion=='jpeg' || $extesion=='svg' || $extesion=='webp')
                {
                    $image = uniqid().$filename;
                    $destinationPath = public_path('frontend/image/');
                    $file->move($destinationPath, $image);
                }
                else
                {
                    return $this->errorResponse("Image Extension is not valid, Please upload the jpeg, jpg svg and png file only", 422);
                }
            }

        $data['image'] = asset('frontend/image/'.$image);
        $data['slug'] = $request->slug;
        $data['created_by'] = Auth::user()->id;
        $data['updated_by'] = Auth::user()->id;
        $page = $this->page->store($data);
        if($page) {
            SEO::createForPage($page->id, 0);
            return $this->successResponse(
                $page,
                'Page added successfully.',
                201
            );
        }

        return $this->errorResponse('Unable to add page.', 422);
    }

    public function show($id)
    {
        $edit = $this->page->find($id);
        return $this->successResponse(
            compact('edit'),
            'Page data fetched successfully.'
        );
    }

    public function update(UpdatePageRequest $request, Page $page)
    {
        $data = $request->all();
        $image ='';
        
       
            if($request->hasFile('image'))
            {
                $oldimage = Page::where('id', $page->id)->value('image');
                $arr = explode("/", $oldimage);
                $fullpath = public_path('/frontend/image/' . $arr[count($arr) - 1]);
                
                FacadesFile::delete($fullpath);

                $file = $request->file('image');
                $filename = $file->getClientOriginalName();
                $extesion = $file->getClientOriginalExtension();
                    if($extesion=='jpg' || $extesion=='png' || $extesion=='jpeg' || $extesion=='svg' || $extesion=='webp')
                    {
                        $image = uniqid().$filename;
                        $destinationPath = public_path('frontend/image/');
                        $file->move($destinationPath, $image);
                    }
                    else
                    {
                        return $this->errorResponse('Image Extension is not valid, Please upload the jpeg, jpg svg and png file only', 422);
                    }
            }
            else
            {
                $imagenull = Page::where('id', $page->id)->value('image');
            }

        
        if($page->slug != $request->slug)
        {
            $checkSlug     = Page::where('slug', $request->slug)->first();
            $checkSlug ? $data['slug'] = $request->slug : $data['slug'] = $request->slug;
        }
        
        $data['image'] = $image ? asset("frontend/image/".$image) : $imagenull;
        $page = $this->page->update($data, $page->id);

        if($page) {
            return $this->successResponse(
                $page,
                'Page updated successfully.'
            );
        }

        return $this->errorResponse('Unable to update page.', 422);
    }

    public function changeStatus(Request $request, $id)
    {
        $this->page->statusChange($id);
        return $this->successResponse(null, 'Status successfully changed.');
    }

    public function destroy($id)
    {
        $page = Page::where('id', $id)->first();
        if(empty($page)) {
            return $this->errorResponse('Page not found.', 404);
        }
        $page = $this->page->delete($id);

        if(!empty($page)) {
            return $this->successResponse(null, 'Page Deleted successfully.');
        }

        return $this->errorResponse('Unable to delete page.', 422);
    }
}

