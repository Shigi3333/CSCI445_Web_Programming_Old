<?php
/*Allows a user on the order_entry page to recieve suggestions for existing
customers in the DB.*/ 

/*Get the database methods and connect.*/
include 'Unit5_database.php';
$conn = getConnection();

/*Get the partial name from the AJAX request*/
$partial_name = $_GET["name"];
/*Search the database*/
$customers = getCustomerSuggestionsByFirstName($conn, $partial_name);
/*If any possible customers are found, create a table to display them all in*/
if($customers->num_rows > 0) {
    echo "<table id='suggestionsTable'>";
    echo "<tr>";
    echo "<th>First</th>";
    echo "<th>Last</th>";
    echo "<th>Email</th>";
    echo "</tr>";
    /*Display each customer's information*/
    foreach ($customers as $row){
        echo "<tr>";
            echo "<td>".$row['first_name']."</td>";
            echo "<td>".$row['last_name']."</td>";
            echo "<td>".$row['email']."</td>";
        echo "</tr>";
    }
    echo "</table>";
/*If not, notivy the user that there are no suggestions*/
}else{
    echo "<p>No suggestions found.</p>";
}
?>