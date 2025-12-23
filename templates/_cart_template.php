<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // DELETE FROM CART
    if (isset($_POST['delete-cart-submit'])) {
        $Cart->deleteCart($_POST['item_id']);
    }

    // Save for later
    if (isset($_POST['save-for-later-submit'])) {
        $Cart->moveToWishlist($_POST['item_id'], 'wishlist', 'cart');
    }
}
?>

<!-- add to cart section -->
<section id="cart" class="py-3 mb-5">
    <div class="container-fluid w-75">
        <h5 class="font-baloo font-size-20">Shopping Cart</h5>
        <div class="row">
            <div class="col-md-9">
                <?php
                    $cart_items = $products->getData('cart');

                    if (!empty($cart_items)) :
                    foreach ($cart_items as $item) :

                // foreach ($products->getData('cart') as $item):
                    $cart = $products->getProduct($item['item_id']);
                    $subTotal[] = array_map(function ($item) {

                ?>
                        <!-- cart item -->
                        <div class="row border-top py-3 mt-3">
                            <div class="col-md-3">
                                <img src="<?php echo $item['item_image'] ?? "./assets/top_sales/iphone15_pro.jpg"; ?>" alt="iPhone 15">
                            </div>

                            <!-- product details -->
                            <div class="col-md-7">
                                <h5 class="font-baloo font-size-20"><?php echo $item['item_name'] ?? "Unknown"; ?></h5>
                                <small>by <?php echo $item['item_brand'] ?? "Brand"; ?></small>
                                <div class="d-flex">
                                    <div class="rating color-yellow">
                                        <span><i class="fas fa-star"></i></span>
                                        <span><i class="fas fa-star"></i></span>
                                        <span><i class="fas fa-star"></i></span>
                                        <span><i class="fas fa-star"></i></span>
                                        <span><i class="far fa-star"></i></span>
                                    </div>
                                    <a href="#" class="px-2 font-rale font-size-14">18544 ratings</a>
                                </div>

                                <div class="qty d-flex pt-2">
                                    <div class="d-flex font-rale w-25">
                                        <button class="qty-up border bg-light" data-id="<?php echo $item['item_id'] ?? '0'; ?>"><i
                                                class="fa fa-angle-up"></i></button>
                                        <input type="text" data-id="<?php echo $item['item_id'] ?? 0; ?>"
                                            class="qty_input border px-2 w-100 bg-light" disabled value="1"
                                            placeholder="1">
                                        <button class="qty-down border bg-light" data-id="<?php echo $item['item_id'] ?? '0'; ?>"><i
                                                class="fa fa-angle-down"></i></button>
                                    </div>
                                    <form method="post">
                                        <input type="hidden" value="<?php echo $item['item_id'] ?? 0; ?>" name="item_id">
                                        <button type="submit" name="delete-cart-submit" class="btn font-baloo text-danger px-3 border-right">Delete</button>

                                    </form>

                                    <form method="post">
                                        <input type="hidden" value="<?php echo $item['item_id'] ?? 0; ?>" name="item_id">
                                        <button type="submit" name="save-for-later-submit" class="btn font-baloo text-danger">Save for Later</button>
                                    </form>

                                </div>
                            </div>

                            <!-- product price -->
                            <div class="col-md-2 text-right">
                                <div class="font-size-20 text-danger font-baloo">
                                    <!-- $<span class="product_price" data-id="<?php echo $item['item_price'] ?? '0'; ?>"><?php echo $item['item_price'] ?? '0'; ?></span> -->
                                    $<span class="product_price" data-id="<?= $item['item_id']; ?>">
                                        <?= $item['item_price']; ?>
                                    </span>

                                </div>
                            </div>
                        </div>

                <?php
                        return $item['item_price'];
                    }, $cart); //closing array map function
                endforeach;
                else :
                    ?>
                    <p class="font-rale font-size-16 text-black-50 py-5 text-start">
                        Oops! you didn't select any product.
                    </p>
                <?php endif;?>
            </div>

            <!-- subtotal section -->
            <div class="col-md-3">
                <div class="sub-total border text-center mt-3">
                    <h6 class="font-size-12 font-rale text-success py-3"><i class="fa fa-check"></i>Your Order
                        is elgible for free delivery.</h6>
                    <div class="border-top py-4">
                        <h5 class="font-baloo font-size-20">Subtotal(<?php echo isset($subTotal) ? count($subTotal) : '0'; ?> items)&nbsp;<span class="text-danger"
                                id="deal-price"><?php echo isset($subTotal) ? $Cart->getSum($subTotal) : 0; ?></span></h5>
                        <button type="submit" class="btn btn-warning mt-3">Proceed to Buy</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>