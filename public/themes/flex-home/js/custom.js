function rent_select() {
    jQuery("#rent-cycle-select").show();
    jQuery("#completion-status-select").hide();
    jQuery("#furnishing-select").show();

    var ar_html = jQuery("#area-select");
    var vv_html = jQuery("#vv-select");
    jQuery("#area-select").remove();
    jQuery("#vv-select").remove();
    jQuery("#fr-2").prepend(ar_html);
    jQuery("#fr-3").append(vv_html);
    jQuery("#fr-3").show();
    jQuery("#select-purpose").val("rent");
    jQuery("#select-purpose-web").val("rent");
    jQuery("#max_price option").each(function (i) {
        this_val = parseInt(jQuery(this).val());
        if (this_val == '' || this.value == NaN || this_val <= 1000000) {
            jQuery(this).show();
        }
        else {
            jQuery(this).hide();
        }
        /*alert(jQuery(this).text() + " : " + jQuery(this).val());*/
    });
    jQuery("#min_price option").each(function (i) {
        this_val = parseInt(jQuery(this).val());
        if (this_val == '' || this.value == NaN || this_val <= 1000000) {
            jQuery(this).show();
        }
        else {
            jQuery(this).hide();
        }
        /*alert(jQuery(this).text() + " : " + jQuery(this).val());*/
    });

    jQuery(".prop-type-select li").each(function (i) {
        this_class = jQuery(this).hasClass()
        if (jQuery(this).hasClass('rent')) {
            jQuery(this).show();
        } else {
            jQuery(this).hide();
        }

    });


    $("#prop-type").children('li').hide();
    $("#prop-type option").hide();
    $("#prop-type .rent").show();
    $("#prop-type-m option").hide();
    $("#prop-type-m .rent").show();

    $("#rent-cycle-div").show();

}
function buy_select() {
    jQuery("#rent-cycle-select").hide();
    jQuery("#completion-status-select").show();
    jQuery("#furnishing-select").hide();
    var ar_html = jQuery("#area-select");
    var vv_html = jQuery("#vv-select");
    jQuery("#area-select").remove();
    jQuery("#vv-select").remove();
    jQuery("#fr-1").append(ar_html);
    jQuery("#fr-2").append(vv_html);
    jQuery("#fr-3").hide();

    jQuery("#max_price option").each(function (i) {
        this_val = parseInt(jQuery(this).val());
        if (this_val == '' || this.value == NaN || this_val >= 300000) {
            jQuery(this).show();
        }
        else {
            jQuery(this).hide();
        }
        /*alert(jQuery(this).text() + " : " + jQuery(this).val());*/
    });
    jQuery("#min_price option").each(function (i) {
        this_val = parseInt(jQuery(this).val());
        if (this_val == '' || this.value == NaN || this_val >= 300000) {
            jQuery(this).show();
            // console.log(this_val);
        }
        else {
            jQuery(this).hide();
        }
        /*alert(jQuery(this).text() + " : " + jQuery(this).val());*/
    });


    jQuery("#max_price-m option").each(function (i) {
        this_val = parseInt(jQuery(this).val());
        if (this_val == '' || this.value == NaN || this_val >= 300000) {
            jQuery(this).show();
        }
        else {
            jQuery(this).hide();
        }
        /*alert(jQuery(this).text() + " : " + jQuery(this).val());*/
    });
    jQuery("#min_price-m option").each(function (i) {
        this_val = parseInt(jQuery(this).val());
        if (this_val == '' || this.value == NaN || this_val >= 300000) {
            jQuery(this).show();
            // console.log(this_val);
        }
        else {
            jQuery(this).hide();
        }
        /*alert(jQuery(this).text() + " : " + jQuery(this).val());*/
    });

    jQuery(".prop-type-select li").each(function (i) {
        this_class = jQuery(this).hasClass()
        if (jQuery(this).hasClass('sale')) {
            jQuery(this).show();
        } else {
            jQuery(this).hide();
        }

    });
    jQuery("#select-purpose").val("sale");
    jQuery("#select-purpose-web").val("sale");
    $("#prop-type option").hide();
    $("#prop-type .buy").show();
    $("#prop-type-m option").hide();
    $("#prop-type-m .buy").show();

    $("#rent-cycle-div").hide();
}

function comm_rent_select() {
    jQuery("#rent-cycle-select").show();
    jQuery("#completion-status-select").hide();
    jQuery("#furnishing-select").hide();
    jQuery("#amenities-select").hide();
    var ar_html = jQuery("#area-select");
    var vv_html = jQuery("#vv-select");
    jQuery("#area-select").remove();
    jQuery("#vv-select").remove();
    jQuery("#fr-2").prepend(ar_html);
    jQuery("#fr-2").append(vv_html);
    jQuery("#fr-3").hide();
    jQuery("#select-purpose").val("commercial-rent");
    jQuery("#select-purpose-web").val("commercial-rent");

    jQuery("#max_price option").each(function (i) {
        this_val = parseInt(jQuery(this).val());
        if (this_val == '' || this.value == NaN || this_val <= 1000000) {
            jQuery(this).show();
        }
        else {
            jQuery(this).hide();
        }
        /*alert(jQuery(this).text() + " : " + jQuery(this).val());*/
    });
    jQuery("#min_price option").each(function (i) {
        this_val = parseInt(jQuery(this).val());
        if (this_val == '' || this.value == NaN || this_val <= 1000000) {
            jQuery(this).show();
            // console.log(this_val);
        }
        else {
            jQuery(this).hide();
        }
        /*alert(jQuery(this).text() + " : " + jQuery(this).val());*/
    });


    jQuery(".prop-type-select li").each(function (i) {
        //this_class = jQuery(this).hasClass()
        console.log('checking');
        console.log(jQuery(this).hasClass('commercial-rent'));

        if (jQuery(this).hasClass('commercial-rent')) {
            console.log('yes a ');
            jQuery(this).show();
        } else {
            jQuery(this).hide();
        }

    });

    //$("#prop-type option").hide();
    //$("#prop-type .commercial-rent").show();

    //$("#prop-type-m option").hide();
    // $("#prop-type-m .commercial-rent").show();
    // $("#rent-cycle-div").show();


}

