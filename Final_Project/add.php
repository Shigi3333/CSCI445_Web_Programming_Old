<!--Link the associated CSS file and the jQuery library-->
<head>
    <link type="text/css" rel="stylesheet" href="add.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <meta name="author" content="Derek Suzumoto">
</head>
<!--Set some values for the header to use, and load it.-->
<?php $title = 'Recippy'; ?>
<?php $current_page = "Add"; ?>
<?php include 'header.php'; ?>
<?php
    //Set the server timezone.
    date_default_timezone_set("America/Denver");
    //Establish a connection to the Database.
    include 'database.php';
    $conn = getConnection();
?>
<body>
    <aside>
        <form action="add_recipe.php" target="_blank" method="post">
            <!--Set up a fieldset for personal information-->
            <div class="formBlock" id="RecipeBox">
                <fieldset>
                    <legend><span class="fieldsetLegend">Recipe Info</span></legend>
                    <label for="RecipeName" class="req">Recipe Name</label><br>
                    <input type="text" id="RecipeName" name="RecipeName" value=""><br>
                    <label for="SourceName" class="req">Source Name</label><br>
                    <input type="text" id="SourceName" name="SourceName" value=""><br>
                    <label for="Link" class="req">Link</label><br>
                    <input type="text" id="Link" name="Link" value=""><br>
                </fieldset>
            </div>
            <!--set up a fieldset for product information-->
            <div class="formBlock" id="IngredientsBox">
                <fieldset>
                    <legend><span class="fieldsetLegend">Ingredients</span></legend>
                    <input type="text" class="ingredientInput" placeholder="Ingredient" name="ingredients[0]"value="" id="i1">
                    <input type="text" class="quantityInput" placeholder="Quantity" name="quantities[0]" value="" id="q1"><br>
                    <button type="button" id="AddIngredientButton">Add Another Ingredient</button>
                </fieldset>
            </div>
            <!--Establish a section where the donation radio input sits-->
            <div class="formBlock" id="StepsBox">
                <fieldset>
                    <legend><span class="fieldsetLegend">Steps</span></legend>
                    <textarea class="stepInput" cols="90" rows="3" placeholder="Insert cooking instructions here..." name="steps[0]" value="" id="s1"></textarea><br>
                    <button type="button"  id="AddStepButton">Add Another Step</button>
                </fieldset>
            </div>
            <button type="submit" id="SubmitButton">Add Recipe</button>
        </form>
    </aside>
    
    <main>
        <div id="ViewWindow">
            <p id="LargePreviewText">Preview</p>
            <p id="SmallPreviewText">Begin adding details to the recipe to see a preview.</p>
        </div>
    </main>

    <!--Add the footer-->
    <?php include 'footer.php'; ?>
</body>
<script>
//After the window has loaded, call the load() function
window.onload = load;


function load(){
    $("#AddIngredientButton").click(function(){
        var num = $(".ingredientInput").length;
        i = "#i" + num;
        const iin = $(i).val();
        q = "#q" + num;
        const qin = $(q).val();
        if(iin == "" || qin == "" || typeof iin == 'undefined' || typeof qin == 'undefined'){
            window.alert("Please finish inputting the previous ingredient before adding a new one.");
        }else{
            num += 1;
            var newIngredient = $('<input type="text"/>').attr({class: 'ingredientInput',
                                                                name: 'ingredients[]',
                                                                placeholder: 'Ingredient',
                                                                value: "",
                                                                id: 'i'+num});

            var newQuantity = $('<input type="text"/>').attr({class: 'quantityInput',
                                                                name: 'quantities[]',
                                                                placeholder: 'Quanitity',
                                                                value: "",
                                                                id: 'q'+num});

            $(this).before(newIngredient);
            $(this).before(newQuantity);
            $(this).before("<br>")
        }
    });
    $("#AddStepButton").click(function(){
        var num = $(".stepInput").length;
        s = "#s" + num;
        const sin = $(s).val();
        if(sin == "" || typeof sin == 'undefined'){
            window.alert("Please finish inputting the previous step before adding a new one.");
        }else{
            num += 1;
            var newStep = $('<textarea/>').attr({class: 'stepInput',
                                                    cols:'90',
                                                    rows:'3',
                                                    name: 'steps[]',
                                                    placeholder: 'Insert cooking instructions here...',
                                                    value: "",
                                                    id: 's'+num,});
            $(this).before(newStep);
        }
    });
    $('body').on("click", function(){
        updateChangeListeners();
    });
}

function updateChangeListeners(){
    $('input[type="text"], textarea').on("input", function(){
        $('#ViewWindow').html('');

        const link = $('#Link').val();
        var linkWrapper = $('<a id="RecipeLinkWrapper"></a>').attr({target: "_new",
                                                                    href: link});
        $('#ViewWindow').append(linkWrapper);

        const rname = $('#RecipeName').val();
        var recipeName = $('<p id="RecipeNameViewer"></p>').html(rname);
        const sname = $("#SourceName").val();
        var sourceName = $('<p id="SourceNameViewer"></p>').html(sname);
        linkWrapper.append(recipeName, sourceName);

        var ingredientsTable = $('<table id="IngredientsTable"></table>');
        var max = $(".ingredientInput").length;
        for(i = 0; i < max; i++){
            var ingredientName = $('<td class="ingredientNameViewer"></td>');
            ingredientName.html($('.ingredientInput').eq(i).val());
            var ingredientQuantity = $('<td class="ingredientQuantityViewer"></td>');
            ingredientQuantity.html($('.quantityInput').eq(i).val());
            var row = $('<tr></tr>').append(ingredientName, ingredientQuantity);
            ingredientsTable.append(row);
        
        }
        $('#ViewWindow').append(ingredientsTable);

        max = $(".stepInput").length;
        for(i = 0; i < max; i++){
            var stepCount = $('<p class="recipeLabelViewer"></p>');
            stepCount.html((i+1)+")");
            var step = $('<p class="recipeStepViewer"></p>');
            step.html($('.stepInput').eq(i).val());
            $('#ViewWindow').append(stepCount, step);
        }

        var linkButton = $('<a id="LinkButton"></a>').attr({target: "_new",
                                                                href: link});
        linkButton.html('<p>View this Recipe from the Source</p>')

        $('#ViewWindow').append(linkButton);

    });
}

</script>
