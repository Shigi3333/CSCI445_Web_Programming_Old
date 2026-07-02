<!DOCTYPE html>
<html lang="en">
<head>
    <!--Declare all the meaningful meta information and link the necessary files-->
	<title><?php echo($title); ?></title>
	<meta charset="UTF-8">
	<meta name="author" content="Derek Suzumoto">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link type="text/css" rel="stylesheet" href="Unit6_common.css">
    <link type="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<!--Create the header with some text-->
<header> 
	<h1>Welcome to the pet store</h1>
    <p>Less animal cruelty than PETA</p>
    <!--Establish a nav bar-->
    <nav class="desktop">
    <!--Use PHP to detect the $current_page variable and make the proper button active.-->
	<?php
        if (session_status() <> PHP_SESSION_ACTIVE) session_start();
        if(!isset($_SESSION['user_role'])){
            $pages = array("Home" => "/PHPUnit6/Unit6_index.php",
                            "Store" => "/PHPUnit6/Unit6_store.php"); 
        }else if ($_SESSION['user_role'] == 1){
            $pages = array("Home" => "/PHPUnit6/Unit6_index.php",
                            "Order Entry" => "/PHPUnit6/Unit6_order_entry.php",
                            "Admin" => "/PHPUnit6/Unit6_admin.php",
                            "Log Out" => "/PHPUnit6/Unit6_logout.php");
        }else{
            $pages = array("Home" => "/PHPUnit6/Unit6_index.php",
                            "Store" => "/PHPUnit6/Unit6_store.php",
                            "Order Entry" => "/PHPUnit6/Unit6_order_entry.php",
                            "Products" => "/PHPUnit6/Unit6_adminProduct.php",
                            "Admin" => "/PHPUnit6/Unit6_admin.php",
                            "Log Out" => "/PHPUnit6/Unit6_logout.php");
        }
        foreach ($pages as $page_name => $page_path){
            if($page_name === $current_page && $page_name == "Admin"){
                print '<a href="'.$page_path.'" class="active admin">'.$page_name.'</a>';
            }else if($page_name === "Admin"){
                print '<a href="'.$page_path.'" class="admin">'.$page_name.'</a>';
            }else if ($page_name === $current_page){
                print '<a href="'.$page_path.'" class="active">'.$page_name.'</a>';
            }else{
                print '<a href="'.$page_path.'">'.$page_name.'</a>';
            }
        }
        if(isset($_SESSION['user_first_name'])){
            print "<div id='loginMessage'><p>Logged in as: ".$_SESSION['user_first_name']."</p></div>";
        }
        
    ?>
	<!--Add a hamburger menu button for mobile users-->
	<a href="javascript:void(0);" class="icon" onclick="navMenuToggle()">
		<i class="fa fa-bars"></i>
	</a>
</nav>
</header>
<!--Declare a script to toggle the menu between desktop and responsive-->
<script>
	function navMenuToggle(){
        var x = document.getElementsByTagName("nav")[0];
        if(x.className === "desktop"){
            x.className += " responsive";
        }else{
            x.className = "desktop";
        }
    }
</script>