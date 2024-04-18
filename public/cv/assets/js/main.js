(function($) {

$('.navbar-toggle').on('click', function(){
	$('#mobile-nav').slideToggle(300);
});
	

/**
Responsive on 767px
*/
var windowWidth = $(window).width();
// if (windowWidth <= 767) {

  $('.toggle-btn').on('click', function(){
    $(this).toggleClass('menu-expend');
    $('.toggle-bar ul').slideToggle(500);
  });


// }


/*
---------------
 sliderTab Js
---------------
*/

// let lists = document.querySelectorAll('.sliderTab');
// lists.forEach(item => {
//     item.addEventListener('click', function(event){
//        if(event.target.classList.contains('nav-item')){
//          let lastActive = item.querySelector('li.active');
//          let newActive = event.target;
//          let bgActive = item.querySelector('.bg-active');

//          lastActive.classList.remove('active');
//          newActive.classList.add('active');
//          bgActive.style.left = newActive.offsetLeft + 'px';

//          lastActiveContent = item.querySelector('.tab.active');
//          newActiveContent = document.getElementById(newActive.dataset.target);
//          lastActiveContent.classList.remove('active');
//          newActiveContent.classList.add('active');
//        }
//     })
// })

/*
--------------------
  datetimepicker1
--------------------
*/
$('.input-group.date').datepicker({format: "dd.mm.yyyy"});


    var methods = {
        init: function(opts) {
            opts = opts || {};
            opts.tags = opts.tags || [];

            var me = $(this);
            var clean = new RegExp(',', 'g');
            me.wrap('<div class="tag-cloud" />');
            var cloud = me.parents('.tag-cloud');

            cloud.click(function() {
                me.focus();
            });

            var addTag = function(value) {
                value = value.replace(clean, '');
                if (value !== '') {
                    var tag = $('<div class="tag"><span>' + value + '</span></div>');
                    var del = $('<a href="#" class="close">Delete</a>');

                    del.click(function() {
                        del.parent().remove();
                    });
                    
                    tag.append(del);
                    tag.insertBefore(me);
                }
            }

            me.blur(function() {
                addTag(this.value);
                this.value = '';
            });
            me.keyup(function(e) {
                 var key = e.keyCode;
                var isEnter = key == 13;
                var isComma = key == 188;
                var isBack = key == 8;
                
                if (isEnter || isComma) {
                    addTag(this.value);
                    this.value = '';
                }
                if (isBack && this.data('delete-prev')) { 
                    $(this).prev().remove(); 
                    $(this).data('delete-prev',false);
                } else if(isBack && this.value === '') {
                    $(this).data('delete-prev', true); 
                    
                }
            });
            $.each(opts.tags, function(i, e) {
                addTag(e);
            });
        },
        get: function() {
            return $('.tag span',this.parent()).map(function() {
                return $(this).text();
            });
        },
        clear: function() {
            $('div', this).remove();
        }
    };
    $.fn.tagcloud = function(method) {
        if (methods[method]) {
            return methods[method].apply(this, Array.prototype.slice.call(arguments, 1));
        } else if (typeof method === 'object' || !method) {
            return methods.init.apply(this, arguments);
        } else {
            $.error('Method ' + method + ' does not exist on tagcloud plugin');
        }
    };

$('.tags').tagcloud({
    tags: ['Quint', 'USS Indianapolis', 'Orca']

});
var tags = $('.tags').tagcloud('get');



// Multiple Tags Js
/**
   * @link https://github.com/hicodersofficial/custom-html-css-js-widgets/tree/main/tag-input-field
   * INSTAGRAM: @hi.coders
   */

  const tagInput = document.querySelector(".tag-input");
  const tagArea = document.querySelector(".tag-area");
  const ul = document.querySelector(".tag-area ul");
  const label = document.querySelector(".label");

  let tags = [];

  function addEvent(element) {
      tagArea.addEventListener("click", () => {
          element.focus();
      });

      element.addEventListener("focus", () => {
          tagArea.classList.add("active");
          label.classList.add("label-active");
      });

      element.addEventListener("blur", (e) => {
          tagArea.classList.remove("active");
          if (element.value === "" && tags.length === 0) {
              label.classList.remove("label-active");
          }
          if (!element.value.match(/^\s+$/gi) && element.value !== "") {
              tags.push(e.target.value.trim());
              element.value = "";
              renderTags();
          }
      });

      element.addEventListener("keydown", (e) => {
          console.log(e);
          const value = e.target.value;
          if (
              (e.keyCode === 32 ||
                  e.keyCode === 13 ||
                  value[value.length - 1] === " ") &&
              !value.match(/^\s+$/gi) &&
              value !== ""
          ) {
              tags.push(e.target.value.trim());
              element.value = "";
              renderTags();
          }
          if (e.keyCode === 8 && value === "") {
              tags.pop();
              renderTags();
          }
      });
  }
  addEvent(tagInput);

  function renderTags() {
      ul.innerHTML = "";
      tags.forEach((tag, index) => {
          createTag(tag, index);
      });
      const input = document.createElement("input");
      input.type = "text";
      input.className = "tag-input";
      addEvent(input);
      ul.appendChild(input);
      input.focus();
      setTimeout(() => (input.value = ""), 0);
  }

  function createTag(tag, index) {
      const li = document.createElement("li");
      li.className = "tag";
      const text = document.createTextNode(tag);
      const span = document.createElement("span");
      span.className = "cross";
      span.dataset.index = index;
      span.addEventListener("click", (e) => {
          tags = tags.filter((_, index) => index != e.target.dataset.index);
          renderTags();
      });
      li.appendChild(text);
      li.appendChild(span);
      ul.appendChild(li);
  }




/**
Slick slider
*/
if( $('.responsive-slider').length ){
    $('.responsive-slider').slick({
      dots: true,
      infinite: false,
      speed: 300,
      slidesToShow: 4,
      slidesToScroll: 4,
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
        // You can unslick at a given breakpoint now by adding:
        // settings: "unslick"
        // instead of a settings object
      ]
    });
}

    new WOW().init();

})(jQuery);