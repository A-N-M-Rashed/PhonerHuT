<?php
require("../database/dbController.php");
require("../database/product.php");
    $db = new dbController(); 
    $products = new Products($db);
    

if(isset($_POST['itemid'])){
    $result= $products->getProduct($_POST['itemid']);
    echo json_encode($result);
}



?>