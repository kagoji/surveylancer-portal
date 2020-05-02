<script type='text/javascript' src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js'></script>
<script type='text/javascript' src='https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js'></script>
<script type='text/javascript'></script>
<script>
  $(function() {
            $(document).scroll(function() {
                var $nav = $("#mainNavbar");
                $nav.toggleClass("scrolled", $(this).scrollTop() > $nav.height());
            });
        });
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/tiny-slider/2.9.2/min/tiny-slider.js"></script>
<!-- NOTE: prior to v2.2.1 tiny-slider.js need to be in <body> -->
<script>
  var slider = tns({
          container: '.my-slider',
          "items": 3,
          "slideBy": "page",
          "mouseDrag": true,
          "loop": true,
          "arrowKeys": true,
          "swipeAngle": false,
          "speed": 400,
          responsive: {
              640: {
                  edgePadding: 20,
                  gutter: 20,
                  items: 2
              },
              700: {
                  gutter: 30
              },
              900: {
                  items: 4
              }
          }
      });
</script>