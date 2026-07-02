/*Use the proper database.*/
use dsuzumoto;

/*Drop existing tables for fresh start*/
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS customer;
DROP TABLE IF EXISTS product;

/*Create the customer table with the necessary fields and constraints.*/
CREATE TABLE customer (
    id INT NOT NULL AUTO_INCREMENT,
    first_name VARCHAR(255) NOT NULL,
    last_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT unique_entries_constraint UNIQUE(first_name, last_name, email));

/*Create the product table with the necessary fields and constraints.*/
CREATE TABLE product (
    id INT NOT NULL Auto_INCREMENT,
    product_name VARCHAR(255) NOT NULL,
    image_name VARCHAR(255) NOT NULL,
    price DECIMAL(6,2),
    in_stock INT,
    inactive TINYINT NOT NULL,
    PRIMARY KEY(id),
    CONSTRAINT unique_entries_constraint UNIQUE(product_name),
    CONSTRAINT non_negative_stock_constraint CHECK(in_stock>-1));

/*Create the order table with the necessary fields and constraints.*/
CREATE TABLE orders (
    id INT NOT NULL AUTO_INCREMENT,
    customer_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(6,2) NOT NULL,
    tax DECIMAL(6,2) NOT NULL,
    donation DECIMAL(4,2) NOT NULL,
    time_stamp BIGINT NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT orders_customer_fkey FOREIGN KEY (customer_id) REFERENCES customer (id),
    CONSTRAINT orders_product_fkey FOREIGN KEY (product_id) REFERENCES product (id));

/*Create user Mickey Mouse*/
INSERT INTO customer (first_name, last_name, email) VALUES ('Mickey', 'Mouse', 'mmouse@mines.edu');
/*Create user Derek Suzumoto*/
INSERT INTO customer (first_name, last_name, email) VALUES ('Derek', 'Suzumoto', 'dsuzumoto@mines.edu');
/*Insert all of our products into the database*/
INSERT INTO product (product_name, image_name, price, in_stock, inactive) VALUES ('Cat', 'img/cat.jpg', 29.99, 0, 1);
INSERT INTO product (product_name, image_name, price, in_stock, inactive) VALUES ('Dog', 'img/dog.jpg', 39.99, 3, 0);
INSERT INTO product (product_name, image_name, price, in_stock, inactive) VALUES ('Deer', 'img/deer.jpg', 49.99, 8, 0);
INSERT INTO product (product_name, image_name, price, in_stock, inactive) VALUES ('Goat', 'img/goat.jpg', 59.99, 4, 0);
INSERT INTO product (product_name, image_name, price, in_stock, inactive) VALUES ('Bird', 'img/bird.jpg', 69.99, 1, 0);