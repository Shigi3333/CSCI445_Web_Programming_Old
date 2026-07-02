/*Use the proper database.*/
use dsuzumoto;

/*Drop existing tables for fresh start*/
DROP TABLE IF EXISTS recipe_ingredients_xref;
DROP TABLE IF EXISTS instructions;
DROP TABLE IF EXISTS ingredients;
DROP TABLE IF EXISTS recipes;

/*Create the recipes table with the necessary fields and constraints.*/
CREATE TABLE recipes (
    id INT NOT NULL AUTO_INCREMENT,
    recipe_name VARCHAR(255) NOT NULL,
    source_name VARCHAR(255) NOT NULL,
    link VARCHAR(255),
    PRIMARY KEY (id),
    CONSTRAINT unique_entries_constraint UNIQUE(recipe_name, source_name));

/*Create the ingredients table with the necessary fields and constraints.*/
CREATE TABLE ingredients (
    id INT NOT NULL AUTO_INCREMENT,
    ingredient_name VARCHAR(255) NOT NULL,
    PRIMARY KEY(id),
    CONSTRAINT unique_entries_constraint UNIQUE(ingredient_name));

/*Create the instructions table with the necessary fields and constraints.*/
CREATE TABLE instructions (
    recipe_id INT NOT NULL,
    step_number INT NOT NULL,
    step TEXT NOT NULL,
    PRIMARY KEY(recipe_id, step_number),
    CONSTRAINT unique_entries_constraint UNIQUE(recipe_id, step_number),
    CONSTRAINT recipe_id_fkey_instructions FOREIGN KEY (recipe_id) REFERENCES recipes(id));

/*Create the crossref with the necessary fields and constraints.*/
CREATE TABLE recipe_ingredients_xref (
    recipe_id INT NOT NULL,
    ingredient_id INT NOT NULL,
    quantity VARCHAR(127) NOT NULL,
    PRIMARY KEY (recipe_id, ingredient_id),
    CONSTRAINT recipe_id_fkey_xref FOREIGN KEY (recipe_id) REFERENCES recipes(id),
    CONSTRAINT ingredient_id_fkey_xref FOREIGN KEY (ingredient_id) REFERENCES ingredients(id));


