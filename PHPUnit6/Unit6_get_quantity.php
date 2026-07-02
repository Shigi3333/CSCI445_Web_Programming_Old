<?php
/*Allows the user to see the quantity in stock of the selected product on the
order entry screen.*/

/*Get the database methods and connect.*/
include 'Unit6_database.php';
$conn = getConnection();

/*Get the product ID from the AJAX Request*/
$id = $_GET["product_id"];
/*Search the database*/
$product = getProductByID($conn, $id);
/*If there is a product with a quantity found, echo it*/
if($product->num_rows > 0) {
    $p = $product->fetch_assoc();
    $q = $p['in_stock'];
    echo $q;
}
/*If not, echo nothing*/
else{
    echo "";
}
?>