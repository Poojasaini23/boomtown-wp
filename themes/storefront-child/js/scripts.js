jQuery(document).ready(function () {
  
    jQuery('.search-toggle').addClass('closed');

    jQuery('.search-toggle .search-icon').click(function (e) {
        if (jQuery('.search-toggle').hasClass('closed')) {
            jQuery('.search-toggle').removeClass('closed').addClass('opened');
            jQuery('.search-toggle, .search-container').addClass('opened');
            jQuery('#search-terms').focus();
        } else {
            jQuery('.search-toggle').removeClass('opened').addClass('closed');
            jQuery('.search-toggle, .search-container').removeClass('opened');
        }
    });

});