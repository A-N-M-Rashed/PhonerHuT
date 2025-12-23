<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // DELETE FROM WISHLIST
    if (isset($_POST['delete-wishlist-submit'])) {
        $Wishlist->deleteWishlist($_POST['item_id']);
    }

    // MOVE TO CART
    if (isset($_POST['move-to-cart-submit'])) {
        $Wishlist->moveToCart($_POST['item_id'], 'cart', 'wishlist');
    }
}
?>

<section id="wishlist" class="py-3 mb-5">
    <div class="container-fluid w-75">
        <h5 class="font-baloo font-size-20">Wishlist</h5>

        <div class="row">
            <div class="col-md-9">

                <?php
                // Get wishlist table data
                $wishlist_items = $products->getData('wishlist');

                if (!empty($wishlist_items)) :
                    foreach ($wishlist_items as $wishlist) :

                        // Fetch product info using item_id
                        $product = $products->getProduct($wishlist['item_id']);

                        foreach ($product as $item) :
                ?>

                            <!-- Wishlist Item -->
                            <div class="row border-top py-3 mt-3">
                                <!-- Product Image -->
                                <div class="col-md-3">
                                    <img
                                        src="<?= $item['item_image'] ?? './assets/top_sales/iphone15_pro.jpg'; ?>"
                                        class="img-fluid"
                                        alt="product">
                                </div>

                                <!-- Product Details -->
                                <div class="col-md-7">
                                    <h5 class="font-baloo font-size-20">
                                        <?= $item['item_name'] ?? 'Unknown Product'; ?>
                                    </h5>
                                    <small>by <?= $item['item_brand'] ?? 'Brand'; ?></small>

                                    <div class="d-flex">
                                        <div class="rating color-yellow">
                                            <span><i class="fas fa-star"></i></span>
                                            <span><i class="fas fa-star"></i></span>
                                            <span><i class="fas fa-star"></i></span>
                                            <span><i class="fas fa-star"></i></span>
                                            <span><i class="far fa-star"></i></span>
                                        </div>
                                        <a href="#" class="px-2 font-rale font-size-14">
                                            18,544 ratings
                                        </a>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="d-flex pt-2">

                                        <!-- DELETE FROM WISHLIST -->
                                        <form method="post" class="mr-3">
                                            <input type="hidden" name="item_id" value="<?= $item['item_id']; ?>">
                                            <button
                                                type="submit"
                                                name="delete-wishlist-submit"
                                                class="btn font-baloo text-danger px-3 border-right">
                                                Delete
                                            </button>
                                        </form>

                                        <form method="post">
                                            <input type="hidden" value="<?php echo $item['item_id'] ?? 0; ?>" name="item_id">
                                            <button type="submit" name="move-to-cart-submit" class="btn font-baloo text-danger"> Add to Cart</button>
                                        </form>

                                    </div>
                                </div>

                                <!-- Price -->
                                <div class="col-md-2 text-right">
                                    <div class="font-size-20 text-danger font-baloo">
                                        $<?= $item['item_price']; ?>
                                    </div>
                                </div>
                            </div>

                    <?php
                        endforeach;
                    endforeach;
                else :
                    ?>
                    <p class="font-rale font-size-16 text-black-50 py-5 text-start">
                        Oops! you didn't make any wish.
                    </p>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>