function commercial_buy_select() {
    jQuery("#completion-status-select").hide();
    jQuery("#rent-cycle-select").hide();
    jQuery("#furnishing-select").hide();
    jQuery("#amenities-select").hide();
    var ar_html = jQuery("#area-select");
    var vv_html = jQuery("#vv-select");
    jQuery("#area-select").remove();
    jQuery("#vv-select").remove();
    jQuery("#fr-1").append(ar_html);
    jQuery("#fr-2").prepend(vv_html);
    jQuery("#fr-3").hide();
    jQuery("#select-purpose").val("commercial-buy");
    jQuery("#select-purpose-web").val("commercial-buy");

    jQuery("#max_price option").each(function (i) {
        this_val = parseInt(jQuery(this).val());
        if (this_val == '' || this.value == NaN || this_val >= 150000) {
            jQuery(this).show();
        }
        else {
            jQuery(this).hide();
        }
        /*alert(jQuery(this).text() + " : " + jQuery(this).val());*/
    });
    jQuery("#min_price option").each(function (i) {
        this_val = parseInt(jQuery(this).val());
        if (this_val == '' || this.value == NaN || this_val >= 150000) {
            jQuery(this).show();
            // console.log(this_val);
        }
        else {
            jQuery(this).hide();
        }
        /*alert(jQuery(this).text() + " : " + jQuery(this).val());*/
    });


    jQuery(".prop-type-select li").each(function (i) {
        this_class = jQuery(this).hasClass()
        if (jQuery(this).hasClass('commercial-buy')) {
            jQuery(this).show();
        } else {
            jQuery(this).hide();
        }

    });


    $("#prop-type option").hide();
    $("#prop-type .commercial-buy").show();
    $("#prop-type-m option").hide();
    $("#prop-type-m .commercial-buy").show();

    $("#rent-cycle-div").hide();


}
var dubai_areas = [];
var dubai_projects = [];
var history_areas = new Array();

