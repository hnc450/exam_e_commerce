<?php

   namespace App\controllers;

   use App\View;


  class HomeController  extends Controller
  {

    public function index()
    {
     
    }

    public function login(){
      View::view('login');
    }
    public function register(){
      View::view('register');
    }
    

    
  }

?>