$(document).ready(function () {

  const $carousel = $('#hotItemsCarousel .carousel-inner');
  let isDown = false;
  let startX;
  let scrollLeft;

  $carousel.on('mousedown', function (e) {
    isDown = true;
    $carousel.addClass('dragging');
    startX = e.pageX - $carousel.offset().left;
    scrollLeft = $carousel.scrollLeft();
  });

  $(document).on('mouseup', function () {
    isDown = false;
    $carousel.removeClass('dragging');
  });

  $carousel.on('mouseleave', function () {
    isDown = false;
    $carousel.removeClass('dragging');
  });

  $carousel.on('mousemove', function (e) {
    if (!isDown) return;
    e.preventDefault();

    const x = e.pageX - $carousel.offset().left;
    const walk = (x - startX) * 2;
    $carousel.scrollLeft(scrollLeft - walk);
  });

  // slick slider
  $('.responsive').slick({
    dots: true,
    infinite: false,
    speed: 300,
    slidesToShow: 5,
    slidesToScroll: 5,
    responsive: [
      {
        breakpoint: 1024,
        settings: {
          slidesToShow: 3,
          slidesToScroll: 3,
          infinite: true,
          dots: true
        }
      },
      {
        breakpoint: 600,
        settings: {
          slidesToShow: 2,
          slidesToScroll: 2
        }
      },
      {
        breakpoint: 480,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1
        }
      }
    ]
  });
  // ---------------------------
  // ISOTOPE FILTER
  // ---------------------------
  var $grid = $(".grid").isotope({
    itemSelector: '.grid-item',
    layoutMode: 'fitRows'
  });

  $(".button-group").on("click", "button", function () {
    var filterValue = $(this).attr('data-filter');
    $grid.isotope({ filter: filterValue });
  });

  // ---------------------------
  // PRODUCT QUANTITY
  // ---------------------------
  let $qty_up = $(".qty-up");
  let $qty_down = $(".qty-down");
  let $deal_price = $("#deal-price");

// ---- QTY UP ----
$qty_up.click(function () {

    let id = $(this).data("id");
    let $input = $(`.qty_input[data-id='${id}']`);
    let $price = $(`.product_price[data-id='${id}']`);

    let oldVal = parseInt($input.val());

    $.ajax({
        url: "templates/ajax.php",
        type: "POST",
        data: { itemid: id },
        success: function (response) {

            let obj = JSON.parse(response);
            let item_price = parseInt(obj[0].item_price);

            // update qty
            if (oldVal < 10) {
                oldVal++;
                $input.val(oldVal);
            }

            // update product total price
            let newPrice = item_price * oldVal;
            $price.text(newPrice.toFixed(2));

            // update subtotal
            let subtotal = 0;
            $(".product_price").each(function () {
                subtotal += parseFloat($(this).text());
            });

            $deal_price.text(subtotal.toFixed(2));
        }
    });

}); //closing qty-up


  //qty down

  $qty_down.click(function () {
    let id = $(this).data("id");
    let $input = $(`.qty_input[data-id='${id}']`);
    let $price = $(`.product_price[data-id='${id}']`);


    let oldVal = parseInt($input.val());
    if (oldVal > 1) {

      $.ajax({
        url: "templates/ajax.php",
        type: "POST",
        data: { itemid: id },
        success: function (response) {

          let obj = JSON.parse(response);
          let item_price = parseInt(obj[0].item_price);

          // decrease qty
          oldVal--;
          $input.val(oldVal);

          // update product price
          let newPrice = item_price * oldVal;
          $price.text(newPrice.toFixed(2));

          // update subtotal
          let subtotal = 0;
          $(".product_price").each(function () {
            subtotal += parseFloat($(this).text());
          });

          $("#deal-price").text(subtotal.toFixed(2));
        }
      });

    }
  }); //closing qty-down

});
