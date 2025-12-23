<!-- header file  -->
<?php
ob_start();
include("header.php");
?>


<?php
//banner area
include("./templates/_banner-area.php");
include("./templates/_hot-items.php");
include("./templates/_special-prices.php");
include("./templates/_ads.php");
include("./templates/_just-arrived.php");
include("./templates/_blogs.php");
?>



<!-- footer -->
<?php
include("footer.php");
?>