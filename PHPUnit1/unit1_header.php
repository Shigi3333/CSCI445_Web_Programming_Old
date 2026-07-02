<head>
	<title><?php echo($title); ?></title>
	<meta charset="UTF-8">
	<meta name="author" content="Derek Suzumoto">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link type="text/css" rel="stylesheet" href="unit1_common.css">
    <link type="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<header> 
	<h1>Welcome to the pet store</h1>
    <p>Less animal cruelty than PETA</p>
    <nav class="desktop">
	<?php
        $pages = array("Home Page" => "/PHPUnit1/unit1_store.php",
                        "Cats" => "/PHPUnit1/unit1_store.php",
                        "Dogs" => "/PHPUnit1/unit1_store.php",
						"Deer" => "/PHPUnit1/unit1_store.php",
						"Goats" => "/PHPUnit1/unit1_store.php",
						"Birds" => "/PHPUnit1/unit1_store.php"); 

        foreach ($pages as $page_name => $page_path){
            if($page_name === $current_page){
                print '<a href="'.$page_path.'" class="active">'.$page_name.'</a>';
            }else{
                print '<a href="'.$page_path.'">'.$page_name.'</a>';
            }
        }
    ?>
	
	<a href="javascript:void(0);" class="icon" onclick="navMenuToggle()">
		<i class="fa fa-bars"></i>
	</a>
</nav>
</header>
<script>
	/*Function to control the toggle between the mobile and desktop nav menu.*/
	function navMenuToggle(){
    var x = document.getElementsByTagName("nav")[0];
    if(x.className === "desktop"){
        x.className += " responsive";
    }else{
        x.className = "desktop";
    }
}

</script>