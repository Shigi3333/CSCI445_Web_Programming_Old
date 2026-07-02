<?php
/*Get the database methods and connect.*/
include 'Unit6_database.php';
$conn = getConnection();

//Fetching Values from URL
$email=$_POST['username'];
$pass=$_POST['password'];

if(!empty($email) && !empty($pass)){
    $user = loginUser($conn, $email, $pass);
    if($user->num_rows > 0){
        $user = $user->fetch_assoc();
        if (session_status() <> PHP_SESSION_ACTIVE) session_start();
        $_SESSION['user_first_name'] = $user['first_name'];
        $_SESSION['user_last_name'] = $user['last_name'];
        $_SESSION['user_email'] = $email;
        $_SESSION['user_role'] = $user['user_role'];
        if($_SESSION['user_role'] == 1){
            header("Location: /PHPUnit6/Unit6_order_entry.php");
        }else{
            header("Location: /PHPUnit6/Unit6_adminProduct.php");
        }
    } else{
        header("Location: /PHPUnit6/Unit6_index.php?err=InvalidUser");
    }
}else{
    header("Location: /PHPUnit6/Unit6_index.php?err=NoUser");
}


?>