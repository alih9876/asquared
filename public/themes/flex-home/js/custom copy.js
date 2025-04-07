function rent_select(){
	jQuery("#rent-cycle-select").show();
	jQuery("#completion-status-select").hide();
	jQuery("#furnishing-select").show();

	var ar_html =jQuery("#area-select");
	var vv_html =jQuery("#vv-select");
	jQuery("#area-select").remove();
	jQuery("#vv-select").remove();
	jQuery("#fr-2").prepend(ar_html);
	jQuery("#fr-3").append(vv_html);
	jQuery("#fr-3").show();
	jQuery("#select-purpose").val("rent");
	jQuery("#max_price option").each(function(i){
		this_val = parseInt(jQuery(this).val());
		if(this_val == '' || this.value == NaN || this_val <= 1000000 ){
			jQuery(this).show();
		}
		else{
			jQuery(this).hide();
		}
		/*alert(jQuery(this).text() + " : " + jQuery(this).val());*/
	});
	jQuery("#min_price option").each(function(i){
		this_val = parseInt(jQuery(this).val());
		if(this_val == '' || this.value == NaN || this_val <= 1000000 ){
			jQuery(this).show();
		}
		else{
			jQuery(this).hide();
		}
		/*alert(jQuery(this).text() + " : " + jQuery(this).val());*/
	});
	$("#prop-type option").hide();
	$("#prop-type .rent").show();
	$("#prop-type-m option").hide();
	$("#prop-type-m .rent").show();
}
function buy_select(){
	jQuery("#rent-cycle-select").hide();
	jQuery("#completion-status-select").show();
	jQuery("#furnishing-select").hide();
	var ar_html =jQuery("#area-select");
	var vv_html =jQuery("#vv-select");
	jQuery("#area-select").remove();
	jQuery("#vv-select").remove();
	jQuery("#fr-1").append(ar_html);
	jQuery("#fr-2").append(vv_html);
	jQuery("#fr-3").hide();

	jQuery("#max_price option").each(function(i){
		this_val = parseInt(jQuery(this).val());
		if(this_val == '' || this.value == NaN || this_val >= 300000 ){
			jQuery(this).show();
		}
		else{
			jQuery(this).hide();
		}
		/*alert(jQuery(this).text() + " : " + jQuery(this).val());*/
	});
	jQuery("#min_price option").each(function(i){
		this_val = parseInt(jQuery(this).val());
		if(this_val == '' || this.value == NaN || this_val >= 300000 ){
			jQuery(this).show();
			// console.log(this_val);
		}
		else{
			jQuery(this).hide();
		}
		/*alert(jQuery(this).text() + " : " + jQuery(this).val());*/
	});


	jQuery("#max_price-m option").each(function(i){
		this_val = parseInt(jQuery(this).val());
		if(this_val == '' || this.value == NaN || this_val >= 300000 ){
			jQuery(this).show();
		}
		else{
			jQuery(this).hide();
		}
		/*alert(jQuery(this).text() + " : " + jQuery(this).val());*/
	});
	jQuery("#min_price-m option").each(function(i){
		this_val = parseInt(jQuery(this).val());
		if(this_val == '' || this.value == NaN || this_val >= 300000 ){
			jQuery(this).show();
			// console.log(this_val);
		}
		else{
			jQuery(this).hide();
		}
		/*alert(jQuery(this).text() + " : " + jQuery(this).val());*/
	});

	jQuery("#select-purpose").val("sale");
	$("#prop-type option").hide();
	$("#prop-type .buy").show();
	$("#prop-type-m option").hide();
	$("#prop-type-m .buy").show();
}

