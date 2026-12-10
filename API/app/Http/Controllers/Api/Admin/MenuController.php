<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Requests\Menu\MenuRequest;
use App\Repository\Menu\MenuInterface;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\RoleMenu;
use App\Traits\ApiResponseTrait;

class MenuController extends Controller
{

    use ApiResponseTrait;
    Protected $menu;
    public function __construct(MenuInterface $menu)
    {
        $this->menu = $menu;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $records = $this->menu->getall(); 
        return $this->successResponse($records, 'Menu retrieved successfully.');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(MenuRequest $request)
    {
        $data = $request->all();
        $data['parent_id']   = !empty($request->parent_id) ? $request->parent_id : 0;
        $data['order_id']    = !empty($request->order_id) ? $request->order_id : 0;
        $data['created_by']  = Auth::user()->id;
       
        $mn = $this->menu->store($data);  

        if($mn) {
            return $this->successResponse(
                $mn,
                'Menu added successfully.',
                201
            );
        }

        return $this->errorResponse('Unable to add Menu.', 400);  
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $menu = $this->menu->find($id);
        if(!$menu) {
            return $this->errorResponse('Menu not found.', 404);
        }

        $records = $this->menu->getall(); 
        if($records->isEmpty()) {
            return $this->errorResponse('Menu not found.', 404);
        }

        $data = ['menu'=>$menu, 'records'=>$records];
        return $this->successResponse($data, 'Menu retrieved successfully.');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Menu  $menu
     * @return \Illuminate\Http\Response
     */
    public function update(MenuRequest $request, Menu $Menu)
    {
        $data = $request->all();
        $data['parent_id']   = !empty($request->parent_id) ? $request->parent_id : 0;
        $data['order_id']    = !empty($request->order_id) ? $request->order_id : 0;
        $data['created_by']  = Auth::user()->id;
        $mn = $this->menu->update($data, $Menu->id);

        if($mn) {
            return $this->successResponse(
                $mn,
                'Menu updated successfully.',
                200
            );
        }

        return $this->errorResponse('Unable to update Permission.', 400);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Menu  $menu
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $mn = $this->menu->delete($id);

        if($mn === null) {
            return $this->errorResponse('Menu not found.', 404);
        }

        if($mn) {
            return $this->successResponse(null, 'Menu deleted successfully.', 200);
        }

        return $this->errorResponse('Unable to delete menu.', 400);
    }

    public function statusChange($id)
    {
        $mn = $this->menu->statusChange($id);

        if($mn) {
            return $this->successResponse(null, 'Menu Status Successfully Changed.', 200);
        }

        return $this->errorResponse('Unable to change menu status.', 400);
    }

    public function fetchParentMenu(Request $request)
    {
        $records = Menu::where("parent_id", 0)->get(["name", "id"]);

        return $this->successResponse(
            $records->isEmpty() ? null : $records,
            'Parent menus retrieved successfully.'
        );
    }

    public function fetchSubmenu(Request $request, $menuId = null)
    {
        $menuId = $menuId ?? $request->input('menu_id');
        $records = Menu::where("parent_id", $menuId)->get(["name", "id"]);

        return $this->successResponse(
            $records->isEmpty() ? null : ['submenu' => $records],
            'Submenus retrieved successfully.'
        );
    }

    public function fetchMenusAndPermissions()
    {
        $menus = Menu::where('status', 1)->where('parent_id', 0)->get(['id', 'name', 'parent_id']);

        foreach ($menus as $menu) {
            $menu->sub_menus = getSubMenuByParentId($menu->id);
            foreach ($menu->sub_menus as $subMenu) {
                $subMenu->permissions = getPermissionByMenuID($subMenu->id);
            }

            $menu->permission = getPermissionByParentMenuID($menu->id);
            
        }

        return $this->successResponse(
            $menus->isEmpty() ? null : $menus,
            'Menus and permissions retrieved successfully.'
        );
    }

    public function fetchSidebarMenus()
    {
        $role_id = Auth::user()->role_id;
        $menus = RoleMenu::select('m.id', 'm.name', 'm.url', 'm.icon_name', 'm.parent_id')
        ->join('menus as m', 'm.id', '=', 'role_menus.menu_id')
        ->where('role_menus.role_id', $role_id)
        ->where('m.parent_id', 0)
        ->orderBy('m.order_id', 'ASC')
        ->where('m.status', 1)
        ->get();

        foreach ($menus as $menu) {
            $menu->sub_menus = getSidebarSubMenuByParentId($menu->id, $role_id);
            
            
        }

        return $this->successResponse(
            $menus->isEmpty() ? null : $menus,
            'Sidebar menus retrieved successfully.'
        );
    }
}

