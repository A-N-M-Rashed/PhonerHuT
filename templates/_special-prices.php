<?php
$brand =array_map(function ($prod) {return $prod['item_brand'];},$phone_data);
$unique=array_unique($brand);
sort($unique);
shuffle($phone_data);

//request method post
if($_SERVER['REQUEST_METHOD']=="POST"){
        if(isset($_POST['special_price_submit'])){
    //call method addToCart
    $Cart->addToCart($_POST['user_id'], $_POST['item_id']);
        }

}

$in_cart= $Cart->getCartID($products->getData(table:'cart'));
?>

<!-- Special Price Filter -->
<section id="special-prices">
    <div class="container">
        <h4 class="font-rubik font-size-20">Special Prices</h4>
        <hr>
        <div id="filters" class="button-group text-left font-baloo font-size-16">
            <button class="btn is-checked" data-filter="*">All Brand</button>
            <?php
            array_map(function ($brand){
                printf('<button class="btn is-checked" data-filter=".%s">%s</button>', $brand, $brand);
            }, $unique);
            ?>
        </div>

        <div class="grid">
            <?php array_map(function ($item) use($in_cart) { ?>
                <!-- Apple iphone 15 pro -->
                <div class="grid-item border <?php echo $item['item_brand'] ?? "Brand"; ?>">
                    <div class="item py-2" style="width: 200px;">
                        <div class="col">
                            <div class="product-card bg-light rounded-3 shadow-sm p-3 h-100">
                                <div class="product font-rale text-center d-flex flex-column h-100">
                                    <a href="<?php printf('%s?item_id=%s', 'products.php', $item['item_id'])?>"><img src="<?php echo $item['item_image'] ?? "./assets/top_sales/iphone15_pro.jpg"; ?>" alt="iPhone 15"
                                            class="img-fluid mx-auto"></a>
                                    <h6 class="mt-2 text-dark"><?php echo $item['item_name'] ?? "Unknown" ?></h6>
                                    <div class="rating color-yellow">
                                        <span><i class="fas fa-star"></i></span>
                                        <span><i class="fas fa-star"></i></span>
                                        <span><i class="fas fa-star"></i></span>
                                        <span><i class="fas fa-star"></i></span>
                                        <span><i class="fas fa-star"></i></span>
                                    </div>
                                    <div class="price py-2 mt-auto">
                                        <span class="text-danger fw-bold fs-5"><?php echo $item['item_price'] ?? 0; ?></span>
                                    </div>
                            <form method="post">
                                <input type="hidden" name="item_id" value="<?php echo $item['item_id']?? 1;?>">
                                <input type="hidden" name="user_id" value="<?php echo 1;?>">
                                <?php
                                    if(in_array($item['item_id'], $in_cart??[])){
                                        echo '<button type="submit" disabled class="btn btn-success text-white font-size-12 rounded-pill mt-2">In the Cart</button>';
                                    }else{
                                       echo '<button type="submit" name="special_price_submit" class="btn color-primary-bg text-white font-size-12 rounded-pill mt-2">Add to Cart</button>';
                                    }
                                ?>
                            </form> 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php }, $phone_data) ?>



        </div>
    </div>
</section>  