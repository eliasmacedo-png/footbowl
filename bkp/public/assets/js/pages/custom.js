!(function ($) {
  'use strict'
  var mfutbowl = $(window);
  var position = mfutbowl.scrollTop();
  mfutbowl.scroll(function(){
    if(mfutbowl.scrollTop() > position){
      $('.navbar-custom').addClass('nav-up');
      $('.profile-up').addClass('nav-up');
    } else {
      $('.navbar-custom').removeClass('nav-up');
      $('.profile-up').removeClass('nav-up');
    }
    position = mfutbowl.scrollTop();
  });
})(window.jQuery)