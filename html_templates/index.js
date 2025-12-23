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

    // ---------------------------
    // ISOTOPE FILTER (unchanged)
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

    $qty_up.click(function () {
        let id = $(this).data("id");
        let $input = $(`.qty_input[data-id='${id}']`);
        let oldVal = parseInt($input.val());
        if (oldVal < 10) $input.val(oldVal + 1);
    });

    $qty_down.click(function () {
        let id = $(this).data("id");
        let $input = $(`.qty_input[data-id='${id}']`);
        let oldVal = parseInt($input.val());
        if (oldVal > 1) $input.val(oldVal - 1);
    });

});