jQuery(document).ready(function () {

    var currentPage = $('.nav-item div').filter('.active');
    var pId = $(currentPage).attr('href');
    if(pId != undefined && pId != null){
        var currentPageId = pId.substring(1, pId.length);
        var prevPageId;
        var pageId;

        $(".nav-item div").click(function(event) {
            console.log("hello");
            prevPageId = currentPageId;
            var href = $(this).attr('href');
            pageId = href.substring(1, href.length);
            currentPageId = pageId;
            event.preventDefault();

            $('#' + prevPageId).removeClass('tab-pane fade show active');
            $('#' + prevPageId).addClass('tab-pane fade');
            $('#' + prevPageId).attr("aria-expanded","false");

            $('#' + currentPageId).removeClass('tab-pane fade');
            $('#' + currentPageId).addClass('tab-pane fade show active');
            $('#' + currentPageId).attr("aria-expanded","true");

            if (currentPageId === 'tabvilla') {
             $('.carousel-item:first').addClass('active');
         }

     });
    }



    jQuery(".reset-search-m").on("click", function () {
        jQuery("#frmhomesearch-m")[0].reset();
        jQuery("#search-area-tags-m").html('');
    });
    $(".readmore-link").click(function (e) {
        // record if our text is expanded
        var isExpanded = $(e.target).hasClass("expand");

        //close all open paragraphs
        $(".readmore.expand").removeClass("expand");
        $(".readmore-link.expand").removeClass("expand");

        // if target wasn't expand, then expand it
        if (!isExpanded) {
            $(e.target).parent(".readmore").addClass("expand");
            $(e.target).addClass("expand");
        }
    });



    jQuery(".nav-link").on("click", function () {
        url = jQuery(this).data('url');
        if(url !== undefined)
            location.href = url;
    });

    jQuery(".navulpills >.nav-link").on("click", function () {
        // url = jQuery(this).data('url');
        // location.href = url;
        // alert("hello");
    });

    jQuery('#prop-menu').click(function () {
        jQuery('#prop-dropdown').toggle("slide");
        return false;
    });
    jQuery('#profile-menu').click(function () {
        jQuery('#profile-menu-dropdown').toggle("slide");
        return false;
    });
    jQuery("#pl-sv").click(function () {
        jQuery("#profile-menu-dropdown").toggle("slide");
    });
    jQuery("#cl-prop").click(function () {
        jQuery("#prop-dropdown").toggle("slide");
    });

    jQuery('#ab-menu').click(function (e) {
        jQuery('#ab-dropdown').slideToggle(
            function () {
                if ($('#ab-dropdown').is(':hidden')) {
                    $('#ab-dropdown').removeAttr('style');
                }
            }
            );
        return false;
    });
    jQuery("#cl-ab").click(function () {
        /*jQuery("#ab-dropdown").toggle( "slide" );
        return false;*/
    });

    $("#mob-menu li a").click(function (event) {
        event.stopPropagation();
    });

    jQuery('#sv-menu').click(function () {
        jQuery('#sv-dropdown').toggle("slide");
        return false;
    });
    jQuery("#cl-sv").click(function () {
        jQuery("#sv-dropdown").toggle("slide");
    });
    

    // jQuery("#txtkey").focus();
    // jQuery('.video-gallery a').simpleLightbox();


    var i = 0;
    var txt = 'Community or Tower'; /* The text */
    var speed = 50; /* The speed/duration of the effect in milliseconds */

    function typeWriter() {
        if (i < txt.length) {
            document.getElementById("txtkey").innerHTML += txt.charAt(i);
            i++;
            setTimeout(typeWriter, speed);
        }
    }
    function rent_tab() {
        //Rent  Tab Activate
        $("#frmhomesearch").attr('action', $("#propsrch").val());
        jQuery("#select-purpose-m").val("rent");
        jQuery('.mb-menu').show("slide");
        jQuery('.tab-content a[href="#tab-rent"]').tab('show');

        jQuery('ul.tabs li').removeClass('current');
        jQuery('.tab-content').removeClass('current');

        jQuery('#rent-tab').addClass('current');
        jQuery("#tab-rent").addClass('current');

        jQuery("#yearly-select").show();
        jQuery("#rent_cycle-m").val('');

        jQuery("#furnishing-select-m").show();
        jQuery("#furnishing-m").val('');

        jQuery("#completion_status-select-m").hide();
        jQuery("#completion_status-m").val('');
        show_year();


    }
    jQuery('#a1').click(function () {
        if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
            jQuery(window).scroll(function (e) {
                if (jQuery(document).scrollTop() > 105)
                    jQuery(window).scrollTop(105);
            });
        }
        rent_tab();
        return false;
    });
    jQuery('#rent-tab').click(function () {
        // alert("hena ");
        rent_tab();
        return false;
    });
    jQuery("#ab1").click(function () {
        jQuery(".mb-menu").show("slide");
    });

    jQuery('#buy-tab').click(function () {
        buy_tab();
        return false;
    });


    jQuery("#ab1").click(function () {
        jQuery(".mb-menu").show("slide");
    });


    function buy_tab() {
        //Buy Tab Activate
        $("#frmhomesearch").attr('action', $("#propsrch").val());
        jQuery("#select-purpose-m").val("sale");
        jQuery('.mb-menu').show("slide");

        jQuery('ul.tabs li').removeClass('current');
        jQuery('.tab-content').removeClass('current');

        jQuery('#buy-tab').addClass('current');
        jQuery("#tab-rent").addClass('current');

        jQuery("#yearly-select").hide();
        jQuery("#rent_cycle-m").val('');

        jQuery("#furnishing-select-m").hide();
        jQuery("#furnishing-m").val('');
        hide_year();

        jQuery("#completion_status-select-m").show();
    }

    function offplan_tab() {
        //Rent  Tab Activate
        jQuery("#select-purpose-m").val("offplan");
        jQuery('.mb-menu').show("slide");
        jQuery('.tab-content a[href="#tab-rent"]').tab('show');

        jQuery('ul.tabs li').removeClass('current');
        jQuery('.tab-content').removeClass('current');

        jQuery('#offplan-tab').addClass('current');
        jQuery("#tab-rent").addClass('current');

        jQuery("#yearly-select").show();
        jQuery("#rent_cycle-m").val('');

        jQuery("#furnishing-select-m").show();
        jQuery("#furnishing-m").val('');

        jQuery("#completion_status-select-m").hide();
        jQuery("#completion_status-m").val('');
        show_year();
        $("#frmhomesearch-m").attr('action', $("#projectsrch").val());


    }


    jQuery('#a2').click(function () {
        if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
            jQuery(window).scroll(function (e) {
                if (jQuery(document).scrollTop() > 105)
                    jQuery(window).scrollTop(105);
            });
        }
        buy_tab()
        return false;
    });
    jQuery('#a4').click(function () {
        if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
            jQuery(window).scroll(function (e) {
                if (jQuery(document).scrollTop() > 105)
                    jQuery(window).scrollTop(105);
            });
        }
        offplan_tab()
        return false;
    });
    jQuery('#a3').click(function () {
       
        if (jQuery(this).data('tabb') == 'sale')
            buy_tab();
        else if (jQuery(this).data('tabb') == 'rent')
            rent_tab();
         else if (jQuery(this).data('tabb') == 'offplan'){
             offplan_tab();
         }
           
        else
            buy_tab();
        return false;
    });
    jQuery("#ab2").click(function () {
        jQuery(".mb-menu").show("slide");
    });

    hide_year();
    jQuery(".dropdown-toggle").on("click", function () {
        if (jQuery(".dropdown-menu").css('display').toLowerCase() == 'block')
            jQuery(".dropdown-menu").hide();
        else
            jQuery(".dropdown-menu").show();

    });

    jQuery(window).scroll(function () {
        if (jQuery(this).scrollTop() > 50) {
            jQuery('body').addClass('bd');
        } else {
            jQuery('body').removeClass('bd');
        }
    });

    // jQuery(".black").css("background" , "transparent");
    jQuery(window).scroll(function () {
        var scroll = jQuery(window).scrollTop();
        if (scroll > 500) {
            jQuery(".black").css("background", "#f8f8f8");
            $("ul.top-area img").show();
            $(".dropdown").css("background", "#f8f8f8");
            // $(".left-bar").css("background", "#f8f8f8");

            jQuery(".fix").css("background", "#f8f8f8");
            $("ul.top-area img").show();
            $(".dropdown").css("background", "#f8f8f8");
            // $(".left-bar").css("background", "#f8f8f8");


        }else{
            jQuery(".black").css("background", "transparent");
            $(".dropdown").css("background", "transparent");
            // $(".left-bar").css("background", "transparent");
            $("ul.top-area img").hide();

            jQuery(".fix").css("background", "transparent");
            $(".dropdown").css("background", "transparent");
            // $(".left-bar").css("background", "transparent");
            $("ul.top-area img").hide();
        }
    })

    jQuery("#show-more-amenities").on('click', function () {
        // console.log(jQuery(this));
        if (jQuery(this).hasClass("show-more")) {
            console.log("has");
            jQuery(".hd-amenity").show();
            jQuery(this).removeClass('show-more');
        } else {
            console.log("not have");
            jQuery(".hd-amenity").hide();
            jQuery(this).addClass('show-more');
        }
    });
    jQuery("#home-slider").owlCarousel({
        margin: 0,

        navigation: false, // Show next and prev buttons
        autoplay: true,
        autoplayTimeout: 10000,
        transitionStyle: "fade",
        animateIn: 'fadeIn', // add this
        animateOut: 'fadeOut', // and this
        autoWidth: true,
        loop: true,
        dots: false,
        nav: false,
    });
    jQuery("#about-awards").owlCarousel({

        margin: 10,
        navigation: false, // Show next and prev buttons
        autoplay: true,
        loop: true,
        dots: false,
        nav: false,
        responsive: {
            0: {
                items: 3
            },
            600: {
                items: 3
            },
            1000: {
                items: 5
            }
        }
    });
    jQuery("#owl-demoo-member").owlCarousel({

        margin: 10,
        nav: true,
        autoplay: true,
        loop: true,
        dots: false,
        responsive: {
            0: {
                items: 2
            },
            600: {
                items: 2
            },
            1000: {
                items: 5
            }
        }
    });

    jQuery("#sf-blog").owlCarousel({

        margin: 10,
        nav: true,
        autoplay: false,
        loop: true,
        dots: false,
        responsive: {
            0: {
                items: 2
            },
            600: {
                items: 2
            },
            1000: {
                items: 4
            }
        }
    });

    jQuery("#fp-blog").owlCarousel({

        margin: 10,
        nav: true,
        autoplay: false,
        loop: true,
        dots: false,
        responsive: {
            0: {
                items: 2
            },
            600: {
                items: 2
            },
            1000: {
                items: 4
            }
        }
    });

    jQuery(".htabs").owlCarousel({

        margin: 10,
        nav: true,
        autoplay: false,
        loop: true,
        dots: false,
        responsive: {
            0: {
                items: 2
            },
            600: {
                items: 2
            },
            1000: {
                items: 4
            }
        }
    });


    
    jQuery("#owl-demoo-about").owlCarousel({

        margin: 4,
        nav: true,
        navText: ["<div class='nav-btn  pre-about'>Pre</div>", "<div class='nav-btn next-about'>Next</div>"]
        ,
        loop: true,
        dots: false,
        responsive: {
            0: {
                items: 1
            },
            600: {
                items: 3
            },
            1000: {
                items: 5
            }
        }
    });

    jQuery("#owl-demoo-career").owlCarousel({

        margin: 20,
        nav: false,
        autoplay: true,
        loop: true,
        dots: false,
        responsive: {
            0: {
                items: 2
            },
            600: {
                items: 3
            },
            1000: {
                items: 5
            }
        }
    });


    // Define Areas List
    // dubai_areas = ["Dubai","Shoreline Apartments","Jumeirah Tower","Burj Al Khalifa"];
    jQuery("#location-list").html('');
    jQuery.each(dubai_areas, function (key, value) {
        var new_tag = '<li>' + value + '</li>';
        jQuery("#location-list").append(new_tag);
    });
    jQuery("#location-list-m").html('');
    jQuery.each(dubai_areas, function (key, value) {
        var new_tag = '<li>' + value + '</li>';
        jQuery("#location-list-m").append(new_tag);
    });

    jQuery("#project-list").html('');
    jQuery.each(dubai_projects, function (key, value) {
        var new_tag = '<li>' + value + '</li>';
        jQuery("#project-list").append(new_tag);
    });
    jQuery("#project-list-m").html('');
    jQuery.each(dubai_projects, function (key, value) {
        var new_tag = '<li>' + value + '</li>';
        jQuery("#project-list-m").append(new_tag);
    });



    // Define Selection Controls
    jQuery(document).on('click', '.buy-rent-select', function () {
        var control = jQuery(this).attr('id');
        // jQuery(".dropdown-menu").toggle();
        jQuery("#selection").html(jQuery(this).html());
        switch (control) {
            case 'rent-select':
            rent_select();
            show_year();
            break;
            case 'buy-select':
            hide_year();
            buy_select();
            break;
            case 'comm-rent-select':
            comm_rent_select();
            show_year();
            break;
            case 'comm-buy-select':
            hide_year();
            commercial_buy_select();
            break;
        }
    });

    // Define Selection Controls
    jQuery(document).on('click', '.buy-rent-select-m', function () {
        var control = jQuery(this).data('idd');
        console.log(control);
        /*jQuery(".dropdown-menu").toggle();	*/
        /*jQuery("#selection").html(jQuery(this).html());*/
        switch (control) {
            case 'rent-select':
                // rent_select();
                show_year();
                break;
                case 'buy-select':
                hide_year();
                // buy_select();
                break;
            /*case 'comm-rent-select':
            comm_rent_select();
            show_year();
            break;
            case 'comm-buy-select':
            hide_year();
            commercial_buy_select();
            break;*/
        }
    });
});
function show_year() {
    jQuery("#min_price > option").each(function () {
        this.text = this.text.replace('/year', '');
        if (this.value != '')
            this.text = this.text + '/year';
    });
    jQuery("#max_price > option").each(function () {
        this.text = this.text.replace('/year', '');
        if (this.value != '')
            this.text = this.text + '/year';
    });

    jQuery("#min_price-m > option").each(function () {
        this.text = this.text.replace('/year', '');
        if (this.value != '')
            this.text = this.text + '/year';
    });
    jQuery("#max_price-m > option").each(function () {
        this.text = this.text.replace('/year', '');
        if (this.value != '')
            this.text = this.text + '/year';
    });
}
function hide_year() {
    jQuery("#min_price > option").each(function () {
        this.text = this.text.replace('/year', '');
    });
    jQuery("#max_price > option").each(function () {
        this.text = this.text.replace('/year', '');
    });

    jQuery("#min_price-m > option").each(function () {
        this.text = this.text.replace('/year', '');
    });
    jQuery("#max_price-m > option").each(function () {
        this.text = this.text.replace('/year', '');
    });
}

