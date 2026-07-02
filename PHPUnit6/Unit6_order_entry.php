<!--Link the associated CSS file and the jQuery library-->
<head>
    <link type="text/css" rel="stylesheet" href="Unit6_order_entry.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="Unit6_script.js"></script>
</head>
<!--Set some values for the header to use, and load it.-->
<?php $title = 'The Pet Store'; ?>
<?php $current_page = "Order Entry"; ?>
<?php include 'Unit6_Header.php'; ?>
<?php
    //Set the server timezone.
    date_default_timezone_set("America/Denver");
    //Establish a connection to the Database.
    include 'Unit6_database.php';
    $conn = getConnection();
    $products = getProducts($conn);
    $suggestions = FALSE;

    if (session_status() <> PHP_SESSION_ACTIVE) session_start();
    if(!isset($_SESSION['user_role'])){
        header("Location: /PHPUnit6/Unit6_index.php?err=MustSignIn");
    }
?>
<body>
    <!--Set up the form-->
    <aside>
        <form id="form">
            <!--Set up a fieldset for personal information-->
            <fieldset class="form_block">
                <legend><span class="fieldset_legend">Personal Info:</span></legend>
                <label for="first_name" class="req">First name:</label><br>
                <input type="text" id="first_name" name="first_name" value="" onkeyup="showCustomerSuggestions(this.value)"><br><br>
                <label for="last_name" class="req">Last name:</label><br>
                <input type="text" id="last_name" name="last_name" value=""><br><br>
                <label for="email" class="req">Email:</label><br>
                <input type="email" id="email" name="email" value=""><br><br>
            </fieldset>
            <!--set up a fieldset for product information-->
            <fieldset class="form_block">
                <legend><span class="fieldset_legend">Product Info:</span></legend>
                <label for="pet" class="req">Choose a box:</label><br>
                <select id="pet" name="pet" onchange="showQuantity()">
                    <option value="" disabled selected hidden>Choose a product.</option>
                    <?php foreach($products as $row): ?>
                        <?php 
                        //Iterate through every product in the products table
                        //If there are 5 or more of a product in stock, don't
                        //show the remaining quantity.
                        if($row['in_stock'] >= 5){
                            echo "<option value='".$row['id']."' data-img='".$row['image_name']."' data-stock='".$row['in_stock']."'>".$row['product_name']." - $".$row['price']."</option>";
                        }
                        //If there are between 1 and 4 of the product remaining
                        //in stock, inclusive, show how many remain.
                        else if ($row['in_stock'] > 0){
                            echo "<option value='".$row['id']."' data-img='".$row['image_name']."' data-stock='".$row['in_stock']."'>".$row['product_name']." - $".$row['price']." (".$row['in_stock']." in stock)</option>";
                        }
                        //If there are none left in stock, display that it is
                        //sold out.
                        else{
                            echo "<option value='".$row['id']."' data-img='".$row['image_name']."' data-stock='".$row['in_stock']."'>".$row['product_name']." - $".$row['price']." (SOLD OUT)</option>";
                        }?>
                    <?php endforeach ?>
                </select><br><br>
                <label for="available">Available:</label><br>
                <input type="text" id="available" name="available"><br>
                <label for="quantity" class="req">Quantity:</label><br>
                <input type="number" id="quantity" name="quantity" value="1" min="1" max="100" required title="Please choose a value between 1 and 100."><br>
            </fieldset>
            <!--Establish a section where the submit and reset buttons exist.-->
            <div class="form_block">
                <input type="submit" value="Purchase" id="submitButton">
                <input type="reset" id="resetButton">
                <input hidden type="number" id="time_stamp" name="time_stamp" value=<?php echo time();?>>
            </div>
        </form>
    </aside>
    <!--Set up a place for customer suggestions to appear.-->
    <main>
        <h2>Choose an existing customer</h2>
        <div id="suggestionsDiv"><p>No suggestions yet, start typing a first name</p></div>
    </main>
    <!--Add the footer-->
    <?php include 'Unit6_footer.php'; ?>
</body>
<script> 
/**
 * AJAX function to get the quantity of the selected product
 */
function showQuantity() {
    //Get the product id from the select menu
    var product_id = document.getElementById('pet').value;
    //Create the new request
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
        //If the response is valid, change the value of the available field to
        //the quantity.
        document.getElementById("available").value = this.responseText;
    }
    //Open and send the request.
    xmlhttp.open("GET", "Unit6_get_quantity.php?product_id=" + product_id, true);
    xmlhttp.send();
}

/**
 * AJAX function to get customer suggestions.
 * @param part - a partial name to find suggestions for.
 */
function showCustomerSuggestions(part) {
    //If the partial name has no length (empty), notify the user to start typing
    if (part.length == 0) {
        document.getElementById("suggestionsDiv").innerHTML = "<p>No suggestions yet. Please type something in the First Name box.</p>";
        return;
    }
    //Otherwise, search for suggestions and display them.
    else {
        //Create a new request.
        const xmlhttp = new XMLHttpRequest();
        //If the response is valid, change the value of the suggestions div to
        //reflect the response.
        xmlhttp.onreadystatechange = function() {
            document.getElementById("suggestionsDiv").innerHTML = this.responseText;
            highlight_row();
        }
        //Open and send the request.
        xmlhttp.open("GET", "Unit6_get_customer_suggestions.php?name=" + part);
        xmlhttp.send();
    }
}
function highlight_row() {
    var table = document.getElementById('suggestionsTable');
    if(table != null){
        var cells = table.getElementsByTagName('td');

        for (var i = 0; i < cells.length; i++) {
            // Take each cell
            var cell = cells[i];
            // do something on onclick event for cell
            cell.onclick = function () {
                // Get the row id where the cell exists
                var rowId = this.parentNode.rowIndex;

                var rowsNotSelected = table.getElementsByTagName('tr');
                    for (var row = 0; row < rowsNotSelected.length; row++) {
                        rowsNotSelected[row].classList.remove('selected');
                    }
                var rowSelected = table.getElementsByTagName('tr')[rowId];
                rowSelected.className += " selected";

                document.getElementById('first_name').value = rowSelected.cells[0].innerHTML;
                document.getElementById('last_name').value = rowSelected.cells[1].innerHTML;
                document.getElementById('email').value = rowSelected.cells[2].innerHTML;
            }
        }
    }
}
</script>
