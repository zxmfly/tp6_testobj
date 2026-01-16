<?php

namespace app\model;

use think\Model;

class User extends Model
{
    protected $name = 'users';
    protected $table = 't_users';
    
    protected $pk = 'id';
    
    protected $autoWriteTimestamp = true;
    
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';
    
    protected $type = [
        'status' => 'integer',
    ];
    
    protected $hidden = [
        'password',
    ];
    
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_roles', 'role_id', 'user_id');
    }
    
    public function getAllRoles()
    {
        $roles = $this->roles()->select();
        
        $allRoles = [];
        foreach ($roles as $role) {
            $allRoles[] = $role;
            $parent = $role->parent;
            while ($parent) {
                $exists = false;
                foreach ($allRoles as $r) {
                    if ($r->id == $parent->id) {
                        $exists = true;
                        break;
                    }
                }
                if (!$exists) {
                    $allRoles[] = $parent;
                }
                $parent = $parent->parent;
            }
        }
        
        return $allRoles;
    }
    
    public function getAllPermissions()
    {
        $roles = $this->getAllRoles();
        $permissions = [];
        
        foreach ($roles as $role) {
            $rolePermissions = $role->permissions()->select();
            foreach ($rolePermissions as $permission) {
                $exists = false;
                foreach ($permissions as $p) {
                    if ($p->id == $permission->id) {
                        $exists = true;
                        break;
                    }
                }
                if (!$exists) {
                    $permissions[] = $permission;
                }
            }
        }
        
        return $permissions;
    }
    
    public function hasPermission($permissionCode)
    {
        $permissions = $this->getAllPermissions();
        foreach ($permissions as $permission) {
            if ($permission->code == $permissionCode) {
                return true;
            }
        }
        return false;
    }
    
    public function hasRole($roleCode)
    {
        $roles = $this->getAllRoles();
        foreach ($roles as $role) {
            if ($role->code == $roleCode) {
                return true;
            }
        }
        return false;
    }
}
