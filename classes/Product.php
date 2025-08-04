<?php
require_once "Database.php";

class Product extends Database {

    public function addproduct($request){
        $product_name = $request['product_name'];
        $price = $request['price'];
        $quantity = $request['quantity'];

        $sql = "INSERT INTO products(`product_name`, `price`, `quantity`) VALUES('$product_name', '$price', '$quantity')";

        if($this->conn->query($sql)){
            header('location: ../views/dashboard.php'); 
            exit;                         
        }else{
            die('Error creating the user: '. $this->conn->error);
        }

    }

    public function getAllproducts(){
        $sql = "SELECT * FROM products";

        if($result = $this->conn->query($sql)){
            return $result;
        }else{
            die('Error retrieving all products:' . $this->conn->error);
        }

    }

    public function getproduct(){

        $id = $_GET['id'];
        
        $sql = "SELECT * FROM products WHERE id = '$id' ";

        if($result = $this->conn->query($sql)){
            return $result->fetch_assoc(); 
        }else{
            die('Error retrieving the product: ' . $this->conn->error);
        }

    }

    public function productupdate($request){
        session_start();
        $product_name = $request['product_name'];
        $price        = $request['price'];
        $quantity     = $request['quantity'];
        $id = $_GET['id'];

        $sql = "UPDATE products
                SET product_name = '$product_name',
                    price        = '$price',
                    quantity     = '$quantity' 
                WHERE id = $id ";
        if($this->conn->query($sql)){
            header('location: ../views/dashboard.php');
            exit;
        }else{
            die('Error updating the product:' . $this->conn->error);
        }

    }

    public function productdelete(){

        $id = $_GET['id'];
        
        $sql = "DELETE FROM products WHERE id = '$id' ";

        if($this->conn->query($sql)){
            header('location: ../views/dashboard.php');
            exit;

        }else{
            die('Error deleting your product: '. $this->conn->error);
        }

    }

    public function buyproduct($request){

        $_SESSION['buy_quantity'] = $request['buy_quantity'];

    }

    public function payment($total_quantity, $buy_quantity, $payment, $price){

        $id = $_GET['id'];

        $total_price = $price * $buy_quantity;

        if($payment < $total_price){
            die('paymento is shortage');
            
        }
        
        $left_quantity     = $total_quantity - $buy_quantity;


        $sql = "UPDATE products
                SET    quantity     = '$left_quantity' 
                WHERE  id = $id ";

        if($this->conn->query($sql)){

            unset($_SESSION['buy_quantity']);

            header('location: ../views/dashboard.php');
            exit;

        }else{
            die('Error payment' . $this->conn->error);
        }

        

    }



}



?>