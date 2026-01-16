<?php

use app\middleware\AuthMiddleware;
use app\middleware\PermissionMiddleware;
use app\middleware\ApiAuthMiddleware;
use think\facade\Route;

Route::get('think', function () {
    return 'hello,ThinkPHP6!';
});

Route::group('admin', function () {
    Route::post('login', 'admin.LoginController/login');
    Route::post('logout', 'admin.LoginController/logout');
    Route::get('info', 'admin.LoginController/info');

    Route::group('', function () {
        Route::get('/', 'admin.Index/index');
        Route::get('index', 'admin.Index/index');
        Route::get('dashboard', 'admin.Index/dashboard');
        
        Route::group('menu', function () {
            Route::get('index', 'admin.MenuController/index');
            Route::post('add', 'admin.MenuController/add');
            Route::post('edit', 'admin.MenuController/edit');
            Route::post('delete', 'admin.MenuController/delete');
        })->middleware(PermissionMiddleware::class);
        
        Route::group('role', function () {
            Route::get('index', 'admin.RoleController/index');
            Route::post('add', 'admin.RoleController/add');
            Route::post('edit', 'admin.RoleController/edit');
            Route::post('delete', 'admin.RoleController/delete');
            Route::get('permissions', 'admin.RoleController/permissions');
            Route::post('assignPermissions', 'admin.RoleController/assignPermissions');
            Route::get('allPermissions', 'admin.RoleController/allPermissions');
        })->middleware(PermissionMiddleware::class);
        
        Route::group('permission', function () {
            Route::get('index', 'admin.PermissionController/index');
            Route::post('add', 'admin.PermissionController/add');
            Route::post('edit', 'admin.PermissionController/edit');
            Route::post('delete', 'admin.PermissionController/delete');
            Route::get('roles', 'admin.PermissionController/roles');
        })->middleware(PermissionMiddleware::class);
        
        Route::group('user', function () {
            Route::get('index', 'admin.UserController/index');
            Route::post('add', 'admin.UserController/add');
            Route::post('edit', 'admin.UserController/edit');
            Route::post('delete', 'admin.UserController/delete');
            Route::get('roles', 'admin.UserController/roles');
            Route::post('assignRoles', 'admin.UserController/assignRoles');
            Route::get('permissions', 'admin.UserController/permissions');
        })->middleware(PermissionMiddleware::class);
    })->middleware(AuthMiddleware::class);
});

Route::group('api', function () {
    Route::get('/', 'api.Index/index');
    Route::get('index', 'api.Index/index');
    Route::get('info', 'api.Index/info');
    
    Route::post('auth/login', 'api.AuthController/login');
    Route::post('auth/refresh', 'api.AuthController/refreshToken');
    Route::post('auth/logout', 'api.AuthController/logout');
    
    Route::group('', function () {
        Route::get('auth/me', 'api.AuthController/me');
        Route::get('user', 'api.UserController/index');
        Route::post('user/update', 'api.UserController/update');
        Route::post('user/change-password', 'api.UserController/changePassword');
    })->middleware(ApiAuthMiddleware::class);
});
