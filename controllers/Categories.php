<?php
   require_once "models/Category.php";
      class Categories{
        public function main(){
          echo "Estoy en el controlador de Categorias";
        }
        //C: (Create). Registrar Categoria
        public function categoryRegister(){
       if($_SERVER['REQUEST_METHOD'] == 'GET'){
          require_once "views/categoryRegister.view.php";
        }
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
          $category = new Category(null, $_POST['category_name']);
          $category->create_category();
         header("Location: ?c=Categories&a=getAllCategories");
        }
     }
        // R: (Read). Consultar Categorias
        public function getAllCategories(){
          $categories = new Category;
          $categories = $categories->read_categories();
          require_once "views/getAllCategories.view.php";
        }
         // R: (Read). Consultar Una Categoria
         public function getCategoryById(){
           $category = new Category();
           $category = $category->getcategory_bycode($_GET['idCategory']);
           require_once "views/getCategoryById.view.php";

         }
       // U: (Update). Actualizar Categoria
       public function categoryUpdate(){
        //Obtener la Categoria por Id
        if ($_SERVER['REQUEST_METHOD'] == 'GET'){
        $category = new Category();
        $category = $category->getcategory_bycode($_GET['idCategory']);
        require_once "views/categoryUpdate.view.php";
        }
       if ($_SERVER['REQUEST_METHOD'] == 'POST'){
        //Actualizar la categoria
        $categoryUpdate = new Category;
        $categoryUpdate->setCategoryCode($_POST['category_code']);
        $categoryUpdate->setCategoryName($_POST['category_name']);
        $categoryUpdate->update_category();
        header("Location: ?c=Categories&a=getAllCategories");
       }
      }
       // D: (Delete). Eliminar Categoria
       public function categoryDelete(){
        $category = new Category;
        $category->delete_category($_GET['idCategory']);
        header("Location: ?c=Categories&a=getAllCategories");
       }
      }
    ?>