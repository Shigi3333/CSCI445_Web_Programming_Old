<?php 
/*Define all useful database interaction functions in this file*/ 

/**
 * Get a connection to the database.
 * 
 * Generates a new MySQLi connection with the login credentials from
 * Unit3_database_credentials.php, killing the connection if there
 * is an error.
*/
function getConnection(){
    /*Include the credentials for the database login*/
    include 'Unit6_database_credentials.php';
    /*Create the connection*/
    $conn = new mysqli($servername, $username, $password, $database);
    /*Kill it if there's an error and report why*/
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    /*return the new connection*/
    return $conn;
}

/**
 * Get the customers table
 * 
 * Get's the entire customer table, returning each row in the table
 * as a row in results.
 * 
 * @param MySQLiConnection $conn A connection to the SQL database.
 * @return SQLData The customers table represented as rows.
 */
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

/**
 * Get a customer by their id
 * 
 * Gets a particular customer with a given ID, returning all of
 * that customer's information.
 * 
 * @param MySQLiConnection $conn A connection to the SQL database.
 * @param int $id The customer ID to search for.
 * @return SQLData The customer entry.
 */
function getCustomerByID($conn, $id){
    /*Establish the SELECT to run*/
    $sql = "SELECT * 
            FROM customer
            WHERE id = ?;";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    /*Run the command and return the results*/
    return $stmt->get_result();
}

/**
 * Get suggestions for a customer's name
 * 
 * Given a partial name string, this method searches all customer entries for
 * names that begin with that partial string.
 * 
 * @param MySQLiConnection $conn A connection to the SQL database.
 * @param string The partial name to find suggestions for.
 * @return SQLData All possible customers in the database..
 */
function getCustomerSuggestionsByFirstName($conn, $name){
    /*Establish the SELECT to run*/
    $sql = "SELECT *
            FROM customer
            WHERE UPPER(first_name) LIKE UPPER(CONCAT(?, '%'))";
    /*Prepare statement and bind vars*/
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $name);
    /*Execute and return results*/
    $stmt->execute();
    return $stmt->get_result();
}

/**
 * Get a customer by their email
 * 
 * Gets a particular customer with a given email, returning all of
 * that customer's information.
 * 
 * @param MySQLiConnection $conn A connection to the SQL database.
 * @param string $email The customer email to search for.
 * @return SQLData The customer entry.
 */
function getCustomerByEmail($conn, $email){
    /*Establish the SELECT to run*/
    $sql = "SELECT * 
            FROM customer
            WHERE email = ?;";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    /*Run the command and return the results*/
    return $stmt->get_result();
}

/**
 * Add a customer to the database.
 * 
 * Creates a new customer entry in the customers table, populated with
 * the appropriate data and given a unique ID.
 * 
 * @param MySQLiConnection $conn A connection to the SQL database.
 * @param string $first_name The customer's first name.
 * @param string $last_name The customer's last name.
 * @param string $email The customer's email.
 * @return SQLData The customer entry.
 */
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

/**
 * Get the products table
 * 
 * Get's the entire products table, returning each row in the table
 * as a row in results.
 * 
 * @param MySQLiConnection $conn A connection to the SQL database.
 * @return SQLData The products table represented as rows.
 */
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

/**
 * Get a product by it's id
 * 
 * Gets a particular product with a given ID, returning all of
 * that product's information.
 * 
 * @param MySQLiConnection $conn A connection to the SQL database.
 * @param int $id The product ID to search for.
 * @return SQLData The product entry.
 */
function getProductByID($conn, $id){
    /*Establish the SELECT to run*/
    $sql = "SELECT * 
    FROM product
    WHERE id = ?;";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    /*Run the command and return the results*/
    return $stmt->get_result();
}

/**
 * Get a product by it's name and image
 * 
 * Gets a particular product with a given name and image, returning all of
 * that product's information.
 * 
 * @param MySQLiConnection $conn A connection to the SQL database.
 * @param string $name The product name to search for.
 * @param string $img The product image to search for.
 * @return SQLData The product entry.
 */
