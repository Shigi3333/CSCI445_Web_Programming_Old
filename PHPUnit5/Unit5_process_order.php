<!--Link the associated CSS file-->
<head>
    <link type="text/css" rel="stylesheet" href="Unit5_process_order.css">
</head>
<!--Set some values for the header to use, and load it.-->
<?php $title = 'Thank you for your purchase!'; ?>
<?php $current_page = "Confirmation Page"; ?>
<?php include 'Unit5_Header.php'; ?>
<!--Get the data from the form submission-->
<?php
    //Set the server timezone.
    date_default_timezone_set("America/Denver");
    //Establish a connection to the Database.
    include 'Unit5_database.php';
    $conn = getConnection();
    
    //Get all the input values from the form.
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $email = $_POST['email'];
        $pid = $_POST['pet'];
        $quantity = $_POST['quantity'];
        $donate = $_POST['donation'] == 'true' ? true : false;
        $time_stamp = $_POST['time_stamp'];
    }

    //Get the associated customer and product, if they exist.
    $cust = getCustomerByEmail($conn, $email)->fetch_assoc();
    $prod = getProductByID($conn, $pid)->fetch_assoc();

    //If the customer exists, check for a duplicate order.
    if(!is_null($cust)){
        $ordcheck = getDuplicateOrder($conn, $time_stamp, $cust['id'], $prod['id'])->fetch_assoc();
    }
    //If not, there can't be a duplicate order.
    else{
        $ordcheck = NULL;
    }

    //If there is no duplicate order, ensure the quantity being processed won't
    //result in a negative in_stock quantity before generating a new order.
    if(is_null($ordcheck)){
        if($quantity > $prod['in_stock']){
            $quantity = $prod['in_stock'];
        }
    }
    //If there is a duplicate order, the quanitity is the same as in the
    //duplicate order. (Maintains consistency accross form resubmissions.)
    else{
        $quantity = $ordcheck['quantity'];
    }
?>


<body>
    <!--Display an image of the product and a thank you at the bottom-->
    <main>
        <div id="infoBox">
            <img src=<?php echo $prod['image_name']; ?> id="previewWindow" alt="Product preview window."></img><br>
            <p id="productDescription">Thank you for your order!</p>
        </div>
    </main>

    <!--Display the reciept for th eorder-->
    <aside>
        <h1>Thank you for your order!</h1><br><br>
        <p>
            <?php
                //If the customer already exists, welcome them back. 
                if (!is_null($cust)){
                    echo "Welcome back, ".$cust['first_name']."!<br><br>";
                }
                //If they don't, welcome them, and add them to the database.
                else{
                    addNewCustomer($conn, $first_name, $last_name, $email);
                    echo "Welcome to the Pet Store, ".$first_name."!<br><br>";
                    $cust = getCustomerByEmail($conn, $email)->fetch_assoc();
                }

                //If there is a duplicate order, get the order info from that.
                if(!is_null($ordcheck)){
                    $oid = $ordcheck['id'];
                    $ord = $ordcheck;
                }
                //If not, add the order to the table, and update the product stock.
                else{
                    $oid = addOrder($conn, $cust['id'], $prod['id'], $quantity, $donate, $time_stamp);
                    $ord = getOrderByID($conn, $oid)->fetch_assoc();
                    sellProductByID($conn, $prod['id'], $quantity);
                }
            ?>
            <!--Format the order information like a reciept-->
            Order ID: <?php echo $oid; ?><br><br>
            Name: <?php echo $first_name." ".$last_name; ?><br><br>
            Email: <?php echo $email; ?><br><br>
            Order: <?php echo $prod['product_name']." x ".$quantity; ?><br><br>
            Subtotal: $<?php echo $ord['price']; ?><br><br>
            Taxes (22%): $<?php echo $ord['tax']; ?><br><br>
            You are <?php if(!$donate){echo "not ";} ?> rounding your purchase to the nearest dollar.<br><br>
            Total: $<?php echo $ord['price'] + $ord['tax'] + $ord['donation']; ?>
        </p><br><br>
        <h2>We'll send an order confirmation to <?php echo $email;?>.</h2>
    </aside>
    
    <!--Add the footer-->
    <?php include 'Unit5_footer.php'; ?>
</body>
