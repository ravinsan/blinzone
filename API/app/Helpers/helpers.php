<?php

use App\Models\Menu;
use App\Models\Permission;
use App\Models\RoleMenu;

function getSubMenuByParentId($menu_id)
{
    return $rolePermission = Menu::select('id', 'name', 'url')->where('parent_id', $menu_id)->where('status', 1)->get();
}

function getPermissionByParentMenuID($menu_id)
{
    return Permission::select('id', 'name')->where('menu_id', $menu_id)->where('status', 1)->get();
    // return $rolePermission = RolePermission::select('m.id','m.name','m.url','permission_id','access')->join('menus as m','m.id','=','role_permissions.permission_id')->where('role_permissions.role_id',$role_id)->where('m.parent_id',$menu_id)->get();
}

function getPermissionByMenuID($menu_id)
{
    return Permission::select('id', 'name')->where('sub_menu_id', $menu_id)->where('status', 1)->get();
    // return $rolePermission = RolePermission::select('m.id','m.name','m.url','permission_id','access')->join('menus as m','m.id','=','role_permissions.permission_id')->where('role_permissions.role_id',$role_id)->where('m.parent_id',$menu_id)->get();
}

function getSidebarSubMenuByParentId($menu_id, $role_id)
{
    return $rolePermission = RoleMenu::select('m.id', 'm.name', 'm.url', 'm.icon_name')->join('menus as m', 'm.id', '=', 'role_menus.menu_id')->where('role_menus.role_id', $role_id)->where('m.parent_id', $menu_id)->orderBy('m.order_id', 'ASC')->get();
}