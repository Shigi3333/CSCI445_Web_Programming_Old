<head>
    <link type="text/css" rel="stylesheet" href="unit1_store.css">
</head>
<?php $title = 'The Pet Store'; ?>
<?php $current_page = "Home Page"; ?>
<?php require_once(__DIR__.'/unit1_header.php'); ?>
<body>
    <aside>
        <form action="/PHPUnit1/unit1_process_order.php" target="_blank" method="post">
            <fieldset class="form_block">
                <legend><span class="fieldset_legend">Personal Info:</span></legend>
                <label for="first_name" class="req">First name:</label><br>
                <input type="text" id="first_name" name="first_name" value="" required pattern="[A-Za-z' ]+" title="Can only include letters, spaces, and apostrophes."><br><br>
                <label for="last_name" class="req">Last name:</label><br>
                <input type="text" id="last_name" name="last_name" value="" required pattern="[A-Za-z' ]+" title="Can only include letters, spaces, and apostrophes."><br><br>
                <label for="email" class="req">Email:</label><br>
                <input type="email" id="email" name="email" value="" required title="Please use your email."><br><br>
            </fieldset>
            <fieldset class="form_block">
                <legend><span class="fieldset_legend">Product Info:</span></legend>
                <label for="pet" class="req">Choose a box:</label><br>
                <select id="pet" name="pet" required>
                    <option value="" disabled selected hidden>Choose a product.</option>
                    <option value="Cat">Cat - $29.99</option>
                    <option value="Dog">Dog - $39.99</option>
                    <option value="Deer">Deer - $49.99</option>
                    <option value="Goat">Goat - $59.99</option>
                    <option value="Bird">Bird - $69.99</option>
                </select><br><br>
                <label for="quantity" class="req">Quantity:</label><br>
                <input type="number" id="quantity" name="quantity" value="1" min="1" max="100" required title="Please choose a value between 1 and 100."><br>
            </fieldset>
            <div class="form_block">
                <label for="donation" class="req">Would you like to round up your purchase to the nearest dollar and donate the change?</label><br><br>
                <input type="radio" id="yesDonate" name="donation" value="Yes" required>
                <label for="yesDonate">Yes</label><br><br>
                <input type="radio" id="noDonate" name="donation" value="No" required checked>
                <label for="noDonate">No</label><br><br>
                <input type="submit" value="Purchase">
            </div>
        </form>
    </aside>
    <main>
        <div id="infoBox">
            <img src="img/default.jpg" id="previewWindow" alt="Product preview window."></img><br>
            <p id="productDescription">Please select a product to load a preview.</p>
        </div>
    </main>
    <?php require_once(__DIR__.'/unit1_footer.php'); ?>
</body>

<script>
/*Code to update the product section of the page based on the dropdown option selected.*/
//Declare some variables for use later.
var productPic;
var productDesc;
var descriptionDict = {"Cat":"The cat is a domestic species of small carnivorous mammal. It is the only " +
                                "domesticated species in the family Felidae and is commonly referred to as the " +
                                "domestic cat or house cat to distinguish it from the wild members of the family.",
                        "Dog":"The dog or domestic dog is a domesticated descendant of the wolf. The dog is " +
                                "derived from an ancient, extinct wolf, and the modern wolf is the dog's nearest " +
                                "living relative. The dog was the first species to be domesticated, by hunter-gatherers " +
                                "over 15,000 years ago, before the development of agriculture.",
                        "Deer":"Deer or true deer are hoofed ruminant mammals forming the family Cervidae. The two " +
                            "main groups of deer are the Cervinae, including the muntjac, the elk, the red deer, " +
                            "and the fallow deer; and the Capreolinae, including the reindeer, white-tailed deer, " +
                            "the roe deer, and the moose.",
                        "Goat":"The goat or domestic goat is a domesticated species of goat-antelope typically kept as " +
                                "livestock. It was domesticated from the wild goat of Southwest Asia and Eastern Europe. " +
                                "The goat is a member of the animal family Bovidae and the tribe Caprini, meaning it is " + 
                                " closely related to the sheep.",
                        "Bird": "Birds are a group of warm-blooded vertebrates constituting the class Aves, characterised " +
                                "by feathers, toothless beaked jaws, the laying of hard-shelled eggs, a high metabolic rate, " +
                                "a four-chambered heart, and a strong yet lightweight skeleton. ",
                        "": "Whoops, something went wrong."};

//After the window has loaded, call the load() function. (Keeps DOM calls from being made before the DOM is loaded)
window.onload = load;
/*Initialize the webpage with some defaults, and define a few variables.*/
function load(){
    //Pre-load a couple important elements.
    productSelector = document.getElementById("pet");
    productPic = document.getElementById("previewWindow");
    productDesc = document.getElementById("productDescription")
    //Add an event listener to the productSelector.
    productSelector.addEventListener("change", updateProduct, false);
}

/*Function called when event listener for the product selector is triggered*/
function updateProduct(){
    //Grab the value from the dropdown.
    var v = productSelector.value;
    //Change the image to img/[dropdown value].jpg.
    if(v != ""){
        productPic.src = "img/"+v+".jpg";
    }
    //Change the product description.
    productDesc.innerHTML = descriptionDict[v]
    //Unfocus the dropdown menu.
    productSelector.blur();
}
</script>