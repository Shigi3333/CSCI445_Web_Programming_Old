<?php 
/*Define all useful database interaction functions in this file*/ 

/*Get a mysqli connection to the sql server*/
function getConnection(){
    /*Include the credentials for the database login*/
    include 'Unit2_database_credentials.php';
    /*Create the connection*/
    $conn = new mysqli($servername, $username, $password, $database);
    /*Kill it if there's an error and report why*/
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    /*return the new connection*/
    return $conn;
}

/*Fetch the customer table*/
function getCustomers($conn){
    /*Establish the SELECT to run*/
    $sql = "SELECT * 
            FROM customer
            ORDER BY id ASC;";
    /*Run the command*/
    $result = $conn->query($sql);
    /*If the result isn't null, return it*/
    if($result->num_rows > 0){
        return $result;
    }
    /*If it is, return null and handle it in the UI*/
    else{
        return;
    }
}

/*Fetch a specific customer by their CID*/
function getCustomerByID($conn, $id){
    /*Establish the SELECT to run*/
    $sql = "SELECT * 
            FROM customer
            WHERE id = $id;";
    /*Run the command and return the results*/
    return $conn->query($sql);
}

/*Get a specific customer by their email address*/
function getCustomerByEmail($conn, $email){
    /*Establish the SELECT to run*/
    $sql = "SELECT * 
            FROM customer
            WHERE email = '$email';";
    /*Run the command and return the results*/
    return $conn->query($sql);
}

/*Add a new customer to the customer table.*/
function addNewCustomer($conn, $first_name, $last_name, $email){
    /*Prepare the sql INSERT*/
    $insert_customer = $conn->prepare('INSERT INTO customer (first_name, last_name, email) 
                                        VALUES (?, ?, ?);');
    /*Bind the parameter values passed in as the parameters to send*/
    $insert_customer->bind_param("sss", $first_name, $last_name, $email);
    /*Try to insert the new customer*/
    try{
        $insert_customer->execute();
    }
    /*Catch any SQL errors, in this case it's likely because the entry already exists*/
    catch(Exception $e){
        /*Return an error message to be displayed*/
        return "<p>Could not add customer ".$first_name." ".$last_name.", ".$email.": Customer already exists.</p>";
    }
}

function getProducts($conn){
    /*Establish the SELECT to run*/
    $sql = "SELECT * 
            FROM product;";
    /*Run the command*/
    $result = $conn->query($sql);
    /*If the result isn't null, return it*/
    if($result->num_rows > 0){
        return $result;
    }
    /*If it is, return null and handle it in the UI*/
    else{
        return;
    }
}

function getProductByID($conn, $id){
    /*Establish the SELECT to run*/
    $sql = "SELECT * 
            FROM product
            WHERE id = $id;";
    /*Run the command and return the results*/
    return $conn->query($sql);
}

function sellProductByID($conn, $id, $qty){
    /*Get the product we're working with by it's id*/
    $qty2 = getProductByID($conn, $id)->fetch_assoc();
    /*Determine how many would be left in stock after a sale*/
    $qty2 = intval($qty2['in_stock']) - $qty;
    /*Prepare the sql UPDATE statement*/
    $sell_product = $conn->prepare("UPDATE product
                                    SET in_stock = ?
                                    WHERE id = ?;");
    /*Bind the necessary params*/
    $sell_product->bind_param("ii",$qty2, $id);
    /*Attempt to update the product quantity*/
    try{
        $sell_product->execute();
    }
    /*Catch any sql errors, in this case likely because the product stock would be negative*/
    catch(Exception $e){
        /*Return an error message*/
        return "<p>Could not sell ".$qty." of product with id ".$id.": Stock value too low.</p>";
    }
}

function getOrders($conn){
    /*Establish the SELECT to run*/
    $sql = "SELECT * 
            FROM orders;";
    /*Run the command and return the results.*/
    return $conn->query($sql);
}

function addOrder($conn, $cid, $pid, $qty, $hasDon){
    /*Prepare the sql INSERT*/
    $insert_order = $conn->prepare('INSERT INTO orders (customer_id, product_id, quantity, price, tax, donation) 
                                        VALUES (?, ?, ?, ?, ?, ?);');
    /*Get the product we're working with*/
    $product = getProductByID($conn, $pid)->fetch_assoc();
    /*Calculate the subtotal, tax, donation, and total values*/
    $sub = floatval($product['price']) * $qty;
    $tax = $sub * 0.18;
    $don = ($hasDon) ? 1 - (($sub + $tax) - floor($sub + $tax)) : 0;
    /*Bind all the parameters we've created to the prepared statement*/
    $insert_order->bind_param("iiiddd", $cid, $pid, $qty, $sub, $tax, $don);
    /*Attempt to insert the new order*/
    try{
        $insert_order->execute();
    }
    /*Catch any sql exceptions*/
    catch(Exception $e){
        return "<p>Could not add order for CID:".$cid." ".$e.".</p>";
    }
}
?>