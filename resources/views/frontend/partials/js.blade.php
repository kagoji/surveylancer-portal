<!-- <script type='text/javascript' src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js'></script> -->
<script type="text/javascript" src="{{asset('frontend/scroll/jquery.min.js')}}"></script>
<script type="text/javascript" src="{{asset('frontend/scroll/scroll_top_1.js')}}"></script>
<script type='text/javascript' src='https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js'></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
{{--<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>--}}
<script>
    $(function () {
        $(document).scroll(function () {
            var $nav = $("#mainNavbar");
            $nav.toggleClass("scrolled", $(this).scrollTop() > $nav.height());
        });
    });
</script>

<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/tiny-slider/2.9.2/min/tiny-slider.js"></script> -->
<!-- NOTE: prior to v2.2.1 tiny-slider.js need to be in <body> -->
<!-- <script>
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
</script> -->

<script>
    $(document).ready(function () {
        function agreeAll() {
            $("#agreeAll:checkbox").change(function () {
                var ischecked = $(this).is(':checked');
                if (ischecked) {
                    $('#item11,#item12,#item13').prop('checked', true); // Checks it
                }
                if (!ischecked) {
                    $('#item11,#item12,#item13').prop('checked', false); // Checks it
                }
            });
            $("#item11:checkbox,#item12:checkbox,#item13:checkbox").change(function () {
                var ischecked = $(this).is(':checked');
                if (!ischecked) {
                    $('#agreeAll').prop('checked', false); // Checks it
                }
                var isItemChecked1 = $('#item11:checkbox').is(':checked');
                var isItemChecked2 = $('#item12:checkbox').is(':checked');
                var isItemChecked3 = $('#item13:checkbox').is(':checked');
                if (isItemChecked1 === true && isItemChecked2 === true && isItemChecked3 === true) {
                    $('#agreeAll').prop('checked', true); // Checks it
                } else {
                    $('#agreeAll').prop('checked', false); // Checks it
                }
            });
        }

        agreeAll();

        $(window).on('scroll', function () {
            var $scTop = $(window).scrollTop();
            if ($scTop < 120) {
                $('.gotop').hide(120);
            } else {
                $('.gotop').show(120);
            }

        });

        function scrollTopFixed(htOp) {
            var windowTop = $(window).scrollTop();
            if (windowTop > 0) {
                htOp.addClass('fixedMenu');
            } else {
                htOp.removeClass('fixedMenu');
            }
        }

        var htOp = $('.mainHeader');
        scrollTopFixed(htOp);
        $(window).scroll(function () {
            scrollTopFixed(htOp);
        })

        function SurveyResultSlider() {
            $('.SurveyResultSlider').slick({
                dots: false,
                infinite: true,
                arrows: true,
                centerMode: true,
                centerPadding: '205px',
                slidesToShow: 3,
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 2000,
                responsive: [{
                    breakpoint: 768,
                    settings: {
                        arrows: true,
                        centerMode: true,
                        centerPadding: '150px',
                        slidesToShow: 2
                    }
                },
                    {
                        breakpoint: 480,
                        settings: {
                            arrows: false,
                            centerMode: false,
                            centerPadding: '0px',
                            slidesToShow: 1
                        }
                    }
                ]
            });
        }

        SurveyResultSlider();

        function clientSliderContent() {
            $('.clientImgSlider').slick({
                asNavFor: '.clientTextSlider',
                slidesToShow: 3,
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 2000,
                centerMode: true,
                centerPadding: '0px',
                dots: false,
                focusOnSelect: true,
                arrows: false,
                responsive: [{
                    breakpoint: 991,
                    settings: {}
                },
                    {
                        breakpoint: 768,
                        settings: {
                            arrows: false,
                        }
                    },
                    {
                        breakpoint: 640,
                        settings: {
                            arrows: false,
                            slidesToShow: 1,
                        }
                    }
                ]
            });
            $('.clientTextSlider').slick({
                asNavFor: '.user_img_slider',
                arrows: true,
                slidesToShow: 1,
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 2000,
                asNavFor: '.clientImgSlider',
                dots: false,
                swipeToSlide: true,
                responsive: [{
                    breakpoint: 991,
                    settings: {}
                },
                    {
                        breakpoint: 768,
                        settings: {
                            arrows: false,
                        }
                    }
                ]
            });
        }

        clientSliderContent();

        //js for SurveyCategoryItemSlider
        function SurveyCategoryItemSlider() {
            $('.SurveyCategoryItemSlider').slick({
                slidesToShow: 5,
                slidesToScroll: 1,
                autoplay: false,
                autoplaySpeed: 1500,
                speed: 50,
                arrows: true,
                fade: false,
                dots: false,
                focusOnSelect: false,
                infinite: false,
                responsive: [{
                    breakpoint: 991,
                    settings: {
                        slidesToShow: 4,
                    }
                },
                    {
                        breakpoint: 640,
                        settings: {
                            arrows: true,
                            slidesToShow: 2,
                        }
                    }
                ]
            });
        }

        SurveyCategoryItemSlider();

        //js for SurveyCategoryItemContentSlider
        function SurveyCategoryItemContentSlider() {
            $('.SurveyCategoryItemContentSlider').slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                autoplay: false,
                autoplaySpeed: 1500,
                speed: 500,
                arrows: false,
                dots: false,
                fade: true,
                asNavFor: '.SurveyCategoryItemSlider',
                infinite: false,
                adaptiveHeight: true,
                responsive: [{
                    breakpoint: 991,
                    settings: {
                        dots: false,
                    }
                },
                    {
                        breakpoint: 640,
                        settings: {
                            arrows: false,
                            dots: false,
                        }
                    }
                ]
            });
        }

        //SurveyCategoryItemContentSlider();

        function bootstrapTabControl() {
            var i, items = $('.SurveyCategoryItemTab .nav-link'),
                pane = $('.tab-pane');

            let llll = items.length;
            console.log(llll);

            $('.nexttab, .prevtab').hide();
            if (llll > 4) {
                $('.nexttab, .prevtab').show();
            }

            // next
            $('.nexttab').on('click', function () {
                for (i = 0; i < items.length; i++) {
                    if ($(items[i]).hasClass('active') == true) {
                        break;
                    }
                }
                if (i < items.length - 1) {
                    // for tab
                    $(items[i]).removeClass('active');
                    $(items[i + 1]).addClass('active');
                    // for pane
                    $(pane[i]).removeClass('active show');
                    $(pane[i + 1]).addClass('active show');
                }

            });
            // Prev
            $('.prevtab').on('click', function () {
                for (i = 0; i < items.length; i++) {
                    if ($(items[i]).hasClass('active') == true) {
                        break;
                    }
                }
                if (i != 0) {
                    // for tab
                    $(items[i]).removeClass('active');
                    $(items[i - 1]).addClass('active');
                    // for pane
                    $(pane[i]).removeClass('active show');
                    $(pane[i - 1]).addClass('active show');
                }
            });
        }

        bootstrapTabControl();

    });
