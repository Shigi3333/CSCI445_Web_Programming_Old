<!--Link the associated CSS file and the jQuery library-->
<head>
    <meta name="author" content="Derek Suzumoto">
    <link type="text/css" rel="stylesheet" href="index.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
</head>
<!--Set some values for the header to use, and load it.-->
<?php $title = 'Recippy'; ?>
<?php $current_page = "Viewer"; ?>
<?php include 'header.php'; ?>
<?php
    //Set the server timezone.
    date_default_timezone_set("America/Denver");
    //Establish a connection to the Database.
    include 'database.php';
    $conn = getConnection();
    $recipes = getRecipes($conn);
?>
<body>
    <aside>
        <p id="SavedRecipesLabel">Saved Recipes</p>
            <form id="SearchBar">
                <input id="search" type="search" placeholder="Search Recipes:" value="" onkeydown="showRecipeSuggestions()"/>
                <button type="submit"><i class="fa fa-search" aria-hidden="true"></i></button>
            </form>
            <div id="RecipesBox">
                <?php if ($recipes->num_rows > 0): ?>
                    <?php foreach($recipes as $recipe): ?>
                        <div class="Recipe" data-id=<?php echo('"'.$recipe['id'].'"')?>>
                            <p class="recipeName"><?= $recipe['recipe_name'] ?></p>
                            <p class="sourceName"><?= $recipe['source_name'] ?></p>
                        </div>
                    <?php endforeach ?>
                <?php else: echo "<p>Try adding some recipes!</p>"?>
                <?php endif ?>
            </div>
        <a href="/Final_Project/add.php" id="RecipeCountButton">
            <p id="RecipeCount">
                <?php 
                    if($recipes->num_rows == 1){
                        echo ("1 Recipe Saved");
                    }else{
                        echo($recipes->num_rows." Recipes Saved");
                    }
                ?>
            </p>
            <p>Add More?</p>
        </a>
    </aside>
    
    <main>
        <div id="ViewWindow">
            <p id="LargePreviewText">Select a Recipe!</p>
            <p id="SmallPreviewText">Select a recipe to view it, or add your own first.</p>
        </div>
    </main>

    <div id="SuggestionsBox">
    </div>
    <!--Add the footer-->
    <?php include 'footer.php'; ?>
</body>
<script>
//After the window has loaded, call the load() function
window.onload = load;


function load(){
    $('.Recipe').click(function(){
        getRecipe($(this).attr("data-id"))
    });
    $("#SearchBar").focusout(function(){
        $("#SuggestionsBox").css("visibility","hidden");
    });
}

/**
 * AJAX function to get customer suggestions.
 * @param part - a partial name to find suggestions for.
 */
function showRecipeSuggestions() {
        //Create a new request.
        if(event.key.length == 1){
            var part = $("#search").val() + event.key;
            getSuggestions(part)
        }else{
            if ($("#search").val().length <= 1){
                $("#SuggestionsBox").html("");
                $("#SuggestionsBox").css("visibility","hidden");
            }else{
                var part = $("#search").val().slice(0,-1);
                getSuggestions(part)
            }
        }    
}

function getSuggestions(part){
    const xmlhttp = new XMLHttpRequest();
    //If the response is valid, change the value of the suggestions div to
    //reflect the response.
    xmlhttp.onreadystatechange = function() {
        $("#SuggestionsBox").html(this.responseText);
        $("#SuggestionsBox").css("visibility","visible");
    }
    //Open and send the request.
    xmlhttp.open("GET", "get_suggestions.php?name=" + part);
    xmlhttp.send();
}

function getRecipe(id){
    const xmlhttp = new XMLHttpRequest();
    //If the response is valid, change the value of the suggestions div to
    //reflect the response.
    xmlhttp.onreadystatechange = function() {
        $("#ViewWindow").html(this.responseText);

    }
    //Open and send the request.
    xmlhttp.open("GET", "get_recipe.php?id=" + id);
    xmlhttp.send();
}
</script>
