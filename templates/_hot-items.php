<?php


shuffle($phone_data);

//request method post
if($_SERVER['REQUEST_METHOD']=="POST"){
        if(isset($_POST['hot_items_submit'])){
    //call method addToCart
    $Cart->addToCart($_POST['user_id'], $_POST['item_id']);
        }

}
?>


<!-- Hot Items - Bootstrap Multi-Item Carousel -->
<section id="hot-items" class="py-5">
    <div class="container">
        <h4 class="font-rubik fs-3 mb-5">Hot Items: Top Selling Phones</h4>
        <hr>

        <!-- Use responsive grid classes: 2 cols on small screens, 3 on md, 5 on lg -->
        <div class="responsive py-2 bg-light">
            <?php foreach ($phone_data as $item) { ?>

                <!-- Product Card 1/Samsung Galaxy 10 -->
                <div class="col">
                    <div class="product-card bg-light rounded-3 shadow-sm p-3 h-100">
                        <div class="product font-rale text-center d-flex flex-column h-100">
                            <a href="<?php printf('%s?item_id=%s', 'products.php', $item['item_id']) ?>"><img src="<?php echo $item['item_image'] ?? "./assets/top_sales/galaxy_s10.jpg"; ?>"
                                    alt="Samsung Galaxy 10" class="img-fluid mx-auto"></a>
                            <h6 class="mt-2 text-dark"><?php echo $item['item_name'] ?? "Unknown"; ?></h6>
                            <div class="rating color-yellow">
                                <span><i class="fas fa-star"></i></span>
                                <span><i class="fas fa-star"></i></span>
                                <span><i class="fas fa-star"></i></span>
                                <span><i class="fas fa-star"></i></span>
                                <span><i class="far fa-star"></i></span>
                            </div>
                            <div class="price py-2 mt-auto">
                                <span class="text-danger fw-bold fs-5"><?php echo $item['item_price'] ?? "0"; ?></span>
                            </div>
                            <form method="post">
                                <input type="hidden" name="item_id" value="<?php echo $item['item_id']?? '1';?>">
                                <input type="hidden" name="user_id" value="<?php echo 1;?>">
                                <?php
                                    if(in_array($item['item_id'], $Cart->getCartID($products->getData(table:'cart'))??[])){
                                        echo '<button type="submit" disabled class="btn btn-success text-white font-size-12 rounded-pill mt-2">In the Cart</button>';
                                    }else{
                                       echo '<button type="submit" name="hot_items_submit" class="btn color-primary-bg text-white font-size-12 rounded-pill mt-2">Add to Cart</button>';
                                    }
                                ?>
                                
                            </form>
                        </div>
                    </div>

                </div>

            <?php } //closing function 
            ?>
        </div>

    </div>
</section>