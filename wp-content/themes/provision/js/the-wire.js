$(document).ready(function(){

	"use strict";
	
	// social feed remove instagram icon and replace with post content
	var instagramContent	= jQuery('.slicker-instagram-placeholder.fts-instagram-wrapper a');
	var instagramDate			= jQuery('.slicker-instagram-placeholder .slicker-date');
	

	setTimeout(function(){
		var embeddedTweets = jQuery('.twitter-tweet.twitter-tweet-rendered');
		embeddedTweets.hide().remove();
	}, 5000);

	jQuery.each(instagramContent, function(index, item) {
		console.log(instagramContent);
		var content = jQuery(item).attr('title');
		jQuery(item).text(content)
		.attr('style', 'padding:1.5rem;font-size: 13px;color:white;line-height: 1.5;height: 90%;width: 80%;text-decoration:none;font-family:"lato";margin: 30px 0 0 15px;text-align: left;');
	});

});