</script>


<script>
    setTimeout(function () {
        $('#mydivs').hide('fast');
    }, 6000);
</script>

<!-- start:Rezuan vai -->

    <!-- The core Firebase JS SDK is always required and must be listed first -->
    <script src="https://www.gstatic.com/firebasejs/8.6.3/firebase-app.js"></script>

    <!-- TODO: Add SDKs for Firebase products that you want to use
         https://firebase.google.com/docs/web/setup#available-libraries -->
    <script src="https://www.gstatic.com/firebasejs/8.6.3/firebase-analytics.js"></script>

    <script>
      // Your web app's Firebase configuration
      // For Firebase JS SDK v7.20.0 and later, measurementId is optional
      var firebaseConfig = {
        apiKey: "AIzaSyBiUAdJiDq5E-1jPaF22Y62SjWA2q8iyZY",
        authDomain: "surveylancer-a56ec.firebaseapp.com",
        projectId: "surveylancer-a56ec",
        storageBucket: "surveylancer-a56ec.appspot.com",
        messagingSenderId: "747027316857",
        appId: "1:747027316857:web:d2268d4e761c3d523914a8",
        measurementId: "G-7W0TKTYGQP"
      };
      // Initialize Firebase
      firebase.initializeApp(firebaseConfig);
      firebase.analytics();
    </script>
<!-- end: rezuan vai -->