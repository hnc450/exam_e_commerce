<?php 
    namespace Service;

    class AuthService {
         public function isLogin()
         {
           isset($_SESSION['user']) ? true : false;
         }
    }
?>