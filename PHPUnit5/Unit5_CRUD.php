<?php
/*Get the database methods and connect.*/
include 'Unit5_database.php';
$conn = getConnection();

//Fetching Values from URL
$crud=$_POST['crud'];
$name=$_POST['product_name'];
$image=$_POST['product_image'];
$quantity=$_POST['quantity'];
$price=$_POST['price'];
$inactive=$_POST['inactive'];

if($crud == "update"){
    $e = updateProductByName($conn, $name, $image, $quantity, $price, $inactive);
    if(is_null($e)){
        echo "Product Updated: ".$name." (".$image.") x ".$quantity.", $".$price." Inactive: ".$inactive;
    }else{
        echo $e;
    }
}else if ($crud == "delete"){
    $pid = getProductByName($conn, $name, $image)->fetch_assoc()['id'];
    $orders = getOrdersWithProductID($conn, $pid);
    if($orders->num_rows > 0){
        echo "Cannot delete product ".$name.". Pending orders with this product exist.";
    }else{
        $e = deleteProductByName($conn, $name, $image);
        if(is_null($e)){
            echo "Product Deleted: ".$name." (".$image.")";
        }else{
            echo $e;
        }
    }
}else{
    $e = addProduct($conn, $name, $image, $quantity, $price, $inactive);
    if(is_null($e)){
        echo "Product Updated: ".$name." (".$image.") x ".$quantity.", $".$price." Inactive: ".$inactive;
    }else{
        echo($e);
    }
}

?>