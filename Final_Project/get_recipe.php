<meta name="author" content="Derek Suzumoto">
<?php
/*Author: Derek Suzumoto*/
/*CSCI 445 Final Project*/
/*Allows a user on the viewer page to select and load a recipe.*/ 

/*Get the database methods and connect.*/
include 'database.php';
$conn = getConnection();

/*Get the partial name from the AJAX request*/
$id = $_GET["id"];
/*Search the database*/
$recipes = getRecipeById($conn, $id);
/*If any possible customers are found, create a table to display them all in*/
if($recipes->num_rows > 0) {
    $recipe = $recipes->fetch_assoc();
    echo'<a id="RecipeLinkWrapper" target="_new" href="'.$recipe['link'].'"><p id="RecipeNameViewer">'.$recipe['recipe_name'].'</p>';
    echo'<p id="SourceNameViewer">'.$recipe['source_name'].'</p></a>';
    echo'<table id="IngredientsTable">';
    $quantities = getQuantitiesByRecipeId($conn, $recipe['id']);
    foreach ($quantities as $row){
        $ingredient = getIngredientById($conn, $row['ingredient_id'])->fetch_assoc();
        echo'<tr>';
        echo'<td class="ingredientNameViewer">'.$ingredient['ingredient_name'].'</td>';
        echo'<td class="ingredientQuantityViewer">'.$row['quantity'].'</td>';
        echo'</tr>';
    }
    echo'</table>';
    $instructions = getInstructionsByRecipeId($conn, $recipe['id']);
    foreach ($instructions as $row){
        echo'<p class="recipeLabelViewer">'.$row['step_number'].')</p>';
        echo'<p class="recipeStepViewer">'.$row['step'].'</p>';
    }
    echo'<a id="LinkButton" href="'.$recipe['link'].'" target="_new"><p>View this Recipe from the Source</p></a>';

/*If not, notivy the user that there are no suggestions*/
}else{
    echo'<p id="LargePreviewText">Select a Recipe!</p><p id="SmallPreviewText">Select a recipe to view it, or add your own first.</p>';
}
?>