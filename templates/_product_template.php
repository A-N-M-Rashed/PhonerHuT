<?php
$item_id = $_GET['item_id'] ?? 1;
foreach ($products->getData() as $item):
    if ($item['item_id'] == $item_id):

?>


        <!-- Products -->
        <section id="products" class="py-5">
            <div class="container">
                <div class="row align-items-start">
                    <div class="col-md-6">
                        <img src="<?php echo $item['item_image'] ?? "assets/top_sales/iphone15_pro.jpg"; ?>" alt="iPhone 15 Pro"
                            class="img-fluid w-50 mx-auto">
                        <div class="row pt-4 font-size-16 font-baloo">
                            <div class="col">
                                <button type="submit" class="btn btn-danger form-control">Proceed to Buy</button>
                            </div>
                            <div class="col">
                                <?php
                                if (in_array($item['item_id'], $Cart->getCartID($products->getData(table: 'cart')) ?? [])) {
                                    echo '<button type="submit" disabled class="btn btn-success form-control text-white font-size-16">In the Cart</button>';
                                } else {
                                    echo '<button type="submit" name="hot_items_submit" class="btn color-primary-bg form-control text-white font-size-16">Add to Cart</button>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 py-5">
                        <h4 class="font-baloo font-size-20"><?php echo $item['item_name'] ?? "Unknown"; ?></h4>
                        <small>by <?php echo $item['item_brand'] ?? "Brand"; ?></small>
                        <div class="d-flex">
                            <div class="rating color-yellow">
                                <span><i class="fas fa-star"></i></span>
                                <span><i class="fas fa-star"></i></span>
                                <span><i class="fas fa-star"></i></span>
                                <span><i class="fas fa-star"></i></span>
                                <span><i class="far fa-star"></i></span>
                            </div>
                            <a href="#" class="mx-2">18544 ratings| 1000+ remaks</a>
                        </div>
                        <hr class="mr-0">

                        <!-- price -->
                        <table class="my-3">
                            <tr class="font-rale font-size-14">
                                <td>MRP</td>
                                <td><strike>$1199.00</strike></td>
                            </tr>
                            <tr class="font-rale font-size-14">
                                <td>Deal Price</td>
                                <td class="font-size-20 text-danger">$<span><?php echo $item['item_price'] ?? 0; ?></span><small
                                        class="text-dark font-size-12">&nbsp;&nbsp;inclusive of all taxes</small></td>
                            </tr>
                            <tr class="font-rale font-size-14">
                                <td>You've saved</td>
                                <td class="font-size-20 text-danger">$<span>99</span></td>
                            </tr>
                        </table>

                        <!-- Policy -->
                        <div id="policy">
                            <div class="d-flex">
                                <div class="return text-center mr-5 px-2">
                                    <div class="font-size-20 my-2 color-secondary">
                                        <div class="d-flex justify-content-center align-items-center 
                                        w-10 h-10 border rounded-circle my-2 color-secondary h-100 w-100 p-3">
                                            <span class="fa fa-retweet rounded-pill"></span>
                                        </div>
                                    </div>
                                    <a href="#" class="font-rale font-size-12">7 Days <br>Replacement</a>
                                </div>
                                <div class="return text-center mr-5 px-2">
                                    <div class="font-size-20 my-2 color-secondary">
                                        <div class="d-flex justify-content-center align-items-center 
                                        w-10 h-10 border rounded-circle my-2 color-secondary h-100 w-100 p-3">
                                            <span class="fa fa-truck rounded-pill"></span>
                                        </div>
                                    </div>
                                    <a href="#" class="font-rale font-size-12">Door to Door <br> Delivery</a>
                                </div>
                                <div class="return text-center mr-5 px-2">
                                    <div class="font-size-20 my-2 color-secondary">
                                        <div class="d-flex justify-content-center align-items-center 
                                        w-10 h-10 border rounded-circle my-2 color-secondary h-100 w-100 p-3">
                                            <span class="fa fa-check-double rounded-pill"></span>
                                        </div>
                                    </div>
                                    <a href="#" class="font-rale font-size-12">1 year <br> waranty</a>
                                </div>
                            </div>
                        </div>
                        <hr>

                        <!-- order details -->
                        <div id="order-details" class="font-rale d-flex flex-column text-dark">
                            <small>Delivery by: Apr 20 - Apr 27</small>
                            <small>Sold by <a href="#">Gadget Hunter</a>(4 out of 5| 18544 ratings)</small>
                            <small><i class="fa fa-map-marker-alt color-primary"></i>&nbsp;&nbsp; Deliver to Customer-
                                424001</small>
                        </div>


                        <div class="row align-items-start">
                            <!-- color -->
                            <div class="col-6">
                                <div class="color my-3">
                                    <div class="d-flex justify-content-between">
                                        <h6 class="font-baloo">Color:</h6>
                                        <div class="p-2 color-yellow-bg rounded-circle">
                                            <button class="btn font-size-14"></button>
                                        </div>
                                        <div class="p-2 color-primary-bg rounded-circle">
                                            <button class="btn font-size-14"></button>
                                        </div>
                                        <div class="p-2 color-secondary-bg rounded-circle">
                                            <button class="btn font-size-14"></button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Quantity -->
                            <div class="col-6">
                                <div class="qty d-flex my-3">
                                    <h6 class="font-baloo">Quantity: </h6>
                                    <div class="px-4 d-flex font-rale">
                                        <button class="qty-up border bg-light" data-id="iphone_15"><i class="fa fa-angle-up"></i></button>
                                        <input type="text" data-id="iphone_15" class="qty_input border px-2 w-50 bg-light" disabled
                                            value="1" placeholder="1">
                                        <button class="qty-down border bg-light" data-id="iphone_15"><i class="fa fa-angle-down"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- size -->
                        <div class="size my-3">
                            <h6 class="font-baloo">Size: </h6>
                            <div class="d-flex justify-content-between w-75">
                                <div class="font-rubik border p-2">
                                    <button class="btn p-0 font-size-14">4GB RAM</button>
                                </div>
                                <div class="font-rubik border p-2">
                                    <button class="btn p-0 font-size-14">8GB RAM</button>
                                </div>
                                <div class="font-rubik border p-2">
                                    <button class="btn p-0 font-size-14">16GB RAM</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Product Description -->
                    <div class="col-12 py-4 mt-5">
                        <h6 class="font-rubik">Product Description</h6>
                        <hr>
                        <p class="font-rale font-size-14">
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Error nulla, vel a ad quibusdam nesciunt quisquam laboriosam voluptas libero mollitia saepe nam perferendis consequuntur ipsam ducimus sunt? Saepe perferendis a tempora molestiae facere omnis aspernatur qui alias voluptates nesciunt doloremque quasi, veritatis dolores accusamus minima? Nostrum commodi et dolore adipisci?
                        </p>
                        <p class="font-rale font-size-14">
                            Experience unparalleled battery life, improved cooling, and the incredible capabilities of
                            the new Action button. Whether you're a content creator, a gamer, or a professional, this
                            device delivers power and precision in every task.
                        </p>
                    </div>
                </div>
            </div>
        </section>

<?php

    endif;
endforeach;

?>