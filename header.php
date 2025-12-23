    <?php
    ob_start();
    require('functions.php');

    ?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>PhonerHuT</title>

        <!-- bootstrap cdn -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">


        <!-- font-awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
            integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
            crossorigin="anonymous" referrerpolicy="no-referrer" />


        <!-- REQUIRED for Isotope: jQuery -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
            xintegrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <!-- REQUIRED for Isotope: Plugin Script -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.isotope/3.0.6/isotope.pkgd.min.js"
            xintegrity="sha512-xMNx3rYhHn0x/I022u8Jk/mN955K2eE2F9+0tN0vW8a0O4H6TzNfB6W8i2dF3aA7cQ==" crossorigin="anonymous"
            referrerpolicy="no-referrer"></script>

        <!--  Load Slick CSS (Essential for basic styling and structure) -->
        <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css" />

        <!--  Load Slick Theme CSS (Often contains the default arrow characters) -->
        <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css" />

        <!-- Load Font Awesome Icons (REQUIRED to display the stars and for custom Slick arrows) -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
        <!-- Custom CSS -->
        <link rel="stylesheet" href="styles.css">



    </head>

    <body>

        <!-- Header Section -->
        <header id="header">
            <div class="strip d-flex justify-content-between px-4 bg-light">
                <p class="font-rale font-size-12 text-black-50 m0">Shop-X, Level- 1, Simanto Plaza, Dhaka </p>
                <div class="font-rale font-size-14">
                    <a href="#" class="px-3 border-right border-left text-dark">Login</a>
                    <a href="cart.php" class="px-3 border-right border-right text-dark">Wishlist(<span><?php echo count($products->getData(table: 'wishlist')); ?></span>)</a>
                </div>
            </div>

            <!-- Navbar Section -->
            <nav class="navbar navbar-expand-lg navbar-dark color-primary-bg px-4">
                <a class="navbar-brand" href="index.php">PhonerHuT</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav m-auto font-rubik">
                        <li class="nav-item active">
                            <a class="nav-link" href="index.php#special-prices">Special Prices <span class="sr-only">(current)</span></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php#hot-items">Hot Items</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="products.php">Products</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php#just_arrived">Just Arrived</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php#blogs">Blogs</a>
                        </li>
                        </li>
                    </ul>

                    <form action="#" class="font-size-14 font-rale">
                        <a href="cart.php" class="py-2 rounded-pill color-primary-bg">
                            <span class="font-size-16 px-2 text-white"><i class="fas fa-shopping-cart"></i></span>
                            <span class="px-3 py-2 rounded-pill text-dark bg-light"><?php echo count($products->getData(table: 'cart')); ?></span>
                        </a>
                    </form>
                </div>
            </nav>
        </header>

        <!-- Main Section -->
        <main id="main-site">