jQuery(document).on('click', '.prop-type-li', function () {
    var val = jQuery(this).data('val');
    jQuery('#prop-type-web').val(val)
})
jQuery(document).on('click', '.min-price-li', function () {
    var val = jQuery(this).data('val');
    jQuery('#min_price_text').val(val)
})
jQuery(document).on('click', '.max-price-li', function () {
    var val = jQuery(this).data('val');
    jQuery('#max-price-text').val(val)
})

jQuery(document).on('click', '.min_area_li', function () {
    var val = jQuery(this).data('val');
    jQuery('#min_area_text').val(val)
})
jQuery(document).on('click', '.max_area_li', function () {
    var val = jQuery(this).data('val');
    jQuery('#max_area_text').val(val)
})

jQuery(document).on('click', '.min_bed_li', function () {
    var val = jQuery(this).data('val');
    jQuery('#min_bed_text').val(val)
})
jQuery(document).on('click', '.max_bed_li', function () {
    var val = jQuery(this).data('val');
    jQuery('#max_bed_text').val(val)
})

jQuery(document).on('click', '.min_bathroom-li', function () {
    var val = jQuery(this).data('val');
    // alert(val)
    jQuery('#min_bathroom_text').val(val)
})
jQuery(document).on('click', '.max_bathroom-li', function () {
    var val = jQuery(this).data('val');
    jQuery('#max_bathroom_text').val(val)
})

