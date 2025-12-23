<?php
class Products
{
    public $db = null;
    public function __construct(dbController $db)
    {
        if (!isset($db->con)) return null;
        $this->db = $db;
    }

    //fetch product data 

    public function getData($table = 'products')
    {
        $result = $this->db->con->query(query: "Select * From {$table}");

        $resultArray = array();

        //fetch one-by-one
        while ($item = mysqli_fetch_array($result, MYSQLI_ASSOC)) {

            $resultArray[] = $item;
        }
        return $resultArray;
    }

    //get product using item id
    public function getProduct($item_id = null, $table = 'products')
    {
        if (isset($item_id)) {
            $result = $this->db->con->query("select * from {$table} where item_id= {$item_id}");

            $resultArray = array();

            //fetch one-by-one
            while ($item = mysqli_fetch_array($result, MYSQLI_ASSOC)) {

                $resultArray[] = $item;
            }
            return $resultArray;
        }
    }
}