function comm_rent_select(){
	jQuery("#rent-cycle-select").show();
	jQuery("#completion-status-select").hide();
	jQuery("#furnishing-select").hide();
	jQuery("#amenities-select").hide();
	var ar_html =jQuery("#area-select");
	var vv_html =jQuery("#vv-select");
	jQuery("#area-select").remove();
	jQuery("#vv-select").remove();
	jQuery("#fr-2").prepend(ar_html);
	jQuery("#fr-2").append(vv_html);
	jQuery("#fr-3").hide();
	jQuery("#select-purpose").val("commercial-rent");

	jQuery("#max_price option").each(function(i){
		this_val = parseInt(jQuery(this).val());
		if(this_val == '' || this.value == NaN || this_val <= 1000000 ){
			jQuery(this).show();
		}
		else{
			jQuery(this).hide();
		}
		/*alert(jQuery(this).text() + " : " + jQuery(this).val());*/
	});
	jQuery("#min_price option").each(function(i){
		this_val = parseInt(jQuery(this).val());
		if(this_val == '' || this.value == NaN || this_val <= 1000000 ){
			jQuery(this).show();
			console.log(this_val);
		}
		else{
			jQuery(this).hide();
		}
		/*alert(jQuery(this).text() + " : " + jQuery(this).val());*/
	});

	$("#prop-type option").hide();
	$("#prop-type .commercial-rent").show();

	$("#prop-type-m option").hide();
	$("#prop-type-m .commercial-rent").show();




}
function commercial_buy_select(){
	jQuery("#completion-status-select").hide();
	jQuery("#rent-cycle-select").hide();
	jQuery("#furnishing-select").hide();
	jQuery("#amenities-select").hide();
	var ar_html =jQuery("#area-select");
	var vv_html =jQuery("#vv-select");
	jQuery("#area-select").remove();
	jQuery("#vv-select").remove();
	jQuery("#fr-1").append(ar_html);
	jQuery("#fr-2").prepend(vv_html);
	jQuery("#fr-3").hide();
	jQuery("#select-purpose").val("commercial-buy");

	jQuery("#max_price option").each(function(i){
		this_val = parseInt(jQuery(this).val());
		if(this_val == '' || this.value == NaN || this_val >= 150000 ){
			jQuery(this).show();
		}
		else{
			jQuery(this).hide();
		}
		/*alert(jQuery(this).text() + " : " + jQuery(this).val());*/
	});
	jQuery("#min_price option").each(function(i){
		this_val = parseInt(jQuery(this).val());
		if(this_val == '' || this.value == NaN || this_val >= 150000 ){
			jQuery(this).show();
			console.log(this_val);
		}
		else{
			jQuery(this).hide();
		}
		/*alert(jQuery(this).text() + " : " + jQuery(this).val());*/
	});
	$("#prop-type option").hide();
	$("#prop-type .commercial-buy").show();
	$("#prop-type-m option").hide();
	$("#prop-type-m .commercial-buy").show();

}
var dubai_areas = [];
var history_areas = new Array();

