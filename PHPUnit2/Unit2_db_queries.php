<head>
    <link type="text/css" rel="stylesheet" href="Unit2_db_queries.css">
</head>

<?php $title = 'Store Info'; ?>
<?php $current_page = ""; ?>
<?php 
    include 'Unit2_database.php';
    $conn = getConnection();
    $customers = getCustomers($conn);
    $cid2 = getCustomerByID($conn, 2)->fetch_assoc();
    $cid3 = getCustomerByID($conn, 3)->fetch_assoc();
    $ce1 = getCustomerByEmail($conn, 'dsuzumoto@mines.edu')->fetch_assoc();
    $ce2 = getCustomerByEmail($conn, 'edattore@mines.edu')->fetch_assoc();

    $products = getProducts($conn);

    $orders = getOrders($conn);
?>

<body>
<?php include 'Unit2_header.php'; ?>
    <main>
        <h2>Customers</h2>
        <?php if ($customers && $customers->num_rows > 0): ?>
        <table>
            <tr>
                <th>Customer #</th>
                <th>Last Name</th>
                <th>First Name</th>
                <th>Email</th>
            </tr>
            <?php foreach($customers as $row): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['last_name'] ?></td>
                <td><?= $row['first_name'] ?></td>
                <td><?= $row['email'] ?></td>            
            </tr>
            <?php endforeach ?>
        </table>
        <?php else: echo "<p>No customers yet.</p>"?>
        <?php endif ?>
        <p>Number of customers: <?php echo $customers->num_rows; ?></p>
        <p>Customer number 2 <?php echo ($cid2) ?"is ".$cid2['first_name']." ".$cid2['last_name'] : "does not exist."?> </p>
        <p>Customer number 3 <?php echo (!is_null($cid3)) ?"is ".$cid3['first_name']." ".$cid3['last_name'] : "does not exist."?> </p>
        <p>Customer with email dsuzumoto@mines.edu: <?php echo (!is_null($ce1)) ?"is ".$ce1['first_name']." ".$ce1['last_name'] : "does not exist."?> </p>
        <p>Customer with email edattore@mines.edu: <?php echo (!is_null($ce2)) ?"is ".$ce2['first_name']." ".$ce2['last_name'] : "does not exist."?> </p>
        <p>Adding customer...</p>
        <?php echo addNewCustomer($conn, 'Eric', 'Dattore', 'edattore@mines.edu');?>
        <p>Customer with email edattore@mines.edu: <?php $ce2 = getCustomerByEmail($conn, 'edattore@mines.edu')->fetch_assoc(); echo (!is_null($ce2)) ?"is ".$ce2['first_name']." ".$ce2['last_name'] : "does not exist."?> </p>
    </main>
    <aside>
        <h2>Animals</h2>
        <?php if ($products && $products->num_rows > 0): ?>
        <table>
            <tr>
                <th>Product #</th>
                <th>Product Name</th>
                <th>Price</th>
                <th>Qty In Stock</th>
            </tr>
            <?php foreach($products as $row): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['product_name'] ?></td>
                <td><?= $row['price'] ?></td>
                <td><?= $row['in_stock'] ?></td>            
            </tr>
            <?php endforeach ?>
        </table>
        <?php else: echo "<p>No products yet.</p>"?>
        <?php endif ?>
        <p>Attempting to sell 5 deer...</p>
        <?php sellProductByID($conn, 3, 5);?>
        <p>New quantity of deer is:<br><?php $qt1 = getProductByID($conn, 3)->fetch_assoc(); echo $qt1['in_stock'] ?></p>
        <?php sellProductByID($conn, 1, 2);?>
        <p>Attempting to sell 2 cats...</p>
        <p>New quantity of cats is:<br><?php $qt2 = getProductByID($conn, 1)->fetch_assoc(); echo $qt2['in_stock'] ?></p>
    </aside>
    <article>
        <h2>Orders</h2>
        <?php if ($orders && $orders->num_rows > 0): ?>
        <table>
            <tr>
                <th>Order #</th>
                <th>Customer Name</th>
                <th>Animal</th>
                <th>Date</th>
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
                <td><?= $row['time_stamp'] ?></td>
                <td><?= $row['quantity'] ?></td>
                <td><?= $row['price'] ?></td>
                <td><?= $row['tax'] ?></td>
                <td><?= $row['donation'] ?></td>    
                <td><?= floatval($row['price']) + floatval($row['tax']) + floatval($row['donation']) ?></td>                    
            </tr>
            <?php endforeach ?>
        </table>
        <?php else: echo "<p>No products yet.</p>"?>
        <?php endif ?>
        <p>Adding an order</p>
        <?php addOrder($conn, 1, 4, 4, True);?>
        <p>Order added</p>
        <?php $orders = getOrders($conn);?>
        <?php if ($orders && $orders->num_rows > 0): ?>
        <table>
            <tr>
                <th>Order #</th>
                <th>Customer Name</th>
                <th>Animal</th>
                <th>Date</th>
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
                <td><?= $row['time_stamp'] ?></td>
                <td><?= $row['quantity'] ?></td>
                <td><?= $row['price'] ?></td>
                <td><?= $row['tax'] ?></td>
                <td><?= $row['donation'] ?></td>    
                <td><?= floatval($row['price']) + floatval($row['tax']) + floatval($row['donation']) ?></td>                   
            </tr>
            <?php endforeach ?>
        </table>
        <?php else: echo "<p>No products yet.</p>"?>
        <?php endif ?>
    </article>
<?php require_once(__DIR__.'/Unit2_footer.php'); ?>
</body>