/*Insert a dummy recipes*/
INSERT INTO recipes (recipe_name, source_name, link) VALUES ("Basque Cheesecake", "Serious Eats", "https://www.seriouseats.com/basque-cheesecake");
INSERT INTO instructions (recipe_id, step_number, step) VALUES (1,1,
"Adjust oven rack to middle position and preheat oven to 450°F (230°C). Cut two 12- by 16-inch pieces of parchment paper. Arrange the 12- by 16-inch pieces of parchment in an overlapping pattern to line a greased 9- by 3-inch springform cake pan, leaving at least 2 inches of parchment overhanging the rim of the pan on all sides. Set aside.");
INSERT INTO instructions (recipe_id, step_number, step) VALUES (1,2,
"Combine cream cheese and 9 1/2 ounces (270g) sugar in the bowl of a stand mixer fitted with the paddle attachment. Mix on medium speed, scraping down sides of bowl as needed, until no lumps of cheese remain, sugar is dissolved, and mixture is smooth, 3 to 4 minutes.");
INSERT INTO instructions (recipe_id, step_number, step) VALUES (1,3,
"With the mixer still running, add eggs one at a time, beating for 10 seconds before adding the next. Add egg yolks, and beat until fully incorporated, about 15 seconds. Stop the mixer and scrape down sides of the bowl with a rubber spatula, making sure the mixture is smooth and homogenous.");
INSERT INTO instructions (recipe_id, step_number, step) VALUES (1,4,
"Add cream, flour, vanilla, salt, and lemon zest. Mix on medium speed until fully combined and smooth, about 30 seconds. Pour batter into prepared pan, and refrigerate for at least 30 minutes and up to 1 hour.");
INSERT INTO instructions (recipe_id, step_number, step) VALUES (1,5,
"When ready to bake, remove cake pan from refrigerator, set on a rimmed baking sheet, and sprinkle remaining 1 tablespoon (15g) sugar evenly over surface of batter. Bake cheesecake until surface is light brown and is beginning to set around the edges, 25 to 30 minutes. If needed, rotate baking sheet to ensure even browning.");
INSERT INTO instructions (recipe_id, step_number, step) VALUES (1,6,
"Increase oven temperature to 500°F (260°C) and continue baking until surface is burnished milk chocolate-brown, and outer edge of cheesecake feels slightly firm, though the innermost ring of cheesecake will wobble quite freely if you shake the pan, 20 to 25 minutes longer. The cheesecake will be done when the very center registers between 150 and 155°F (65.5 to 68°C) on an instant-read thermometer inserted to a depth of 2-inches.");
INSERT INTO instructions (recipe_id, step_number, step) VALUES (1,7,
"Let cheesecake cool in the pan at room temperature for at least 4 hours before unmolding. Unlatch springform pan and remove pan sides. Holding by parchment overhang, carefully transfer cake to a cutting board or serving plate. Gently peel back parchment from sides of cheesecake, and using a sharp knife, cut into wedges. Serve. Leftover cheesecake can be covered and refrigerated for up to 3 days. Allow cheesecake to come to room temperature before serving.");
INSERT INTO ingredients (ingredient_name) VALUES ("Cream Cheese");
INSERT INTO recipe_ingredients_xref (recipe_id, ingredient_id, quantity) VALUES (1,1, "32 Ounces");
INSERT INTO ingredients (ingredient_name) VALUES ("Sugar");
INSERT INTO recipe_ingredients_xref (recipe_id, ingredient_id, quantity) VALUES (1,2, "10.5 Ounces");
INSERT INTO ingredients (ingredient_name) VALUES ("Eggs");
INSERT INTO recipe_ingredients_xref (recipe_id, ingredient_id, quantity) VALUES (1,3, "5");
INSERT INTO ingredients (ingredient_name) VALUES ("Yolks");
INSERT INTO recipe_ingredients_xref (recipe_id, ingredient_id, quantity) VALUES (1,4, "2");
INSERT INTO ingredients (ingredient_name) VALUES ("Heavy Cream");
INSERT INTO recipe_ingredients_xref (recipe_id, ingredient_id, quantity) VALUES (1,5, "8 Ounces");
INSERT INTO ingredients (ingredient_name) VALUES ("All-Purpose Flour");
INSERT INTO recipe_ingredients_xref (recipe_id, ingredient_id, quantity) VALUES (1,6, "2 Tablespoons");
INSERT INTO ingredients (ingredient_name) VALUES ("Vanilla Extract");
INSERT INTO recipe_ingredients_xref (recipe_id, ingredient_id, quantity) VALUES (1,7, "2 Teaspoons");
INSERT INTO ingredients (ingredient_name) VALUES ("Salt");
INSERT INTO recipe_ingredients_xref (recipe_id, ingredient_id, quantity) VALUES (1,8, "1 Teaspoon");
INSERT INTO ingredients (ingredient_name) VALUES ("Lemon Zest");
INSERT INTO recipe_ingredients_xref (recipe_id, ingredient_id, quantity) VALUES (1,9, "1");

INSERT INTO recipes (recipe_name, source_name, link) VALUES ("Macaroni and Cheese", "Serious Eats", "https://www.seriouseats.com/ingredient-stovetop-mac-and-cheese-recipe");
INSERT INTO instructions (recipe_id, step_number, step) VALUES (2,1,
"Place macaroni in a medium saucepan or skillet and add just enough cold water to cover. Add a pinch of salt and bring to a boil over high heat, stirring frequently. Continue to cook, stirring, until water has been almost completely absorbed and macaroni is just shy of al dente, about 6 minutes.");
INSERT INTO instructions (recipe_id, step_number, step) VALUES (2,2,
"Immediately add evaporated milk and bring to a boil. Add cheese. Reduce heat to low and cook, stirring continuously, until cheese is melted and liquid has reduced to a creamy sauce, about 2 minutes longer. Season to taste with more salt and serve immediately.");
INSERT INTO ingredients (ingredient_name) VALUES ("Pasta");
INSERT INTO recipe_ingredients_xref (recipe_id, ingredient_id, quantity) VALUES (2,10, "6 Ounces");
INSERT INTO ingredients (ingredient_name) VALUES ("Cheese");
INSERT INTO recipe_ingredients_xref (recipe_id, ingredient_id, quantity) VALUES (2,11, "6 Ounces");
INSERT INTO ingredients (ingredient_name) VALUES ("Evaporated Milk");
INSERT INTO recipe_ingredients_xref (recipe_id, ingredient_id, quantity) VALUES (2,12, "6 Ounces");

