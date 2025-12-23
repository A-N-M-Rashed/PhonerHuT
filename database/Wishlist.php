<?php
class Wishlist
{
    public $db = null;

    public function __construct(dbController $db)
    {
        if (!isset($db->con)) return null;
        $this->db = $db;
    }

    /**
     * Insert data into a specified table
     */
    public function insertIntoWishlist($params = null, $table = "wishlist")
    {
        if ($this->db->con != null) {
            if ($params != null) {
                // Get table columns
                $columns = implode(',', array_keys($params));
                // Get table values
                $values = implode(',', array_values($params));

                // Create SQL query
                $query_string = sprintf("INSERT INTO %s(%s) VALUES(%s)", $table, $columns, $values);

                // Execute query
                $result = $this->db->con->query($query_string);
                return $result;
            }
        }
        return false;
    }

    /**
     * Add product to wishlist table
     */
    public function addToWishlist($userid, $itemid)
    {
        if (isset($userid) && isset($itemid)) {
            $params = array(
                'user_id' => $userid,
                'item_id' => $itemid
            );

            // Insert data into wishlist
            $result = $this->insertIntoWishlist($params);
            if ($result) {
                // Refresh the page
                header("Location:" . $_SERVER['PHP_SELF']);
                exit();
            }
        }
    }

    /**
     * DELETE PRODUCT FROM WISHLIST
     */
    public function deleteWishlist($item_id = null, $table = 'wishlist')
    {
        if ($item_id != null) {
            // We use a specific query that targets ONLY the 'wishlist' table
            // This prevents accidental deletion from the 'cart' table
            $result = $this->db->con->query("DELETE FROM {$table} WHERE item_id={$item_id}");

            if ($result) {
                // Redirect to refresh UI so the item disappears immediately
                header("Location:" . $_SERVER['PHP_SELF']);
                exit();
            }
            return $result;
        }
    }

    public function moveToCart($item_id = null, $saveTable = "cart", $fromTable = "wishlist")
    {
        if ($item_id != null) {
            $query = "INSERT INTO {$saveTable} SELECT * FROM {$fromTable} WHERE item_id={$item_id};";
            $query .= "DELETE FROM {$fromTable} WHERE item_id={$item_id};";

            // execute multiple query
            $result = $this->db->con->multi_query($query);

            if ($result) {
                header("Location:" . $_SERVER['PHP_SELF']);
            }
            return $result;
        }
    }

    // Helper: Get item_id list from wishlist
    public function getWishlistID($wishlistArray = null, $key = "item_id")
    {
        if ($wishlistArray != null) {
            $wishlist_id = array_map(function ($value) use ($key) {
                return $value[$key];
            }, $wishlistArray);
            return $wishlist_id;
        }
        return [];
    }
}
