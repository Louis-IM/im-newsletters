(function($) {
	$('.owl-carousel.news-carousel').owlCarousel({
		'items':1,
		nav:true,
		margin: 30,
		dots:false,
		navText:['&larr;','&rarr;'],
		responsive:{				
			768:{
				items:3
			},
		}
	});
})( jQuery );