jQuery(document).on('click', '.min_area_li', function () {
    var val = jQuery(this).data('val');
    jQuery('#min_area_text').val(val)
})
jQuery(document).on('click', '.max_area_li', function () {
    var val = jQuery(this).data('val');
    jQuery('#max_area_text').val(val)
})

jQuery(document).on('click', '.amenities_li', function () {
    var val = jQuery(this).data('val');
    jQuery('#amenities_text').val(val)
})
jQuery(document).on('click', '.furnishing_li', function () {
    var val = jQuery(this).data('val');
    jQuery('#furnishing_text').val(val)
})
jQuery(document).on('click', '.status_li', function () {
    var val = jQuery(this).data('val');
    // alert(val)
    jQuery('#completion_status_text').val(val)
})


jQuery(document).on('click', '.tag', function () {
    var id = jQuery(this).attr('id');
    var text = jQuery("#" + id).html();
    var jid = id.replace('tag-', '');
    jQuery('#input_location_' + jid).remove();
    jQuery("#" + id).remove();
})
jQuery("#txtkey").on("click", function () {
    jQuery("#location-list").html('');
    if (history_areas.length > 0) {
        var new_tag = '<h3>History</h3>';
        jQuery("#location-list").append(new_tag);
        jQuery.each(history_areas, function (key, value) {
            new_tag = '<li>' + value + '</li>';
            jQuery("#location-list").append(new_tag);
        });
        jQuery(".location-suggest").show();
        jQuery(".location-suggest").show();
    }
    jQuery("#location-list-m").html('');
    if (history_areas.length > 0) {
        var new_tag = '<h3>History</h3>';
        jQuery("#location-list-m").append(new_tag);
        jQuery.each(history_areas, function (key, value) {
            new_tag = '<li>' + value + '</li>';
            jQuery("#location-list-m").append(new_tag);
        });
        jQuery(".location-suggest").show();
        jQuery(".location-suggest").show();
    }
});


jQuery("#txtkey-m").on("click", function () {
    jQuery("#location-list-m").html('');
    if (history_areas.length > 0) {
        var new_tag = '<h3>History</h3>';
        jQuery("#location-list-m").append(new_tag);
        jQuery.each(history_areas, function (key, value) {
            new_tag = '<li>' + value + '</li>';
            jQuery("#location-list-m").append(new_tag);
        });
        jQuery(".location-suggest").show();
        jQuery(".location-suggest").show();
    }
});


jQuery(document).mouseup(function (e) {
    var container = jQuery(".location-suggest");

    // if the target of the click isn't the container nor a descendant of the container
    if (!container.is(e.target) && container.has(e.target).length === 0) {
        container.hide();
    }
});
var liSelected;
jQuery(document).on('keyup', '#txtkey', function (e) {
    console.log('serching');
    var li = $('#location-list > li');
    e.preventDefault();
    if (e.which == 40) {
        console.log(liSelected);
        if (liSelected) {
            liSelected.removeClass('lg-select');
            next = liSelected.next();
            if (next.length > 0) {
                liSelected = next.addClass('lg-select');
                selected = next.text();

            } else {
                liSelected = li.eq(0).addClass('lg-select');
                selected = li.eq(0).text();
            }
        } else {
            liSelected = li.eq(0);
            console.log(liSelected);
            liSelected.addClass('lg-select');
            selected = li.eq(0).text();
        }
    } else if (e.which == 38) {
        console.log(liSelected);
        if (liSelected) {
            liSelected.removeClass('lg-select');
            next = liSelected.prev();
            if (next.length > 0) {
                liSelected = next.addClass('lg-select');
                selected = next.prev();

            } else {
                liSelected = li.eq(0).addClass('lg-select');
                selected = li.eq(0).text();
            }
        } else {
            liSelected = li.eq(0);
            console.log(liSelected);
            liSelected.addClass('lg-select');
            selected = li.eq(0).text();
        }
    } else if (e.key == 'Enter') {
        e.preventDefault();
        var text = liSelected.html();
        var tag = jQuery(".tag").length;
        var tags = jQuery(".tag");
        console.log(text);
        var add = true;
        jQuery.each(tags, function () {
            val = jQuery(this).html().replace(" <i class=\"fa fa-times\" aria-hidden=\"true\"></i>", "");
            console.log("va;" + val);
            if (val.toLowerCase() == text.toLowerCase()) {
                add = false;
            }
        });
        if (add) {
            var new_tag = '<div class="tag" id="tag-' + (tag + 1) + '">' + text + ' <i class="fa fa-times" aria-hidden="true"></i></div>';
            jQuery("#search-area-tags").append(new_tag);
            history_areas.push(text);
            var id = "input_location_" + (tag + 1);
            var input_location = "<input type='hidden' name='location[]' value='" + text + "' id='" + id + "'  >";
            jQuery("#frmhomesearch").append(input_location);
            remove_duplicates();
        }
        jQuery('#txtkey').val('');
        jQuery(".location-suggest").hide();
        return false;
    }
    else {

        var text_search = jQuery(this).val().toLowerCase();
        // console.log(dubai_areas);
        // console.log('dubai_areas');
        if (e.key != 'Enter' && e.key != 'Escape' && text_search != '') {
            var active_a = $("#select-purpose-web").val();
            jQuery("#location-list").html('');
            var found;
            console.log(active_a);
            if(active_a == 'sale' || active_a == 'rent'){

                found = jQuery.grep(dubai_areas, function (value, i) {
                    value = value.toLowerCase();
                    return value.indexOf(text_search) != -1
                });
            }else{
                console.log(dubai_projects);
                found = jQuery.grep(dubai_projects, function (value, i) {
                    value = value.toLowerCase();
                    return value.indexOf(text_search) != -1
                });
            }

            jQuery("#location-list").html('');
            jQuery.each(found, function (key, value) {
                var new_tag = '<li>' + value + '</li>';
                jQuery("#location-list").append(new_tag);
            });
            jQuery(".location-suggest").show();
        }
    }
});
jQuery(document).on('keyup', '#txtkey-m', function (e) {
    var text_search = jQuery(this).val().toLowerCase();
    console.log(dubai_areas);
    console.log('dubai_areas');
    if (e.key != 'Enter' && e.key != 'Escape' && text_search != '') {

        console.log(dubai_areas);
        console.log('dubai_areas');
        
        var active_a = $("#select-purpose-m").val();
        if(active_a == 'sale' || active_a == 'rent'){

            var found = jQuery.grep(dubai_areas, function (value, i) {
                value = value.toLowerCase();
                return value.indexOf(text_search) != -1
            });


        }else{
            console.log(dubai_projects);
            found = jQuery.grep(dubai_projects, function (value, i) {
                value = value.toLowerCase();
                return value.indexOf(text_search) != -1
            });
        }
        jQuery("#location-list-m").html('');
        jQuery.each(found, function (key, value) {
            var new_tag = '<li>' + value + '</li>';
            jQuery("#location-list-m").append(new_tag);
        });
        jQuery(".location-suggest").show();
        jQuery(".location-suggest").show();
    }
});
jQuery("#txtkey").on("keydown", function (e) {
    if (e.key == 'Escape')
        jQuery(".location-suggest").hide();
});
function openurl (params) {
    window.location.href = params;
}
jQuery(document).on('click', "#location-list li", function () {
    var text = jQuery(this).html();
    var tag = jQuery(".tag").length;
    var tags = jQuery(".tag");
    console.log(text);
    var add = true;
    jQuery.each(tags, function () {
        val = jQuery(this).html().replace(" <i class=\"fa fa-times\" aria-hidden=\"true\"></i>", "");
        console.log("va;" + val);
        if (val.toLowerCase() == text.toLowerCase()) {
            add = false;
        }
    });
    if (add) {
        var new_tag = '<div class="tag" id="tag-' + (tag + 1) + '">' + text + ' <i class="fa fa-times" aria-hidden="true"></i></div>';
        jQuery("#search-area-tags").append(new_tag);
        history_areas.push(text);
        var id = "input_location_" + (tag + 1);
        var input_location = "<input type='hidden' name='location[]' value='" + text + "' id='" + id + "'  >";
        jQuery("#frmhomesearch").append(input_location);
        remove_duplicates();
    }
    jQuery('#txtkey').val('');
    jQuery(".location-suggest").hide();
    if(jQuery('#txtkey').hasClass("fprojects")){
        jQuery('#txtkey').val(text);
    }
});

