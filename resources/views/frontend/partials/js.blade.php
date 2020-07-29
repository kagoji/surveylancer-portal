<script type='text/javascript' src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js'></script>
<script type='text/javascript' src='https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js'></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

<script>
    $(function() {
        $(document).scroll(function() {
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
    $(document).ready(function() {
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
                        settings: {

                        }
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
                        settings: {

                        }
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
                slidesToShow: 6,
                slidesToScroll: 1,
                autoplay: false,
                autoplaySpeed: 3000,
                speed: 1500,
                arrows: true,
                fade: false,
                dots: false,
                asNavFor: '.SurveyCategoryItemContentSlider',
                focusOnSelect: true,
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
                            arrows: false,
                            slidesToShow: 3,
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
                autoplaySpeed: 2500,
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
        SurveyCategoryItemContentSlider();
    });
</script>