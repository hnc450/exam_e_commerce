<?php

   namespace App\controllers;

   use App\View;
use Container\Dic;
use Service\AuthService;

  class HomeController  extends Controller
  {

    public function index()
    {
      $categories = new \App\models\CategoriesModel();
      $categories = $categories->all();
      View::view('index' , ['categories' => $categories]);
    }

    public function login(){
      
      Dic::get(AuthService::class)->isLogin();
      View::view('login');
    }
    public function register(){
      Dic::get(AuthService::class)->isLogin();
      View::view('register');
    }
    

    
  }

?>