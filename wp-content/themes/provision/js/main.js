$(document).ready(function(){

	"use strict";

	// jQuery flexslider carousel
	$('#main .projects').flexslider({
		animation: 'slide',
		directionNav: false,
		animationLoop: false,
		slideshow: false,
		start: function(slider){ $(slider).removeClass('loading'); }
	});

	// jQuery placeholder for IE
	$("input, textarea").placeholder();

	// prettyPhoto for image gallery modal popup
	$("a[data-rel^='prettyPhoto']").prettyPhoto({
		social_tools: false,
		hook: 'data-rel'
	});

	// jQuery tooltips
	$('#header .social li a, #footer .social li a').tooltip({placement: 'bottom'});

	// jQuery figure hover effect
	$('figure.figure-hover').hover(
		function() { $(this).children("a").children("div").fadeIn(200); },
		function() { $(this).children("a").children("div").fadeOut(200); }
	);

	// Subscribe form process function
	$("#subscribe-form").submit(function() {
		var submitData	= $(this).serialize();
		var $email		= $(this).find("input[name='email']");
		var $name		= $(this).find("input[name='name']");
		var $submit		= $(this).find("input[name='submit']");
		var output		= '';

		$email.attr('disabled','disabled');
		$name.attr('disabled','disabled');
		$submit.attr('disabled','disabled');

		$.ajax({ // Send an offer process with AJAX
			type: "POST",
			url: "subscribe.php",
			data: submitData + "&action=add",
			dataType: "html",
			success: function(msg){
				if(parseInt(msg, 0) !== 0) {
					var msg_split = msg.split("|");
					if(msg_split[0] === "success") {
						$email.val('').removeAttr('disabled');
						$name.val('').removeAttr('disabled');
						$submit.removeAttr('disabled');
						output	+= '<div class="submit-status submit-status-success">' + msg_split[1] + '</div>';
						$("body").prepend(output).find(".submit-status").hide().slideDown().delay(4000).slideUp(function() { $(this).remove(); });
					} else {
						$email.removeAttr('disabled');
						$name.removeAttr('disabled');
						$submit.removeAttr('disabled');
						output	+= '<div class="submit-status submit-status-error">' + msg_split[1] + '</div>';
						$("body").prepend(output).find(".submit-status").hide().slideDown().delay(4000).slideUp(function() { $(this).remove(); });
					}
				}
			}
		});
		return false;
	});

	/* Back to top scroll */
	$(window).scroll(function(){
		var $scrollup = $('.scrollup');
		if ($(this).scrollTop() > 100) { $scrollup.slideDown(); }
		else { $scrollup.slideUp(); }
	});

	$('.scrollup').click(function(){
		$("html, body").stop().animate({ scrollTop: 0 }, 2000, 'easeInOutExpo');
		return false;
	});
	/* End Back to top scroll */

	// Customizer
	$("#customize h5").click(function() {
		$("#customize .wrapper").slideToggle();
	});

	$("#customize .colors a").click(function(e) {
		var $color = $(this).attr('class');
		$('head').append('<link rel="stylesheet" type="text/css" href="css/customizer/'+ $color +'/color.css">');
		$('.subscribe-form .btn').attr('class', 'btn btn-medium btn-' + $color);
		e.preventDefault();
	});

});