<!--Link the associated CSS file-->
<head>
    <link type="text/css" rel="stylesheet" href="Unit6_admin.css">
</head>

<!--Set some values for the header to use, and get the tables from the database-->
<?php $title = 'Store Info'; ?>
<?php $current_page = "Admin"; ?>
<?php 
    include 'Unit6_database.php';
    $conn = getConnection();
    $customers = getCustomers($conn);
    $products = getProducts($conn);
    $orders = getOrders($conn);
    if (session_status() <> PHP_SESSION_ACTIVE) session_start();
    if(!isset($_SESSION['user_role'])){
        header("Location: /PHPUnit6/Unit6_index.php?err=MustSignIn");
    }
?>
<!--Include the header-->
<body>
<?php include 'Unit6_header.php'; ?>
    <!--Display customer information as a table-->
    <main>
        <h2>Customers</h2>
        <?php if ($customers && $customers->num_rows > 0): ?>
        <table>
            <tr>
                <th>Last Name</th>
                <th>First Name</th>
                <th>Email</th>
            </tr>
            <?php foreach($customers as $row): ?>
            <tr>
                <td><?= $row['last_name'] ?></td>
                <td><?= $row['first_name'] ?></td>
                <td><?= $row['email'] ?></td>            
            </tr>
            <?php endforeach ?>
        </table>
        <!--Or a message if no customers are in the table-->
        <?php else: echo "<p>No customers yet.</p>"?>
        <?php endif ?>
        <!--Display the number of customers registered-->
        <p>Number of customers: <?php echo $customers->num_rows; ?></p>
    </main>

    <!--Display product information as a table-->
    <aside>
        <h2>Animals</h2>
        <?php if ($products && $products->num_rows > 0): ?>
        <table>
            <tr>
                <th>Product Name</th>
                <th>Price</th>
                <th>Qty In Stock</th>
            </tr>
            <?php foreach($products as $row): ?>
            <tr>
                <td><?= $row['product_name'] ?></td>
                <td><?= $row['price'] ?></td>
                <td><?= $row['in_stock'] ?></td>            
            </tr>
            <?php endforeach ?>
        </table>
        <!--Or a message if no products are in the table-->
        <?php else: echo "<p>No products yet.</p>"?>
        <?php endif ?>
        <!--Display the number of products registered-->
        <p>Number of Animals: <?php echo $products->num_rows; ?></p>
    </aside>

    <!--Display order information as a table-->
    <article>
        <h2>Orders</h2>
        <?php if ($orders && $orders->num_rows > 0): ?>
        <table>
            <tr>
                <th>Order #</th>
                <th>Customer Name</th>
                <th>Animal</th>
                <th>Timestamp</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Tax</th>
                <th>Donation</th>
                <th>Total</th>
            </tr>
            <?php foreach($orders as $row): 
                $customer = getCustomerByID($conn, $row['customer_id'])->fetch_assoc();
                $product = getProductByID($conn, $row['product_id'])->fetch_assoc();?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $customer['first_name']." ".$customer['last_name']?></td>
                <td><?= $product['product_name']?></td>
                <td><?= date("m/d/y h:i A", $row['time_stamp']) ?></td>
                <td><?= $row['quantity'] ?></td>
                <td><?= $row['price'] ?></td>
                <td><?= $row['tax'] ?></td>
                <td><?= $row['donation'] ?></td>    
                <td><?= floatval($row['price']) + floatval($row['tax']) + floatval($row['donation']) ?></td>                    
            </tr>
            <?php endforeach ?>
        </table>
        <!--Or a message if no orders are in the table-->
        <?php else: echo "<p>No orders yet.</p>"?>
        <?php endif ?>
        <!--Display the number of orders registered-->
        <p>Number of Orders: <?php echo $orders->num_rows; ?></p>
    </article>
<!--Add the footer-->
<?php include 'Unit6_footer.php'; ?>
</body>