jQuery(document).on('click', "#location-list-m li", function () {
    var text = jQuery(this).html();
    var tag = jQuery(".tag").length;
    var tags = jQuery(".tag");
    console.log(text);
    var add = true;
    jQuery.each(tags, function () {
        val = jQuery(this).html().replace(" <i class=\"fa fa-times\" aria-hidden=\"true\"></i>", "");
        console.log("va;" + val);
        if (val.toLowerCase() == text.toLowerCase()) {
            add = false;
        }
    });
    if (add) {
        var new_tag = '<div class="tag" id="tag-' + (tag + 1) + '">' + text + ' <i class="fa fa-times" aria-hidden="true"></i></div>';
        jQuery("#search-area-tags-m").append(new_tag);
        history_areas.push(text);
        var id = "input_location_" + (tag + 1);
        var input_location = "<input type='hidden' name='location[]' value='" + text + "' id='" + id + "'  >";
        jQuery("#frmhomesearch-m").append(input_location);
        remove_duplicates();
    }
    jQuery('#txtkey-m').val('');
    jQuery(".location-suggest").hide();
});

function remove_duplicates() {
    var result = [];
    jQuery.each(history_areas, function (i, e) {
        if (jQuery.inArray(e, result) == -1) result.push(e);
    });
    history_areas = result;
}
function min_changed(min, max) {
    min_s = jQuery("#" + min);
    max_s = jQuery("#" + max);
    min_value = parseInt(jQuery("#" + min + " option:selected").val());
    jQuery("#" + max + " option").each(function (i) {
        this_val = parseInt(jQuery(this).val());
        if (this_val < min_value)
            jQuery(this).hide();
        else
            jQuery(this).show();
        /*alert(jQuery(this).text() + " : " + jQuery(this).val());*/
    });
}

function max_changed(min, max) {
    min_s = jQuery("#" + min);
    max_s = jQuery("#" + max);
    max_value = parseInt(jQuery("#" + max + " option:selected").val());
    jQuery("#" + min + " option").each(function (i) {
        this_val = parseInt(jQuery(this).val());
        if (this_val > max_value)
            jQuery(this).hide();
        else
            jQuery(this).show();
        /*alert(jQuery(this).text() + " : " + jQuery(this).val());*/
    });
}

jQuery("#reset-search").on("click", function (e) {
    jQuery("#frmhomesearch")[0].reset();
    jQuery("#search-area-tags").html('');
    var rent = jQuery(".buy-rent-select")[0];
    jQuery(rent).trigger('click');
    e.preventDefault();
});

jQuery(document).on('click', '.read-more-link', function () {
    /*var rm = jQuery("#read-more-div");
    if(rm.hasClass('read-more')){
        rm.removeClass('read-more');
        jQuery(this).html('Read Less');
    }else{
        rm.addClass('read-more');
        jQuery(this).html('Read More');
    }*/
    jQuery("#less-text").hide();
    jQuery("#read-more-div").show();
});
jQuery(document).on('click', '.read-less-link', function () {
    jQuery("#less-text").show();
    jQuery("#read-more-div").hide();
    /*var rm = jQuery("#read-more-div");
    if(rm.hasClass('read-more')){
        rm.removeClass('read-more');
        jQuery(this).html('Read Less');
    }else{
        rm.addClass('read-more');
        jQuery(this).html('Read More');
    }*/
});