jQuery(document).ready(function(){

	$("#owl-demoo-text1").owlCarousel({

             margin: 4,
             nav: true,
             loop: true,
             dots:false,
             responsive: {
               0: {
                 items: 3
               },
               600: {
                 items: 3
               },
               800: {
                 items: 3
               },
               1000: {
                 items: 5
               }
             }
             });


	jQuery(".reset-search-m").on("click", function(){
	jQuery("#frmhomesearch-m")[0].reset();
	jQuery("#search-area-tags-m").html('');
});
	$(".readmore-link").click( function(e) {
  // record if our text is expanded
  var isExpanded =  $(e.target).hasClass("expand");

  //close all open paragraphs
  $(".readmore.expand").removeClass("expand");
  $(".readmore-link.expand").removeClass("expand");

  // if target wasn't expand, then expand it
  if (!isExpanded){
    $( e.target ).parent( ".readmore" ).addClass( "expand" );
    $(e.target).addClass("expand");
  }
});

    $(".readmore-btn").click(function (e) {
        // record if our text is expanded
        var isExpanded = $(this).hasClass("expand");
        console.log(isExpanded)
        //close all open paragraphs
        $(".readmore.expand").removeClass("expand");
        $(".readmore-btn.expand").removeClass("expand");
        $("#readmoretext").text("Read More")
        // if target wasn't expand, then expand it
        if (!isExpanded) {
            $(".readmore").addClass("expand");
            $(this).addClass("expand");
            $("#readmoretext").text("Read Less")
        }
    });



	jQuery(".nav-link").on("click", function(){
		url = jQuery(this).data('url');
		location.href = url;
	});

	jQuery('#prop-menu').click(function() {
		jQuery('#prop-dropdown').toggle( "slide" );
		return false;
	});
	jQuery("#cl-prop").click(function(){
		jQuery("#prop-dropdown").toggle( "slide" );
	});

	jQuery('#ab-menu').click(function() {
		jQuery('#ab-dropdown').toggle( "slide" );
		return false;
	});
	jQuery("#cl-ab").click(function(){
		jQuery("#ab-dropdown").toggle( "slide" );
	});

	// jQuery('#ab-menu').click(function(e) {
	// 	jQuery('#ab-dropdown').slideToggle(
	// 		function(){
	// 			if($('#ab-dropdown').is(':hidden')) {
	// 				$('#ab-dropdown').removeAttr('style');
	// 			}
	// 		}
	// 		);
	// 	return false;
	// });
	// jQuery("#cl-ab").click(function(){
	// 		/*jQuery("#ab-dropdown").toggle( "slide" );
	// 		return false;*/
	// 	});

	$("#mob-menu li a").click(function(event) {
		event.stopPropagation();
	});

	jQuery('#sv-menu').click(function() {
		jQuery('#sv-dropdown').toggle( "slide" );
		return false;
	});
	jQuery("#cl-sv").click(function(){
		jQuery("#sv-dropdown").toggle( "slide" );
	});


	jQuery("#txtkey").focus();
	jQuery('.video-gallery a').simpleLightbox();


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
	function rent_tab(){
	//Rent  Tab Activate
	jQuery("#select-purpose-m").val("rent");
	jQuery('.mb-menu').show( "slide" );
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
jQuery('#a1').click(function() {
	if( /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent) ) {
		jQuery( window ).scroll(function(e) {
			if(jQuery(document).scrollTop() > 105)
				jQuery(window).scrollTop(105);
		});
	}
	rent_tab();
	return false;
});
jQuery('#rent-tab').click(function() {
	// alert("hena ");
	rent_tab();
	return false;
});
jQuery("#ab1").click(function(){
	jQuery(".mb-menu").show( "slide" );
});

jQuery('#buy-tab').click(function() {
	buy_tab();
	return false;
});


jQuery("#ab1").click(function(){
	jQuery(".mb-menu").show( "slide" );
});


function buy_tab(){
		//Buy Tab Activate
		jQuery("#select-purpose-m").val("sale");
		jQuery('.mb-menu').show( "slide" );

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
	jQuery('#a2').click(function() {
		if( /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent) ) {
			jQuery( window ).scroll(function(e) {
				if(jQuery(document).scrollTop() > 105)
					jQuery(window).scrollTop(105);
			});
		}
		buy_tab()
		return false;
	});
	jQuery('#a3').click(function() {
		if(jQuery(this).data('tabb') == 'sale')
			buy_tab();
		else if(jQuery(this).data('tabb') == 'rent')
			rent_tab();
		else
			buy_tab();
		return false;
	});
	jQuery("#ab2").click(function(){
		jQuery(".mb-menu").show( "slide" );
	});

	hide_year();
	jQuery(".dropdown-toggle").on("click", function(){
		if(jQuery(".dropdown-menu").css('display').toLowerCase() == 'block')
			jQuery(".dropdown-menu").hide();
		else
			jQuery(".dropdown-menu").show();

	});

jQuery(".dropdown-toggle1").on("click", function(){
		if(jQuery(".dropdown-menu").css('display').toLowerCase() == 'block')
			jQuery(".dropdown-menu").hide();
		else
			jQuery(".dropdown-menu").show();

	});
	jQuery(window).scroll(function(){
		if (jQuery(this).scrollTop() > 50) {
			jQuery('body').addClass('bd');
		} else {
			jQuery('body').removeClass('bd');
		}
	});

	// jQuery(".black").css("background" , "transparent");
	jQuery(window).scroll(function(){
		var scroll = jQuery(window).scrollTop();
		if (scroll > 60) {
			jQuery(".black").css("background" , "white");

		}

		else{
			// jQuery(".black").css("background" , "transparent");
		}
	})

	jQuery("#show-more-amenities").on('click', function(){
		console.log(jQuery(this));
		var html = $(this).html();
		jQuery(this).hide();
		if(jQuery(this).hasClass("show-more")){
			console.log("has");
			jQuery(".hd-amenity").show();
			jQuery(this).removeClass('show-more');
		}else{
			console.log("not have");
			jQuery(".hd-amenity").hide();
			jQuery(this).addClass('show-more');
		}
		// jQuery(".amnt").append(html);
	});
	jQuery("#home-slider").owlCarousel({
		margin: 0,

		navigation : false, // Show next and prev buttons
		autoplay: true,
		autoplayTimeout:10000,
		transitionStyle : "fade",
		animateIn: 'fadeIn', // add this
  animateOut: 'fadeOut', // and this
  autoWidth:true,
  loop: true,
  dots:false,
  nav : false,
});
	jQuery("#about-awards").owlCarousel({

		margin: 10,
		navigation : false, // Show next and prev buttons
		autoplay: true,
		loop: true,
		dots:false,
		nav : false,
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
		dots:false,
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
		dots:false,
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
		navText:["<div class='nav-btn  pre-about'>Pre</div>","<div class='nav-btn next-about'>Next</div>"]
		,
		loop: true,
		dots:false,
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
		dots:false,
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
	jQuery.each( dubai_areas, function( key, value ) {
		var new_tag = '<li>'+ value +'</li>';
		jQuery("#location-list").append(new_tag);
	});
	jQuery("#location-list-m").html('');
	jQuery.each( dubai_areas, function( key, value ) {
		var new_tag = '<li>'+ value +'</li>';
		jQuery("#location-list-m").append(new_tag);
	});


	// Define Selection Controls
	jQuery(document).on('click', '.buy-rent-select', function(){
		var control = jQuery(this).attr('id');
		jQuery(".dropdown-menu").toggle();
		jQuery("#selection").html(jQuery(this).html());
		switch(control){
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
	jQuery(document).on('click', '.buy-rent-select-m', function(){
		var control = jQuery(this).data('idd');
		console.log(control);
		/*jQuery(".dropdown-menu").toggle();	*/
		/*jQuery("#selection").html(jQuery(this).html());*/
		switch(control){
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
function show_year(){
	jQuery("#min_price > option").each(function() {
		this.text = this.text.replace('/year','');
		if(this.value != '')
			this.text = this.text+'/year';
	});
	jQuery("#max_price > option").each(function() {
		this.text = this.text.replace('/year','');
		if(this.value != '')
			this.text = this.text+'/year';
	});

	jQuery("#min_price-m > option").each(function() {
		this.text = this.text.replace('/year','');
		if(this.value != '')
			this.text = this.text+'/year';
	});
	jQuery("#max_price-m > option").each(function() {
		this.text = this.text.replace('/year','');
		if(this.value != '')
			this.text = this.text+'/year';
	});
}
function hide_year(){
	jQuery("#min_price > option").each(function() {
		this.text = this.text.replace('/year','');
	});
	jQuery("#max_price > option").each(function() {
		this.text = this.text.replace('/year','');
	});

	jQuery("#min_price-m > option").each(function() {
		this.text = this.text.replace('/year','');
	});
	jQuery("#max_price-m > option").each(function() {
		this.text = this.text.replace('/year','');
	});
}
jQuery(document).on('click', '.tag', function(){
	var id = jQuery(this).attr('id');
	var text = jQuery("#"+id).html();
	var jid = id.replace('tag-','');
	jQuery('#input_location_'+jid).remove();
	jQuery("#"+id).remove();
})
jQuery("#txtkey").on("click", function(){
	jQuery("#location-list").html('');
	if(history_areas.length >0)
	{
		var new_tag = '<h3>History</h3>';
		jQuery("#location-list").append(new_tag);
		jQuery.each( history_areas, function( key, value ) {
			new_tag = '<li>'+ value +'</li>';
			jQuery("#location-list").append(new_tag);
		});
		jQuery(".location-suggest").show();
		jQuery(".location-suggest").show();
	}
	jQuery("#location-list-m").html('');
	if(history_areas.length >0)
	{
		var new_tag = '<h3>History</h3>';
		jQuery("#location-list-m").append(new_tag);
		jQuery.each( history_areas, function( key, value ) {
			new_tag = '<li>'+ value +'</li>';
			jQuery("#location-list-m").append(new_tag);
		});
		jQuery(".location-suggest").show();
		jQuery(".location-suggest").show();
	}
});


jQuery("#txtkey-m").on("click", function(){
	jQuery("#location-list-m").html('');
	if(history_areas.length >0)
	{
		var new_tag = '<h3>History</h3>';
		jQuery("#location-list-m").append(new_tag);
		jQuery.each( history_areas, function( key, value ) {
			new_tag = '<li>'+ value +'</li>';
			jQuery("#location-list-m").append(new_tag);
		});
		jQuery(".location-suggest").show();
		jQuery(".location-suggest").show();
	}
});


jQuery(document).mouseup(function(e)
{
	var container = jQuery(".location-suggest");

    // if the target of the click isn't the container nor a descendant of the container
    if (!container.is(e.target) && container.has(e.target).length === 0)
    {
    	container.hide();
    }
});
var liSelected;
jQuery(document).on('keyup','#txtkey', function(e){
	var li = $('#location-list > li');
	e.preventDefault();
	if(e.which == 40){
		console.log(liSelected);
		if(liSelected){
			liSelected.removeClass('lg-select');
			next = liSelected.next();
			if(next.length > 0){
				liSelected = next.addClass('lg-select');
				selected = next.text();

			}else{
				liSelected = li.eq(0).addClass('lg-select');
				selected = li.eq(0).text();
			}
		}else{
			liSelected = li.eq(0);
			console.log(liSelected);
			liSelected.addClass('lg-select');
			selected = li.eq(0).text();
		}
	}else if(e.which == 38){
		console.log(liSelected);
		if(liSelected){
			liSelected.removeClass('lg-select');
			next = liSelected.prev();
			if(next.length > 0){
				liSelected = next.addClass('lg-select');
				selected = next.prev();

			}else{
				liSelected = li.eq(0).addClass('lg-select');
				selected = li.eq(0).text();
			}
		}else{
			liSelected = li.eq(0);
			console.log(liSelected);
			liSelected.addClass('lg-select');
			selected = li.eq(0).text();
		}
	}else if(e.key == 'Enter'){
		e.preventDefault();
		var text = liSelected.html();
		var tag = jQuery(".tag").length;
		var tags = jQuery(".tag");
		console.log(text);
		var add = true;
		jQuery.each(tags, function() {
			val = jQuery(this).html().replace(" <i class=\"fa fa-times\" aria-hidden=\"true\"></i>", "");
			console.log("va;"+val);
			if(val.toLowerCase() == text.toLowerCase()){
				add = false;
			}
		});
		if(add){
			var new_tag = '<div class="tag" id="tag-'+(tag+1)+'">'+text+' <i class="fa fa-times" aria-hidden="true"></i></div>';
			jQuery("#search-area-tags").append(new_tag);
			history_areas.push(text);
            var taginc = tag + 1
            var id = "input_location_" + taginc;
            var input_location = "<input type='hidden' name='location[]' value='"+text+"' id='"+id+"'  >";
			jQuery("#frmhomesearch").append(input_location);
			remove_duplicates();
		}
		jQuery('#txtkey').val('');
		jQuery(".location-suggest").hide();
		return false;
	}
	else{
		var text_search = jQuery(this).val().toLowerCase();
		// console.log(dubai_areas);
		// console.log('dubai_areas');
		if(e.key != 'Enter' && e.key != 'Escape' && text_search != ''){
			// console.log(dubai_areas);
			// console.log('dubai_areas');
			var found = jQuery.grep(dubai_areas, function(value, i) {
				value = value.toLowerCase();
				return value.indexOf(text_search) != -1
			});
			jQuery("#location-list").html('');
			jQuery.each( found, function( key, value ) {
				var new_tag = '<li>'+ value +'</li>';
				jQuery("#location-list").append(new_tag);
			});
			jQuery(".location-suggest").show();
			jQuery(".location-suggest").show();
		}
	}
});
jQuery(document).on('keyup','#txtkey-m', function(e){
	var text_search = jQuery(this).val().toLowerCase();
	// console.log(dubai_areas);
	// console.log('dubai_areas');
	if(e.key != 'Enter' && e.key != 'Escape' && text_search != ''){
		// console.log(dubai_areas);
		// console.log('dubai_areas');
		var found = jQuery.grep(dubai_areas, function(value, i) {
			value = value.toLowerCase();
			return value.indexOf(text_search) != -1
		});
		jQuery("#location-list-m").html('');
		jQuery.each( found, function( key, value ) {
			var new_tag = '<li>'+ value +'</li>';
			jQuery("#location-list-m").append(new_tag);
		});
		jQuery(".location-suggest").show();
		jQuery(".location-suggest").show();
	}
});
jQuery("#txtkey").on("keydown", function(e){
	if(e.key == 'Escape')
		jQuery(".location-suggest").hide();
});
jQuery(document).on('click',"#location-list li", function(){
	var text = jQuery(this).html();
	var tag = jQuery(".tag").length;
	var tags = jQuery(".tag");
	// console.log(text);
	var add = true;
	jQuery.each(tags, function() {
		val = jQuery(this).html().replace(" <i class=\"fa fa-times\" aria-hidden=\"true\"></i>", "");
		if(val.toLowerCase() == text.toLowerCase()){
			add = false;
		}
	});
	if(add){
		var new_tag = '<div class="tag" id="tag-'+(tag+1)+'">'+text+' <i class="fa fa-times" aria-hidden="true"></i></div>';
		jQuery("#search-area-tags").append(new_tag);
		history_areas.push(text);
		var id = "input_location_"+(tag+1);
		var input_location = "<input type='hidden' name='location[]' value='"+text+"' id='"+id+"'  >";
		jQuery("#frmhomesearch").append(input_location);
		remove_duplicates();
	}
	jQuery('#txtkey').val('');
	jQuery(".location-suggest").hide();
});

jQuery(document).on('click',"#location-list-m li", function(){
	var text = jQuery(this).html();
	var tag = jQuery(".tag").length;
	var tags = jQuery(".tag");
	console.log(text);
	var add = true;
	jQuery.each(tags, function() {
		val = jQuery(this).html().replace(" <i class=\"fa fa-times\" aria-hidden=\"true\"></i>", "");
		console.log("va;"+val);
		if(val.toLowerCase() == text.toLowerCase()){
			add = false;
		}
	});
	if(add){
		var new_tag = '<div class="tag" id="tag-'+(tag+1)+'">'+text+' <i class="fa fa-times" aria-hidden="true"></i></div>';
		jQuery("#search-area-tags-m").append(new_tag);
		history_areas.push(text);
		var id = "input_location_"+(tag+1);
		var input_location = "<input type='hidden' name='location[]' value='"+text+"' id='"+id+"'  >";
		jQuery("#frmhomesearch-m").append(input_location);
		remove_duplicates();
	}
	jQuery('#txtkey-m').val('');
	jQuery(".location-suggest").hide();
});

function remove_duplicates(){
	var result = [];
	jQuery.each(history_areas, function(i, e) {
		if (jQuery.inArray(e, result) == -1) result.push(e);
	});
	history_areas = result;
}
function min_changed(min,max){
	min_s = jQuery("#"+min);
	max_s = jQuery("#"+max);
	min_value = parseInt(jQuery("#"+min+" option:selected").val());
	jQuery("#"+max+" option").each(function(i){
		this_val = parseInt(jQuery(this).val());
		if(this_val < min_value)
			jQuery(this).hide();
		else
			jQuery(this).show();
		/*alert(jQuery(this).text() + " : " + jQuery(this).val());*/
	});
}

function max_changed(min,max){
	min_s = jQuery("#"+min);
	max_s = jQuery("#"+max);
	max_value = parseInt(jQuery("#"+max+" option:selected").val());
	jQuery("#"+min+" option").each(function(i){
		this_val = parseInt(jQuery(this).val());
		if(this_val > max_value)
			jQuery(this).hide();
		else
			jQuery(this).show();
		/*alert(jQuery(this).text() + " : " + jQuery(this).val());*/
	});
}

jQuery("#reset-search").on("click", function(){
	jQuery("#frmhomesearch")[0].reset();
	jQuery("#search-area-tags").html('');
	var rent = jQuery(".buy-rent-select")[0];
	jQuery(rent).trigger('click');
});

jQuery(document).on('click','.read-more-link', function(){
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
jQuery(document).on('click','.read-less-link', function(){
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

