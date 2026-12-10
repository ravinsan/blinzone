<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'url', 'parent_id', 'order_id', 'icon_name', 'status', 'created_by'];

    public function parent()
    {
    	return $this->belongsTo(Menu::class, 'parent_id')->select('id', 'name');
    }

    public function children()
    {
        return $this->hasMany(Menu::class, 'parent_id')->select('id', 'name', 'url', 'parent_id', 'order_id', 'icon_name', 'status');
    }

    public function permissions()
    {
        return $this->hasMany(Permission::class, 'menu_id')->select('id', 'name', 'menu_id');
    }


}