$(document).ready(function () {


    $('[data-toggle="collapse"]').click(function () {
        $(this).toggleClass("active");
        if ($(this).hasClass("active")) {
            $(this).find('span').text("Show less");
            $(this).find('span').text("Show less");
            $(this).find('svg').attr('data-dir="down"');
        } else {
            $(this).find('span').text("Learn more ");
            $(this).find('svg').attr('data-dir="up"');
        }
    });


    // document ready
});
// // Range slider
// //slider javascript
// /*! rangeslider.js - v2.0.2 | (c) 2015 @andreruffert | MIT license | https://github.com/andreruffert/rangeslider.js */
// ! function (a) {
//     "use strict";
//     "function" == typeof define && define.amd ? define(["jquery"], a) : a("object" == typeof exports ? require("jquery") : jQuery)
// }(function (a) {
//     "use strict";

//     function b() {
//         var a = document.createElement("input");
//         return a.setAttribute("type", "range"), "text" !== a.type
//     }

//     function c(a, b) {
//         var c = Array.prototype.slice.call(arguments, 2);
//         return setTimeout(function () {
//             return a.apply(null, c)
//         }, b)
//     }

//     function d(a, b) {
//         return b = b || 100,
//             function () {
//                 if (!a.debouncing) {
//                     var c = Array.prototype.slice.apply(arguments);
//                     a.lastReturnVal = a.apply(window, c), a.debouncing = !0
//                 }
//                 return clearTimeout(a.debounceTimeout), a.debounceTimeout = setTimeout(function () {
//                     a.debouncing = !1
//                 }, b), a.lastReturnVal
//             }
//     }

//     function e(a) {
//         return a && (0 === a.offsetWidth || 0 === a.offsetHeight || a.open === !1)
//     }

//     function f(a) {
//         for (var b = [], c = a.parentNode; e(c);) b.push(c), c = c.parentNode;
//         return b
//     }

//     function g(a, b) {
//         function c(a) {
//             "undefined" != typeof a.open && (a.open = a.open ? !1 : !0)
//         }
//         var d = f(a),
//             e = d.length,
//             g = [],
//             h = a[b];
//         if (e) {
//             for (var i = 0; e > i; i++) g[i] = d[i].style.cssText, d[i].style.display = "block", d[i].style.height = "0", d[i].style.overflow = "hidden", d[i].style.visibility = "hidden", c(d[i]);
//             h = a[b];
//             for (var j = 0; e > j; j++) d[j].style.cssText = g[j], c(d[j])
//         }
//         return h
//     }

//     function h(a, b) {
//         var c = parseFloat(a);
//         return Number.isNaN(c) ? b : c
//     }

//     function i(a) {
//         return a.charAt(0).toUpperCase() + a.substr(1)
//     }

