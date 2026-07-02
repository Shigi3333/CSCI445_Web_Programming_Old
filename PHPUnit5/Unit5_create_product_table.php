<?php
/*Allows a user on the adminProducts page to view all existing products.*/ 

/*Get the database methods and connect.*/
include 'Unit5_database.php';
$conn = getConnection();

/*Get the products table*/
$products = getProducts($conn);
/*If any possible customers are found, create a table to display them all in*/
if($products->num_rows > 0) {
    echo "<table id='productsTable'>";
    echo "<tr>";
    echo "<th>Product</th>";
    echo "<th>Image</th>";
    echo "<th>Price</th>";
    echo "<th>Quantity</th>";
    echo "<th>Inactive</th>";
    echo "</tr>";
    /*Display each customer's information*/
    foreach ($products as $row){
        echo "<tr>";
            echo "<td>".$row['product_name']."</td>";
            echo "<td>".$row['image_name']."</td>";
            echo "<td>".$row['price']."</td>";
            echo "<td>".$row['in_stock']."</td>";
            if($row['inactive'] == 1){
                echo "<td>Yes</td>";
            }else{
                echo "<td></td>";
            }
        echo "</tr>";
    }
    echo "</table>";
/*If not, notivy the user that there are no suggestions*/
}else{
    echo "<p>No products found.</p>";
}
?>