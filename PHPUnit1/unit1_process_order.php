<?php 
$title = 'Thank you for your purchase!';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // collect value of input field
  $first_name = $_POST['first_name'];
  $last_name = $_POST['last_name'];
  $email = $_POST['email'];
  $pet = $_POST['pet'];
  $current_page = $pet."s";
  $quantity = $_POST['quantity'];
  $donate = $_POST['donation'];
  switch($pet){
    case "Cat":
        $subtotal = 29.99 * $quantity;
        break;
    case "Dog":
        $subtotal = 39.99 * $quantity;
        break;
    case "Deer":
        $subtotal = 49.99 * $quantity;
        break;
    case "Goat":
        $subtotal = 59.99 * $quantity;
        break;
    case "Bird":
        $subtotal = 69.99 * $quantity;
        break;
    default:
        $subtotal = 0;
        break;
  }
  $subtotal = round($subtotal, 2);
  switch($donate){
    case "Yes":
        $donate = true;
        break;
    default:
        $donate = false;
        break;
  }
  $taxtotal = round($subtotal*1.22, 2);
  if(!$donate){
    $total = $taxtotal;
  }else{
    $total = round($taxtotal);
  }
}
require_once(__DIR__.'/unit1_header.php'); 
?>

<head>
    <link type="text/css" rel="stylesheet" href="unit1_process_order.css">
</head>


<body>
    <main>
        <div id="infoBox">
            <img src=<?php echo "img/".$pet.".jpg"; ?> id="previewWindow" alt="Product preview window."></img><br>
            <p id="productDescription">Thank you!</p>
        </div>
    </main>
    <aside>
        <h1>Thank you for your order!</h1>
        <p>Thank you for your order, <?php echo $first_name; ?><br><br>
        Your order details:<br><br>
        Name: <?php echo $first_name." ".$last_name; ?><br><br>
        Email: <?php echo $email; ?><br><br>
        Order: <?php echo $pet." x ".$quantity; ?><br><br>
        Subtotal: $<?php echo $subtotal; ?><br><br>
        Taxes (22%): $<?php echo $taxtotal; ?><br><br>
        You are <?php if(!$donate){echo "not ";} ?> rounding your purchase to the nearest dollar.<br><br>
        Total: $<?php echo $total; ?>
        </p>
    </aside>
    <div id="pet"></div>
    
    <?php require_once(__DIR__.'/unit1_footer.php'); ?>
</body>