//     function j(b, e) {
//         if (this.$window = a(window), this.$document = a(document), this.$element = a(b), this.options = a.extend({}, n, e), this.polyfill = this.options.polyfill, this.orientation = this.$element[0].getAttribute("data-orientation") || this.options.orientation, this.onInit = this.options.onInit, this.onSlide = this.options.onSlide, this.onSlideEnd = this.options.onSlideEnd, this.DIMENSION = o.orientation[this.orientation].dimension, this.DIRECTION = o.orientation[this.orientation].direction, this.DIRECTION_STYLE = o.orientation[this.orientation].directionStyle, this.COORDINATE = o.orientation[this.orientation].coordinate, this.polyfill && m) return !1;
//         this.identifier = "js-" + k + "-" + l++, this.startEvent = this.options.startEvent.join("." + this.identifier + " ") + "." + this.identifier, this.moveEvent = this.options.moveEvent.join("." + this.identifier + " ") + "." + this.identifier, this.endEvent = this.options.endEvent.join("." + this.identifier + " ") + "." + this.identifier, this.toFixed = (this.step + "").replace(".", "").length - 1, this.$fill = a('<div class="' + this.options.fillClass + '" />'), this.$handle = a('<div class="' + this.options.handleClass + '" />'), this.$range = a('<div class="' + this.options.rangeClass + " " + this.options[this.orientation + "Class"] + '" id="' + this.identifier + '" />').insertAfter(this.$element).prepend(this.$fill, this.$handle), this.$element.css({
//             position: "absolute",
//             width: "1px",
//             height: "1px",
//             overflow: "hidden",
//             opacity: "0"
//         }), this.handleDown = a.proxy(this.handleDown, this), this.handleMove = a.proxy(this.handleMove, this), this.handleEnd = a.proxy(this.handleEnd, this), this.init();
//         var f = this;
//         this.$window.on("resize." + this.identifier, d(function () {
//             c(function () {
//                 f.update()
//             }, 300)
//         }, 20)), this.$document.on(this.startEvent, "#" + this.identifier + ":not(." + this.options.disabledClass + ")", this.handleDown), this.$element.on("change." + this.identifier, function (a, b) {
//             if (!b || b.origin !== f.identifier) {
//                 var c = a.target.value,
//                     d = f.getPositionFromValue(c);
//                 f.setPosition(d)
//             }
//         })
//     }
//     Number.isNaN = Number.isNaN || function (a) {
//         return "number" == typeof a && a !== a
//     };
//     var k = "rangeslider",
//         l = 0,
//         m = b(),
//         n = {
//             polyfill: !0,
//             orientation: "horizontal",
//             rangeClass: "rangeslider",
//             disabledClass: "rangeslider--disabled",
//             horizontalClass: "rangeslider--horizontal",
//             verticalClass: "rangeslider--vertical",
//             fillClass: "rangeslider__fill",
//             handleClass: "rangeslider__handle",
//             startEvent: ["mousedown", "touchstart", "pointerdown"],
//             moveEvent: ["mousemove", "touchmove", "pointermove"],
//             endEvent: ["mouseup", "touchend", "pointerup"]
//         },
//         o = {
//             orientation: {
//                 horizontal: {
//                     dimension: "width",
//                     direction: "left",
//                     directionStyle: "left",
//                     coordinate: "x"
//                 },
//                 vertical: {
//                     dimension: "height",
//                     direction: "top",
//                     directionStyle: "bottom",
//                     coordinate: "y"
//                 }
//             }
//         };
//     j.prototype.init = function () {
//         this.update(!0, !1), this.$element[0].value = this.value, this.onInit && "function" == typeof this.onInit && this.onInit()
//     }, j.prototype.update = function (a, b) {
//         a = a || !1, a && (this.min = h(this.$element[0].getAttribute("min"), 0), this.max = h(this.$element[0].getAttribute("max"), 100), this.value = h(this.$element[0].value, this.min + (this.max - this.min) / 2), this.step = h(this.$element[0].getAttribute("step"), 1)), this.handleDimension = g(this.$handle[0], "offset" + i(this.DIMENSION)), this.rangeDimension = g(this.$range[0], "offset" + i(this.DIMENSION)), this.maxHandlePos = this.rangeDimension - this.handleDimension, this.grabPos = this.handleDimension / 2, this.position = this.getPositionFromValue(this.value), this.$element[0].disabled ? this.$range.addClass(this.options.disabledClass) : this.$range.removeClass(this.options.disabledClass), this.setPosition(this.position, b)
//     }, j.prototype.handleDown = function (a) {
//         if (a.preventDefault(), this.$document.on(this.moveEvent, this.handleMove), this.$document.on(this.endEvent, this.handleEnd), !((" " + a.target.className + " ").replace(/[\n\t]/g, " ").indexOf(this.options.handleClass) > -1)) {
//             var b = this.getRelativePosition(a),
//                 c = this.$range[0].getBoundingClientRect()[this.DIRECTION],
//                 d = this.getPositionFromNode(this.$handle[0]) - c,
//                 e = "vertical" === this.orientation ? this.maxHandlePos - (b - this.grabPos) : b - this.grabPos;
//             this.setPosition(e), b >= d && b < d + this.handleDimension && (this.grabPos = b - d)
//         }
//     }, j.prototype.handleMove = function (a) {
//         a.preventDefault();
//         var b = this.getRelativePosition(a),
//             c = "vertical" === this.orientation ? this.maxHandlePos - (b - this.grabPos) : b - this.grabPos;
//         this.setPosition(c)
//     }, j.prototype.handleEnd = function (a) {
//         a.preventDefault(), this.$document.off(this.moveEvent, this.handleMove), this.$document.off(this.endEvent, this.handleEnd), this.$element.trigger("change", {
//             origin: this.identifier
//         }), this.onSlideEnd && "function" == typeof this.onSlideEnd && this.onSlideEnd(this.position, this.value)
//     }, j.prototype.cap = function (a, b, c) {
//         return b > a ? b : a > c ? c : a
//     }, j.prototype.setPosition = function (a, b) {
//         var c, d;
//         void 0 === b && (b = !0), c = this.getValueFromPosition(this.cap(a, 0, this.maxHandlePos)), d = this.getPositionFromValue(c), this.$fill[0].style[this.DIMENSION] = d + this.grabPos + "px", this.$handle[0].style[this.DIRECTION_STYLE] = d + "px", this.setValue(c), this.position = d, this.value = c, b && this.onSlide && "function" == typeof this.onSlide && this.onSlide(d, c)
//     }, j.prototype.getPositionFromNode = function (a) {
//         for (var b = 0; null !== a;) b += a.offsetLeft, a = a.offsetParent;
//         return b
//     }, j.prototype.getRelativePosition = function (a) {
//         var b = i(this.COORDINATE),
//             c = this.$range[0].getBoundingClientRect()[this.DIRECTION],
//             d = 0;
//         return "undefined" != typeof a["page" + b] ? d = a["client" + b] : "undefined" != typeof a.originalEvent["client" + b] ? d = a.originalEvent["client" + b] : a.originalEvent.touches && a.originalEvent.touches[0] && "undefined" != typeof a.originalEvent.touches[0]["client" + b] ? d = a.originalEvent.touches[0]["client" + b] : a.currentPoint && "undefined" != typeof a.currentPoint[this.COORDINATE] && (d = a.currentPoint[this.COORDINATE]), d - c
//     }, j.prototype.getPositionFromValue = function (a) {
//         var b, c;
//         return b = (a - this.min) / (this.max - this.min), c = Number.isNaN(b) ? 0 : b * this.maxHandlePos
//     }, j.prototype.getValueFromPosition = function (a) {
//         var b, c;
//         return b = a / (this.maxHandlePos || 1), c = this.step * Math.round(b * (this.max - this.min) / this.step) + this.min, Number(c.toFixed(this.toFixed))
//     }, j.prototype.setValue = function (a) {
//         a !== this.value && this.$element.val(a).trigger("input", {
//             origin: this.identifier
//         })
//     }, j.prototype.destroy = function () {
//         this.$document.off("." + this.identifier), this.$window.off("." + this.identifier), this.$element.off("." + this.identifier).removeAttr("style").removeData("plugin_" + k), this.$range && this.$range.length && this.$range[0].parentNode.removeChild(this.$range[0])
//     }, a.fn[k] = function (b) {
//         var c = Array.prototype.slice.call(arguments, 1);
//         return this.each(function () {
//             var d = a(this),
//                 e = d.data("plugin_" + k);
//             e || d.data("plugin_" + k, e = new j(this, b)), "string" == typeof b && e[b].apply(e, c)
//         })
//     }
// });

// //custom slider javascript
// var $element = $('input[type="range"]');
// var $handle;

// $element
//     .rangeslider({
//         polyfill: false,
//         onInit: function () {
//             $handle = $('.rangeslider__handle', this.$range);
//             updateHandle($handle[0], this.value);
//         }
//     })
//     .on('input', function () {
//         updateHandle($handle[0], this.value);
//     });

// function updateHandle(el, val) {
//     el.textContent = " " + "$" + val + " ";
// }

// $(document).ready(function () {

//     //when slider changes, hide start message
//     $("input").on("change", function () {
//         $("#helper").fadeOut("slow");
//     });

//     //promo-box
//     $("#js-promo-box").hide();
//     $("#promo-link").on("click", function () {
//         $("#js-promo-box").slideToggle();
//         return false;
//     });

// });
