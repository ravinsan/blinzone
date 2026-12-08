<?php

namespace App\Repository\User;
use App\Models\User;
use Auth;

class UserRepository implements UserInterface{

    public function getAll()
    {
        return User::with('role:id,name')->orderBy('id', 'desc')->get();
    }

    public function store($data)
    {
        $store = User::create($data);
        
        return $store;
    }

    public function find($id)
    {
        $edit = User::with('role:id,name')->find($id);
        if($edit == null)
        {
            return false;
        }
        return $edit;
    }

    public function update($data, $id)
    {
        $update = User::where('id', $id)->first();
        $update = $update->update($data);
        return $update;
    }

    public function delete($id)
    {
        $delete = User::find($id);
        if($delete == null)
        {
            return false;
        }
        if($delete->profile_picture != null)
        {
            $image_path = public_path().'/user/profile/'.$delete->profile_picture;
            if(file_exists($image_path))
            {
                unlink($image_path);
            }
        }
        $delete = $delete->delete();
        return $delete;
    }

    public function statusChange($id)
    {
        $User    = User::where('id', $id)->first();
        if($User->status == '1'){
            $status = '0';
        }else{
            $status = '1';
        }
        $value     = array('status' => $status);
        $change    = User::where('id', $id)->update($value);
        return $change;
    }

}