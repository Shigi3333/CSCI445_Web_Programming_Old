<!--Link the associated CSS file and the jQuery library-->
<head>
    <link type="text/css" rel="stylesheet" href="Unit6_store.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>
<!--Set some values for the header to use, and load it.-->
<?php $title = 'The Pet Store'; ?>
<?php $current_page = "Store"; ?>
<?php include 'Unit6_Header.php'; ?>
<?php
    //Set the server timezone.
    date_default_timezone_set("America/Denver");
    //Establish a connection to the Database.
    include 'Unit6_database.php';
    $conn = getConnection();
    $products = getProducts($conn);
?>
<body>
    <!--Set up the form-->
    <aside>
        <form id="form" action="/PHPUnit6/Unit6_process_order.php" target="_self" method="post">
            <!--Set up a fieldset for personal information-->
            <fieldset class="form_block">
                <legend><span class="fieldset_legend">Personal Info:</span></legend>
                <label for="first_name" class="req">First name:</label><br>
                <input type="text" id="first_name" name="first_name" value="" required pattern="[A-Za-z' ]+" title="Can only include letters, spaces, and apostrophes."><br><br>
                <label for="last_name" class="req">Last name:</label><br>
                <input type="text" id="last_name" name="last_name" value="" required pattern="[A-Za-z' ]+" title="Can only include letters, spaces, and apostrophes."><br><br>
                <label for="email" class="req">Email:</label><br>
                <input type="email" id="email" name="email" value="" required title="Please use your email."><br><br>
            </fieldset>
            <!--set up a fieldset for product information-->
            <fieldset class="form_block">
                <legend><span class="fieldset_legend">Product Info:</span></legend>
                <label for="pet" class="req">Choose a box:</label><br>
                <select id="pet" name="pet" required>
                    <option value="" disabled selected hidden>Choose a product.</option>
                    <?php foreach($products as $row): ?>
                        <?php 
                        //Make sure that the product isn't inactive
                        if($row['inactive'] == 0){
                            //If there are 5 or more of a product in stock, don't
                            //show the remaining quantity.
                            if($row['in_stock'] >= 5){
                                echo "<option value='".$row['id']."' data-img='".$row['image_name']."'>".$row['product_name']." - $".$row['price']."</option>";
                            }
                            //If there are between 1 and 4 of the product remaining
                            //in stock, inclusive, show how many remain.
                            else if ($row['in_stock'] > 0){
                                echo "<option value='".$row['id']."' data-img='".$row['image_name']."'>".$row['product_name']." - $".$row['price']." (".$row['in_stock']." in stock)</option>";
                            }
                            //If there are none left in stock, display that it
                            //is sold out.
                            else{
                                echo "<option value='".$row['id']."' data-img='".$row['image_name']."'>".$row['product_name']." - $".$row['price']." (SOLD OUT)</option>";
                            }
                        }?>
                    <?php endforeach ?>
                </select><br><br>
                <label for="quantity" class="req">Quantity:</label><br>
                <input type="number" id="quantity" name="quantity" value="1" min="1" max="100" required title="Please choose a value between 1 and 100."><br>
            </fieldset>
            <!--Establish a section where the donation radio input sits-->
            <div class="form_block">
                <label for="donation" class="req">Would you like to round up your purchase to the nearest dollar and donate the change?</label><br><br>
                <input type="radio" id="donation" name="donation" value='true' required>
                <label for="yesDonate">Yes</label><br><br>
                <input type="radio" id="donation" name="donation" value='false' required checked>
                <label for="noDonate">No</label><br><br>
                <input type="submit" id="submitButton" value="Purchase">
                <input hidden type="number" id="time_stamp" name="time_stamp" value=<?php echo time();?>>
            </div>
        </form>
    </aside>
    <!--Set up the preview window with an image of the product, and it's description-->
    <main>
        <div id="infoBox">
            <img src="img/default.jpg" id="previewWindow" alt="Product preview window."></img><br>
            <p id="productDescription">Please select a product to load a preview.</p>
        </div>
    </main>
    <!--Add the footer-->
    <?php include 'Unit6_footer.php'; ?>
</body>

<script>
//After the window has loaded, call the load() function
window.onload = load;

function setCookie(name, value, daysToLive) {
    // Encode value in order to escape semicolons, commas, and whitespace
    var cookie = name + "=" + encodeURIComponent(value);
    
    if(typeof daysToLive === "number") {
        /* Sets the max-age attribute so that the cookie expires
        after the specified number of days */
        cookie += "; max-age=" + (daysToLive*24*60*60);
        
        document.cookie = cookie;
    }
}

function load(){
    //Set up a dictionary for the descriptions of the products.
    var description_dict = {
                        '1':"The cat is a domestic species of small carnivorous mammal. It is the only " +
                                "domesticated species in the family Felidae and is commonly referred to as the " +
                                "domestic cat or house cat to distinguish it from the wild members of the family.",
                        '2':"The dog or domestic dog is a domesticated descendant of the wolf. The dog is " +
                                "derived from an ancient, extinct wolf, and the modern wolf is the dog's nearest " +
                                "living relative. The dog was the first species to be domesticated, by hunter-gatherers " +
                                "over 15,000 years ago, before the development of agriculture.",
                        '3':"Deer or true deer are hoofed ruminant mammals forming the family Cervidae. The two " +
                            "main groups of deer are the Cervinae, including the muntjac, the elk, the red deer, " +
                            "and the fallow deer; and the Capreolinae, including the reindeer, white-tailed deer, " +
                            "the roe deer, and the moose.",
                        '4':"The goat or domestic goat is a domesticated species of goat-antelope typically kept as " +
                                "livestock. It was domesticated from the wild goat of Southwest Asia and Eastern Europe. " +
                                "The goat is a member of the animal family Bovidae and the tribe Caprini, meaning it is " + 
                                " closely related to the sheep.",
                        '5': "Birds are a group of warm-blooded vertebrates constituting the class Aves, characterised " +
                                "by feathers, toothless beaked jaws, the laying of hard-shelled eggs, a high metabolic rate, " +
                                "a four-chambered heart, and a strong yet lightweight skeleton. ",
                        '': "Whoops, something went wrong."};
    var product_dict = {
                        '1':"Cat",
                        '2':"Dog",
                        '3':"Deer",
                        '4':"Goat",
                        '5':"Bird"};
    var viewed_products = [];

    //When the dropdown menu with id #pet is changed
    $('#pet').on("change", function(){
        //Get the value and image path from the selected option
        var val = $('#pet').find(":selected").attr('value');
        var img = $('#pet').find(":selected").attr('data-img');
        //Change the preview image and description
        $('#previewWindow').attr('src', img);
        $('#productDescription').html(description_dict[val]);
        //Unselect the dropdown.s
        $('#pet').blur();
        //Add this product to viewed_products if it isn't there already
        viewed_products.push(product_dict[val]);
    });
    $('#submitButton').on("click", function(){
        //Pop the last viewed element before submitting the form (This is the
        //product the user bought.)
        purchased_product = viewed_products.pop();
        //Get all the distinct products the user viewed
        viewed_products = [... new Set(viewed_products)];
        //Remove the purchased product
        const index = viewed_products.indexOf(purchased_product);
        if(index > -1){
            viewed_products.splice(index, 1);
        }
        //Convert the viewed products array to JSON
        json_str = JSON.stringify(viewed_products);
        //Save the cookie
        setCookie('viewed_products_cookie', json_str, 1)
        console.log(json_str);
    });
}
</script>