function getProductByName($conn, $name, $img){
    /*Establish the SELECT to run*/
    $sql = "SELECT * 
    FROM product
    WHERE product_name = ?
    AND image_name = ?;";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $name, $img);
    $stmt->execute();
    /*Run the command and return the results*/
    return $stmt->get_result();
}

/**
 * add a product to the database
 * 
 * create a new product table entry with the provided properties.
 * 
 * @param MySQLiConnection $conn A connection to the SQL database.
 * @param string $name - the product name to search for.
 * @param string $img - the product image path to search for.
 * @param int $qty - the quantity of the product.
 * @param int $p - the price of the product
 * @param int $i - the inactivity of the product
 * @return Exception - null if no exception encountered.
 */
function addProduct($conn, $name, $img, $p, $q, $i){
    /*Establish the SELECT to run*/
    $sql = "INSERT 
    INTO product (product_name, image_name, price, in_stock, inactive) 
    VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if($i==="true"){
        $i = 1;
    }else{
        $i = 0;
    }
    $p = floatval($p);
    $stmt->bind_param("ssdii", $name, $img, $p, $qty, $i);
    try{
        $stmt->execute();
        return NULL;
    }catch(Exception $e){
        return $e;
    }
}

/**
 * Sells a certain amount of a product.
 * 
 * Given a product id, and an ammount to sell, this method will update
 * the quantity of the provided product, subtracting the quantity sold.
 * If the quantity sold is greater than the quantity in the table, the program
 * will sell the quantity available, so that negative stock is not sold.
 * 
 * @param MySQLiConnection $conn A connection to the SQL database.
 * @param int $id The product ID to update.
 * @param int $qty The quantity to sell.
 * @return ErrorMessage An error message, or nothing.
 */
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

/**
 * update a product by it's name and image
 * 
 * Gets a particular product with a name and image, and updates it's entry in
 * database.
 * 
 * @param MySQLiConnection $conn A connection to the SQL database.
 * @param string $name - the product name to search for.
 * @param string $img - the product image path to search for.
 * @param int $qty - the quantity of the product.
 * @param int $p - the price of the product
 * @param int $i - the inactivity of the product
 * @return Exception - null if no exceptions found
 */
function updateProductByName($conn, $name, $img, $qty, $p, $i){
    /*Establish the SELECT to run*/
    $sql = "UPDATE product
    SET price = ?, in_stock = ?, inactive = ?
    WHERE product_name = ?
    AND image_name = ?;";
    $stmt = $conn->prepare($sql);
    if($i==="true"){
        $i = 1;
    }else{
        $i = 0;
    }
    $p = floatval($p);
    $stmt->bind_param("diiss", $p, $qty, $i, $name, $img);
    try{
        $stmt->execute();
        return NULL;
    }catch(Exception $e){
        return $e;
    }
}

/**
 * Delete a product by it's name and image
 * 
 * Deletes a particular product with a name and image, and removes it's entry in
 * the database.
 * 
 * @param MySQLiConnection $conn A connection to the SQL database.
 * @param string $name - the product name to search for.
 * @param string $img - the product image path to search for.
 * @return Exception - null if no exceptions found
 */
function deleteProductByName($conn, $name, $img){
    /*Establish the SELECT to run*/
    $sql = "DELETE FROM product
    WHERE product_name = ?
    AND image_name = ?;";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $name, $img);
    try{
        $stmt->execute();
        return NULL;
    }catch(Exception $e){
        return $e;
    }
}

/**
 * Get the orders table
 * 
 * Get's the entire orders table, returning each row in the table
 * as a row in results.
 * 
 * @param MySQLiConnection $conn A connection to the SQL database.
 * @return SQLData The orders table represented as rows.
 */
function getOrders($conn){
    /*Establish the SELECT to run*/
    $sql = "SELECT * 
            FROM orders;";
    /*Run the command and return the results.*/
    return $conn->query($sql);
}

