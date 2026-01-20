<?php

namespace SeuVendor\PermissionManager\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use SeuVendor\PermissionManager\Models\Role;

class RoleService extends Service
{
    public function store(Request $request)
    {
        $this->model->fill($request->all());

        if (!$request->has('name') && $request->has('description')) {
            $this->model->name = Str::slug($request->description);
        }

        if (!$this->model->save()) {
            return false;
        }

        return $this->model;
    }

    public function destroy($name)
    {
        $role = Role::find($name);

        if ($role && method_exists($role, 'users') && $role->users()->exists()) {
            return false;
        }

        if ($role && method_exists($role, 'permissions') && $role->permissions()->exists()) {
            return false;
        }

        return parent::destroy($name);
    }
}
