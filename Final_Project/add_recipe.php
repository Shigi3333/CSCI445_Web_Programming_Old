<meta name="author" content="Derek Suzumoto">
<?php
/*Author: Derek Suzumoto*/
/*CSCI 445 Final Project*/
/*Get the database methods and connect.*/
include 'database.php';
$conn = getConnection();

//Fetching Values from URL
$recipe_name=$_POST['RecipeName'];
$source_name=$_POST['SourceName'];
$link=$_POST['Link'];
$ingredients=$_POST['ingredients'];
$quantities=$_POST['quantities'];
$steps=$_POST['steps'];

foreach($ingredients as $i){
    echo $i."<br>";
}

addRecipe($conn, $recipe_name, $source_name, $link, $ingredients, $quantities, $steps);

echo "<script>window.close();</script>";

?>