/**
 * Add an order to the database.
 * 
 * Creates a new order entry in the orders table, populated with
 * the appropriate data and given a unique ID.
 * 
 * @param MySQLiConnection $conn A connection to the SQL database.
 * @param int $cid The customer's id.
 * @param int $pid The product id.
 * @param int $qty The quantity of product purchased.
 * @param bool $hasDon If the order has a donation or not.
 * @param int $ts The PHP timestamp given by time();.
 * @return SQLData The customer entry.
 */
function addOrder($conn, $cid, $pid, $qty, $hasDon, $ts){
    /*Prepare the sql INSERT*/
    $insert_order = $conn->prepare('INSERT INTO orders (customer_id, product_id, quantity, price, tax, donation, time_stamp) 
                                        VALUES (?, ?, ?, ?, ?, ?, ?);');
    /*Get the product we're working with*/
    $product = getProductByID($conn, $pid)->fetch_assoc();
    /*Calculate the subtotal, tax, donation, and total values*/
    $sub = floatval($product['price']) * $qty;
    $tax = $sub * 0.18;
    $don = ($hasDon) ? 1 - (($sub + $tax) - floor($sub + $tax)) : 0;
    /*Bind all the parameters we've created to the prepared statement*/
    $insert_order->bind_param("iiidddi", $cid, $pid, $qty, $sub, $tax, $don, $ts);
    /*Attempt to insert the new order*/
    try{
        $insert_order->execute();
        return $insert_order->insert_id;
    }
    /*Catch any sql exceptions*/
    catch(Exception $e){
        return "<p>Could not add order for CID:".$cid." ".$e.".</p>";
    }
}

/**
 * Get an order by it's id
 * 
 * Gets a particular order with a given ID, returning all of
 * that order's information.
 * 
 * @param MySQLiConnection $conn A connection to the SQL database.
 * @param int $id The order ID to search for.
 * @return SQLData The order entry.
 */
function getOrderByID($conn, $id){
    /*Establish the SELECT to run*/
    $sql = "SELECT * 
    FROM orders
    WHERE id = ?;";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $id);
    $stmt->execute();
    /*Run the command and return the results*/
    return $stmt->get_result();
}

/**
 * Get all orders with a product by ID
 * 
 * Gets all orders that have a particular product ID in them.
 * 
 * @param MySQLiConnection $conn A connection to the SQL database.
 * @param int $pid The product ID to search for.
 * @return SQLData The order entry.
 */
function getOrdersWithProductID($conn, $pid){
    /*Establish the SELECT to run*/
    $sql = "SELECT * 
    FROM orders
    WHERE product_id = ?;";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $pid);
    $stmt->execute();
    /*Run the command and return the results*/
    return $stmt->get_result();
}

/**
 * Get an already existing order from the table
 * 
 * Before adding a new order to the table, calling this will check that the
 * table does not already have an order from the same customer, getting the
 * same product, with the same timestamp. This prevents form resubmission from
 * creating duplicate entries.
 * 
 * @param MySQLiConnection $conn A connection to the SQL database.
 * @param int $ts The order's timestamp, from time();.
 * @param int $cid The customer's ID.
 * @param int $pid The product ID.
 * @return SQLData The order entry if it already exists, null otherwise.
 */
function getDuplicateOrder($conn, $ts, $cid, $pid){
    /*Establish the SELECT to run*/
    $sql = "SELECT * 
            FROM orders
            WHERE time_stamp = ?
            AND customer_id = ?
            AND product_id = ?;";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iii", $ts, $cid, $pid);
    $stmt->execute();
    /*Run the command and return the results*/
    return $stmt->get_result();
}

/**
 * Get a user by their email and password for logins
 * 
 * Allows a user to log into the website.
 * 
 * @param MySQLiConnection $conn A connection to the SQL database.
 * @param string $email The users email to search for.
 * @param string $pass The user's password.
 * @return SQLData The customer entry.
 */
function loginUser($conn, $email, $pass){
    /*Establish the SELECT to run*/
    $sql = "SELECT * 
            FROM users
            WHERE email = ?
            AND user_pass = ?;";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $pass);
    $stmt->execute();
    /*Run the command and return the results*/
    return $stmt->get_result();
}
?>