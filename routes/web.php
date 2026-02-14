<?php

  use App\controllers\HomeController;
  use App\controllers\UserController;
  use App\View;
  use Router\Router;
  use Service\AuthService;

  Router::get('/',[HomeController::class,'index']);
  Router::get('/about',[HomeController::class,'about']);
  Router::get('/contact',[HomeController::class,'contact']);  
  Router::get('/login',[HomeController::class,'login']);
  Router::get('/register',[HomeController::class,'register']);

  Router::get('/profile',[UserController::class,'index']);

  Router::get('/user/edit',function(){
     View::view('user.edit');
  });

  Router::get('/user/password',function(){
    View::view('user.password');
  });

  Router::post('/login',[UserController::class,'login']);
  Router::post('/register',[UserController::class,'register']);
  Router::get('/logout',[AuthService::class,'logout']);

  // Admin routes - Users
  Router::get('/admin/users',[App\controllers\AdminUserController::class,'index']);
  Router::get('/admin/users/create',[App\controllers\AdminUserController::class,'create']);
  Router::post('/admin/users/create',[App\controllers\AdminUserController::class,'store']);
  Router::get('/admin/users/[i:id]/edit',[App\controllers\AdminUserController::class,'edit']);
  Router::post('/admin/users/[i:id]/edit',[App\controllers\AdminUserController::class,'update']);
  Router::get('/admin/users/[i:id]/delete',[App\controllers\AdminUserController::class,'delete']);

  // Admin routes - Products
  Router::get('/admin/products',[App\controllers\ProductController::class,'index']);
  Router::get('/admin/products/create',[App\controllers\ProductController::class,'create']);
  Router::post('/admin/products/create',[App\controllers\ProductController::class,'store']);
  Router::get('/admin/products/[i:id]/edit',[App\controllers\ProductController::class,'edit']);
  Router::post('/admin/products/[i:id]/edit',[App\controllers\ProductController::class,'update']);
  Router::get('/admin/products/[i:id]/delete',[App\controllers\ProductController::class,'delete']);

  // Admin routes - Categories
  Router::get('/admin/categories',[App\controllers\CategoryController::class,'index']);
  Router::get('/admin/categories/create',[App\controllers\CategoryController::class,'create']);
  Router::post('/admin/categories/create',[App\controllers\CategoryController::class,'store']);
  Router::get('/admin/categories/[i:id]/edit',[App\controllers\CategoryController::class,'edit']);
  Router::post('/admin/categories/[i:id]/edit',[App\controllers\CategoryController::class,'update']);
  Router::get('/admin/categories/[i:id]/delete',[App\controllers\CategoryController::class,'delete']);
  
?>