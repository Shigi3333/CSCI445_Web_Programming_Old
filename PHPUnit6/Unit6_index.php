<!--Link the associated CSS file and the jQuery library-->
<head>
    <link type="text/css" rel="stylesheet" href="Unit6_index.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>
<!--Set some values for the header to use, and load it.-->
<?php $title = 'The Pet Store'; ?>
<?php $current_page = "Home"; ?>
<?php include 'Unit6_Header.php'; ?>
<?php
    //Set the server timezone.
    date_default_timezone_set("America/Denver");
    //Establish a connection to the Database.
    include 'Unit6_database.php';
    $conn = getConnection();
?>
<body>
    <!--Set up the form-->
    <aside>
        <div id="welcomeBox">
            <p id="welcome"> Welcome! If you have an account with the company, please sign in. Otherwise, continue as guest.</p>
            <p id="error">
                <?php 
                if(isset($_GET['err'])){
                    if ($_GET['err'] == "InvalidUser"){
                        echo "Please enter a valid username/password.";
                    }else if ($_GET['err'] == "NoUser"){
                        echo "Please enter a username/password to log in.";
                    }else if ($_GET['err'] == "MustSignIn"){
                        echo "You must sign in before you can access this page.";
                    }else{
                        echo "You do not have access to this page. Please contact an administrator.";
                    }
                }
                ?>
            </p>
        </div>
        <form id="form" action="/PHPUnit6/Unit6_login.php" target="_self" method="post">
            <!--Set up a fieldset for personal information-->
            <fieldset class="form_block">
                <legend><span class="fieldset_legend">Login Info:</span></legend>
                <label for="username" class="req">Username:</label><br>
                <input type="text" id="username" name="username" value=""><br><br>
                <label for="password" class="req">Password:</label><br>
                <input type="text" id="password" name="password" value=""><br><br>
                <label for="rememberMe">Remember me</label>
                <input type="checkbox" id="rememberMe" name="rememberMe"><br>
                <input type="submit" id="submitButton" value="login">
                <a href=""><p>Forgot your password?</p></a>
            </fieldset>

            <div class="form_block">
                <a id="guestlink" href="/PHPUnit6/Unit6_store.php"><p>Click here to continue as guest.</p></a>
            </div>
    </aside>
    <?php include 'Unit6_footer.php'; ?>
</body>
