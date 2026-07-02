<?php
/*Get the database methods and connect.*/
include 'Unit5_database.php';
$conn = getConnection();

//Fetching Values from URL
$first_name=$_POST['first_name'];
$last_name=$_POST['last_name'];
$email=$_POST['email'];
$pid = $_POST['pid'];
$quantity = $_POST['quantity'];
$time_stamp = $_POST['time_stamp'];

$cid = getCustomerByEmail($conn, $email);
if($cid->num_rows > 0){
    $cid = $cid->fetch_assoc()['id'];
    $ordcheck = getDuplicateOrder($conn, $time_stamp, $cid, $pid)->fetch_assoc();
}else{
    addNewCustomer($conn, $first_name, $last_name, $email);
    $cid = getCustomerByEmail($conn, $email)->fetch_assoc()['id'];
    $ordcheck = NULL;
}

if(is_null($ordcheck)){
    $oid = addOrder($conn, $cid, $pid, $quantity, false, $time_stamp);
    $product_name = getProductByID($conn, $pid)->fetch_assoc()['product_name'];
    $order = getOrderByID($conn, $oid)->fetch_assoc();
    $total = $order['price'] + $order['tax'] + $order['donation'];

    echo "Order #".strval($oid)." Placed!\nName: ".$first_name." ".$last_name."\nOrder: ".strval($quantity)." x ".$product_name."\nTotal: ".strval($total);
}else{
    $cust = getCustomerByID($conn, $ordcheck['customer_id'])->fetch_assoc();
    $prod = getProductByID($conn, $ordcheck['product_id'])->fetch_assoc();
    $total = $ordcheck['price'] + $ordcheck['tax'] + $ordcheck['donation'];
    echo "Order #".strval($ordcheck['id'])." Placed!\nName: ".$cust['first_name']." ".$cust['last_name']."\nOrder: ".strval($ordcheck['quantity'])." x ".$prod['product_name']."\nTotal: ".strval($total);
}

?>