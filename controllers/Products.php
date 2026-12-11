<?php
   require_once "models/Product.php";
   require_once "models/Category.php";
      class Products{
        public function main(){
          echo "Estoy en el controlador de Productos";
        }
        //C: (Create). Registrar Producto
        public function productRegister(){
       if($_SERVER['REQUEST_METHOD'] == 'GET'){
               $categories = new Category;
               $categories = $categories->read_categories();
          require_once "views/productRegister.view.php";
        }
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
          $product = new Product;
           $product->setCategoryCode($_POST['category_code']);
           $product->setProductName($_POST['product_name']);
          $product->create_product();
         header("Location: ?c=Products&a=getAllProducts");
        }
     }
        // R: (Read). Consultar Productos
        public function getAllProducts(){
          $products = new Product;
          $products = $products->read_products();
          require_once "views/getAllProducts.view.php";
        }
         // R: (Read). Consultar Un Producto
         public function getProductById(){
           $product = new Product();
           $product = $product->getproduct_bycode($_GET['idProduct']);
           require_once "views/getProductById.view.php";

         }
       // U: (Update). Actualizar Producto
       public function productUpdate(){
        //Obtener el Producto por Id
        if ($_SERVER['REQUEST_METHOD'] == 'GET'){
        $product = new Product();
        $product = $product->getproduct_bycode($_GET['idProduct']);
        $categories = new Category;
        $categories = $categories->getcategory_bycode($_GET['idCategory']);
        require_once "views/productUpdate.view.php";
        }
       if ($_SERVER['REQUEST_METHOD'] == 'POST'){
        //Actualizar el producto
        $productUpdate = new Product;
        $productUpdate->setProductCode($_POST['product_code']);
        $productUpdate->setCategoryCode($_POST['category_code']);
        $productUpdate->setProductName($_POST['product_name']);
        $productUpdate->update_product();
        header("Location: ?c=Products&a=getAllProducts");
       }
      }
       // D: (Delete). Eliminar Producto
       public function productDelete(){
        $product = new Product;
        $product->delete_product($_GET['idProduct']);
        header("Location: ?c=Products&a=getAllProducts");
       }
      }
    ?>