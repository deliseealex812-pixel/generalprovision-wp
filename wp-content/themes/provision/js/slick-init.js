jQuery(document).ready(function(){

  var ifMobile = function() {
    if(/Android|webOS|iPhone|iPad|BlackBerry|Windows Phone|Opera Mini|IEMobile|Mobile/i.test(navigator.userAgent)){
      membershipLevelSlider();
    } 
  }
  
  var mobileType = function() {
    if(/iPad/i.test(navigator.userAgent)){
      return 2;
    } else {
      return 1;
    }
  };

  var membershipLevelSlider = function() {
    jQuery('.membership-levels-wrap').slick({
      centerMode: true,
      slidesToShow: mobileType(),
      slidesToScroll: 1,
      draggable: true,
      swipeToSlide: true,
      infinite: true,
      dots: true,
      arrows: false,
    });
  }
  
  var membershipHeroSlider = function() {
    jQuery('.membership-hero-wrap').slick({
      slidesToShow: 1,
      slidesToScroll: 1,
      draggable: true,
      swipeToSlide: true,
      infinite: true,
      dots: false,
      arrows: true
    });
  }

  ifMobile();
  membershipHeroSlider();
});
