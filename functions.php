<?php
//mySQL connection
require("./database/dbController.php");

//products connection
require("./database/product.php");

//Cart Class
require("./database/Cart.php");

//Cart Class
require("./database/Wishlist.php");



//dbController Object
$db = new dbController;

//product object
$products = new Products($db);
$phone_data = $products->getData();

//cart object
$Cart = new Cart($db);

// wishlist object
$Wishlist = new Wishlist($db);
