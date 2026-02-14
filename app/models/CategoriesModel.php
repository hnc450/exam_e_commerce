<?php

    namespace App\models;

     use Container\Dic;
     use Helper\Build\Database;
    
      class CategoriesModel extends Model
      {
         protected string $table = 'categories';
         public $name;

         public function save(){
            Dic::get(Database::class)->prepare("INSERT INTO {$this->table} (name) VALUES (?)", [$this->name]);
         }
         public function all(){
            return Dic::get(Database::class)->query("SELECT * FROM {$this->table}")->fetchAll(\PDO::FETCH_OBJ);
         }
      }
?>