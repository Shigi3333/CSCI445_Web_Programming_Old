<meta name="author" content="Derek Suzumoto">
<?php
/*Author: Derek Suzumoto*/
/*CSCI 445 Final Project*/
/*Define all useful database interaction functions in this file*/ 

/**
 * Get a connection to the database.
 * 
 * Generates a new MySQLi connection with the login credentials from
 * database_credentials.php, killing the connection if there
 * is an error.
*/
function getConnection(){
    /*Include the credentials for the database login*/
    include 'database_credentials.php';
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
 * Get the recipes table
 * 
 * Get's the entire recipes table, returning each row in the table
 * as a row in results.
 * 
 * @param MySQLiConnection $conn A connection to the SQL database.
 * @return SQLData The recipes table represented as rows.
 */
function getRecipes($conn){
    /*Establish the SELECT to run*/
    $sql = "SELECT * 
            FROM recipes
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
 * Get a recipe for by id
 * 
 * @param MySQLiConnection $conn A connection to the SQL database.
 * @param int The id of the recipe
 * @return SQLData The recipe
 */
function getRecipeById($conn, $id){
    /*Establish the SELECT to run*/
    $sql = "SELECT *
            FROM recipes
            WHERE id = ?;";
    /*Prepare statement and bind vars*/
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    /*Execute and return results*/
    $stmt->execute();
    return $stmt->get_result();
}

/**
 * Get suggestions for a recipe
 * 
 * Given a partial name string, this method searches all recipe entries for
 * names that begin with that partial string.
 * 
 * @param MySQLiConnection $conn A connection to the SQL database.
 * @param string The partial name to find suggestions for.
 * @return SQLData All possible recipes in the database..
 */
function suggestRecipes($conn, $name){
    /*Establish the SELECT to run*/
    $sql = "SELECT *
            FROM recipes
            WHERE UPPER(recipe_name) LIKE UPPER(CONCAT('%', ?, '%')) 
            OR UPPER(source_name) LIKE UPPER(CONCAT('%', ?, '%'))";
    /*Prepare statement and bind vars*/
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $name, $name);
    /*Execute and return results*/
    $stmt->execute();
    return $stmt->get_result();
}

/**
 * Get a recipe by name and source name
 * 
 * @param MySQLiConnection $conn A connection to the SQL database.
 * @param str The name of the recipe
 * @param str The name of the source
 * @return SQLData The recipe
 */
function getRecipeByNameSource($conn, $rn, $sn){
    /*Establish the SELECT to run*/
    $sql = "SELECT *
            FROM recipes
            WHERE UPPER(recipe_name) = UPPER(?)
            AND UPPER(source_name) = UPPER(?);";
    /*Prepare statement and bind vars*/
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $rn, $sn);
    /*Execute and return results*/
    $stmt->execute();
    return $stmt->get_result();
}

/**
 * Add a recipe to the database.
 * 
 * Creates a new recipe entry in the recipes table, populated with
 * the appropriate data and given a unique ID.
 * 
 * @param MySQLiConnection $conn A connection to the SQL database.
 * @param string Name of the recipe
 * @param string Name of the source
 * @param string Link to the recipe
 * @param array The recipe ingredients
 * @param array The recipe quantities
 * @param array The recipe instructions
 */
function addRecipe($conn, $rn, $sn, $link, $ing, $qty, $stp){
    /*Prepare the sql INSERT to add to recipes*/
    $insert_recipe = $conn->prepare('INSERT INTO recipes (recipe_name, source_name, link) 
                                    VALUES (?, ?, ?);');
    /*Get the product we're working with*/
    /*Bind all the parameters we've created to the prepared statement*/
    $insert_recipe->bind_param("sss", $rn, $sn, $link);
    /*Attempt to insert the new order*/
    try{
        $insert_recipe->execute();
    }
    /*Catch any sql exceptions*/
    catch(Exception $e){
        
    }

    $recipe_id = getRecipeByNameSource($conn, $rn, $sn);
    $recipe_id = $recipe_id->fetch_assoc();
    $recipe_id = $recipe_id['id'];

    //Insert the ingredients into the database
    $insert_ingredient = $conn->prepare('INSERT INTO ingredients (ingredient_name)
                                        VALUES (?);');
    foreach($ing as $i){
        $insert_ingredient->bind_param("s", $i);
        try{
            $insert_ingredient->execute();
            
        }catch(Exception $e){

        }
    }

    $insert_step = $conn->prepare('INSERT INTO instructions (recipe_id, step_number, step)
                                    VALUES (?, ?, ?);');
    foreach($stp as $s){
        $step_number = array_search($s, $stp) + 1;
        $insert_step->bind_param("iis", $recipe_id, $step_number, $s);
        try{
            $insert_step->execute();
        }catch(Exception $e){

        }
    }

    $iids = array();
    $select_ingredient = $conn->prepare('SELECT id
                                        FROM ingredients
                                        WHERE ingredient_name = ?;');
    foreach($ing as $i){
        $select_ingredient->bind_param("s", $i);
        $select_ingredient->execute();
        $ingredient_id = $select_ingredient->get_result();
        $ingredient_id = $ingredient_id->fetch_assoc();
        $ingredient_id = $ingredient_id['id'];
        array_push($iids, $ingredient_id);
    }

    $insert_qty = $conn->prepare('INSERT INTO recipe_ingredients_xref (recipe_id, ingredient_id, quantity)
                                VALUES (?, ?, ?);');
    $it = new MultipleIterator();
    $it->attachIterator(new ArrayIterator($iids));
    $it->attachIterator(new ArrayIterator($qty));
    foreach($it as $component){
        $ingredient_id = $component[0];
        $quantity = $component[1];
        $insert_qty->bind_param("iis", $recipe_id, $ingredient_id, $quantity);
        try{
            $insert_qty->execute();
        }catch(Exception $e){
        }
    }
}

/**
 * Get ingredients and quantities for a recipe
 * 
 * @param MySQLiConnection $conn A connection to the SQL database.
 * @param int The id of the recipe
 * @return SQLData The recipe components
 */
function getQuantitiesByRecipeId($conn, $rid){
    /*Establish the SELECT to run*/
    $sql = "SELECT *
            FROM recipe_ingredients_xref
            WHERE recipe_id = ?;";
    /*Prepare statement and bind vars*/
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $rid);
    /*Execute and return results*/
    $stmt->execute();
    return $stmt->get_result();
}

/**
 * Get ingredients and quantities for a recipe
 * 
 * @param MySQLiConnection $conn A connection to the SQL database.
 * @param int The id of the recipe
 * @return SQLData The recipe components
 */
function getIngredientById($conn, $id){
    /*Establish the SELECT to run*/
    $sql = "SELECT *
            FROM ingredients
            WHERE id = ?;";
    /*Prepare statement and bind vars*/
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    /*Execute and return results*/
    $stmt->execute();
    return $stmt->get_result();
}

/**
 * Get instructions for a recipe
 * 
 * @param MySQLiConnection $conn A connection to the SQL database.
 * @param int The id of the recipe
 * @return SQLData The recipe components
 */
function getInstructionsByRecipeId($conn, $rid){
    /*Establish the SELECT to run*/
    $sql = "SELECT *
            FROM instructions
            WHERE recipe_id = ?;";
    /*Prepare statement and bind vars*/
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $rid);
    /*Execute and return results*/
    $stmt->execute();
    return $stmt->get_result();
}
?>