INSERT INTO recipes (recipe_name, source_name, link) VALUES ("Asparagus, Mushroom, Leek, and Cheese Galette Recipe", "Serious Eats", "https://www.seriouseats.com/savory-asparagus-mushroom-leek-and-cheese-galette");
INSERT INTO instructions (recipe_id, step_number, step) VALUES (3,1,
"Prepare Old-Fashioned Flaky Pie Dough according to the recipe. After rolling, folding, and dividing dough in half, roll one portion into a 14-inch round. Transfer to a parchment-lined aluminum rimmed baking sheet, cover with plastic, and refrigerate to relax and chill dough, at least 2 hours or up to 24.");
INSERT INTO instructions (recipe_id, step_number, step) VALUES (3,2,
"In a large sauté pan or cast iron skillet, heat 4 tablespoons (60ml) olive oil over medium-high heat until shimmering. Add mushrooms and cook, stirring occasionally, until browned, about 6 minutes.");
INSERT INTO instructions (recipe_id, step_number, step) VALUES (3,3,
"Stir in asparagus stalks, thyme, and the remaining 1 tablespoon (15ml) olive oil. Lower heat to medium and cook, tossing and stirring, until asparagus is tender, about 8 minutes. Add 3 tablespoons (45ml) water to skillet, scraping up browned bits from bottom of pan. Season with salt and remove from heat.");
INSERT INTO instructions (recipe_id, step_number, step) VALUES (3,4,
"Meanwhile, in a large saucepan, melt butter over medium heat until foaming. Add leeks and cook, stirring, until very soft, about 8 minutes. Lower heat if necessary to prevent browning. Season with salt.");
INSERT INTO instructions (recipe_id, step_number, step) VALUES (3,5,
"Add the leeks to the asparagus mixture along with the cheese and stir to combine.");
INSERT INTO instructions (recipe_id, step_number, step) VALUES (3,6,
"Adjust oven rack to lower-middle position and preheat to 400°F. Spread asparagus-leek mixture on prepared dough round, leaving about a 2-inch border of dough all around. With a sharp knife, cut a series of slits in the border of dough, each running from filling to edge of dough, spacing them about 5 inches apart. Fold each segment of dough over filling, tugging gently so the edge of each segment tightly overlaps the one that came before. Chill galette for 10 minutes in the refrigerator.");
INSERT INTO instructions (recipe_id, step_number, step) VALUES (3,7,
"In a small bowl, drizzle reserved asparagus tips with olive oil, season with salt, and toss to coat lightly and evenly. Arrange asparagus tips on top of exposed filling in center of the galette.");
INSERT INTO instructions (recipe_id, step_number, step) VALUES (3,8,
"Brush egg over chilled dough in a thin, even layer (including under each flap). This will give the crust a glossy, golden sheen and help bind the pieces together.");
INSERT INTO instructions (recipe_id, step_number, step) VALUES (3,9,
"Bake until galette is golden brown around the edges and bubbling in the center, about 45 minutes longer. Let cool 5 minutes, then slice into wedges and serve warm.");
INSERT INTO ingredients (ingredient_name) VALUES ("Pie Dough");
INSERT INTO recipe_ingredients_xref (recipe_id, ingredient_id, quantity) VALUES (3,13, "1/2 Batch");
INSERT INTO ingredients (ingredient_name) VALUES ("Olive Oil");
INSERT INTO recipe_ingredients_xref (recipe_id, ingredient_id, quantity) VALUES (3,14, "1/4 Cup");
INSERT INTO ingredients (ingredient_name) VALUES ("Mushrooms");
INSERT INTO recipe_ingredients_xref (recipe_id, ingredient_id, quantity) VALUES (3,15, "1 Pound");
INSERT INTO ingredients (ingredient_name) VALUES ("Thyme");
INSERT INTO recipe_ingredients_xref (recipe_id, ingredient_id, quantity) VALUES (3,16, "1 Teaspoon");
INSERT INTO ingredients (ingredient_name) VALUES ("Butter");
INSERT INTO recipe_ingredients_xref (recipe_id, ingredient_id, quantity) VALUES (3,17, "4 Tablespoons");
INSERT INTO ingredients (ingredient_name) VALUES ("Asparagus");
INSERT INTO recipe_ingredients_xref (recipe_id, ingredient_id, quantity) VALUES (3,18, "1 Pound");
INSERT INTO ingredients (ingredient_name) VALUES ("Leeks");
INSERT INTO recipe_ingredients_xref (recipe_id, ingredient_id, quantity) VALUES (3,19, "1 and 1/2 Pound");
INSERT INTO recipe_ingredients_xref (recipe_id, ingredient_id, quantity) VALUES (3,8, "");
INSERT INTO recipe_ingredients_xref (recipe_id, ingredient_id, quantity) VALUES (3,3, "1");
INSERT INTO recipe_ingredients_xref (recipe_id, ingredient_id, quantity) VALUES (3,11, "2 Ounces");



/* Template
INSERT INTO recipes (recipe_name, source_name, link) VALUES ("", "", "");
INSERT INTO instructions (recipe_id, step_number, step) VALUES (,,
"");
INSERT INTO ingredients (ingredient_name) VALUES ("");
INSERT INTO recipe_ingredients_xref (recipe_id, ingredient_id, quantity) VALUES (,, "");*/

