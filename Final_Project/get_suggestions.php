<meta name="author" content="Derek Suzumoto">
<?php
/*Author: Derek Suzumoto*/
/*CSCI 445 Final Project*/
/*Allows a user on the viewer page to recieve suggestions for existing
recipes in the DB.*/ 

/*Get the database methods and connect.*/
include 'database.php';
$conn = getConnection();

/*Get the partial name from the AJAX request*/
$partial_name = $_GET["name"];
/*Search the database*/
$recipes = suggestRecipes($conn, $partial_name);
/*If any possible customers are found, create a table to display them all in*/
if($recipes->num_rows > 0) {
    foreach ($recipes as $row){
        echo '<div class="Recipe" data-id="'.$row['id'].'">';
            echo '<p class="recipeName">'.$row['recipe_name'].'</p>';
            echo '<p class="sourceName">'.$row['source_name'].'</p>';
        echo "</div>";
    }
/*If not, notivy the user that there are no suggestions*/
}else{
    echo'<p id="SearchNotFoundMessage">Whoops! Try typing something else.</p>';
}
?>