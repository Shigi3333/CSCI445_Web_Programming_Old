<!--Link the associated CSS file and the jQuery library-->
<head>
    <link type="text/css" rel="stylesheet" href="Unit6_adminProduct.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>
<!--Set some values for the header to use, and load it.-->
<?php $title = 'The Pet Store'; ?>
<?php $current_page = "Products"; ?>
<?php include 'Unit6_Header.php'; ?>
<?php
    //Set the server timezone.
    date_default_timezone_set("America/Denver");
    //Establish a connection to the Database.
    include 'Unit6_database.php';
    $conn = getConnection();
    $products = getProducts($conn);

    if (session_status() <> PHP_SESSION_ACTIVE) session_start();
    if(!isset($_SESSION['user_role'])){
        header("Location: /PHPUnit6/Unit6_index.php?err=MustSignIn");
    }else if(!($_SESSION['user_role'] == 2)){
        header("Location: /PHPUnit6/Unit6_index.php?err=AccessDenied");
    }
?>
<body>
    <!--Set up the form-->
    <aside>
        <form id="form">
            <!--set up a fieldset for product information-->
            <fieldset class="form_block">
                <legend><span class="fieldset_legend">Product Info:</span></legend>
                <label for="name" class="req">Name:</label><br>
                <input type="text" id="name" name="name"><br>
                <label for="image" class="req">Image:</label><br>
                <input type="text" id="image" name="image"><br>
                <label for="quantity">Quantity:</label><br>
                <input type="number" id="quantity" name="quantity"><br>
                <label for="price">Price:</label><br>
                <input type="text" id="price" name="price"><br>
                <label for="inactive" class="req">Set Inactive?</label><br>
                <input type="checkbox" id="inactive" name="inactive"><br>
            </fieldset>
            <!--Establish a section where the donation radio input sits-->
            <div class="form_block">
                <input type="button" value="Add Pet" id="addPetButton" onclick="validateForm('create')">
                <input type="button" value="Update" id="updateButton" onclick="validateForm('update')">
                <input type="button" value="Delete" id="deleteButton" onclick="validateForm('delete')">
            </div>
        </form>
    </aside>
    <!--Set up the preview window with an image of the product, and it's description-->
    <main>
        <h2>Pets</h2>
        <div id="productDiv"></div> <br>
        <div id="errorBox"><p id="error"></p></div>
    </main>
    <!--Add the footer-->
    <?php include 'Unit6_footer.php'; ?>
</body>

<script>
function validateForm(crud){
    var name = $("#name").val();
    var image = $("#image").val();
    var quantity = $("#quantity").val();
    var price = $('#price').val();
    var inactive = $('#inactive').prop('checked');
    // Returns successful data submission message when the entered information is stored in database.
    var dataString = 'crud=' + crud + '&product_name='+ name + '&product_image='+ image + '&quantity='+ quantity + '&price='+ price + '&inactive=' + inactive;
    if(name==''){
        $('#error').html("Please provide a product name.");
        $('#name').focus();
    }else if(image==''){
        $('#error').html("Please provide an image name.");
        $('#image').focus();
    }else{
        if(crud != 'delete' || confirm("You are about to delete a products from the products table. Procede?") == true){
            if(quantity = ""){
                quantity = 0;
            }
            if(price = ""){
                price = 0;
            }
            // AJAX Code To Submit Form.
            $.ajax({type: "POST",
                    url: "Unit6_CRUD.php",
                    data: dataString,
                    cache: false,
                    success: function(result){
                        alert(result);
                        $("#name").val("");
                        $("#image").val("");
                        $("#quantity").val("");
                        $('#price').val("");
                        $('#inactive').prop('checked',false);
                        $('#error').html("");
                        showProducts();
                    }
            });
        }
    }
    return false;
}

/**
 * AJAX function to get customer suggestions.
 * @param part - a partial name to find suggestions for.
 */
function showProducts(){
    const xmlhttp = new XMLHttpRequest();
    //If the response is valid, change the value of the suggestions div to
    //reflect the response.
    xmlhttp.onreadystatechange = function() {
        document.getElementById("productDiv").innerHTML = this.responseText;
        highlight_row();
    }
    //Open and send the request.
    xmlhttp.open("GET", "Unit6_create_product_table.php");
    xmlhttp.send();
}

function highlight_row() {
    var table = document.getElementById('productsTable');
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

                document.getElementById('name').value = rowSelected.cells[0].innerHTML;
                document.getElementById('image').value = rowSelected.cells[1].innerHTML;
                document.getElementById('price').value = rowSelected.cells[2].innerHTML;
                document.getElementById('quantity').value = rowSelected.cells[3].innerHTML;
                if(rowSelected.cells[4].innerHTML == "Yes"){
                    document.getElementById('inactive').checked = true;
                }else{
                    document.getElementById('inactive').checked = false;
                }
            }
        }
    }
}

$(document).ready(function(){
    showProducts();
});
</script>