<div class="container">
	<?php 
	$newsYear = get_the_date('Y');
	$newsMonth = get_the_date('m');
	$newsDay = get_the_date('d');
	$featured_news = array();
	$offset = 0;
	$num = 6;
	if(get_sub_field('featured_news')){
		$featured_news = get_sub_field('featured_news');
		$offset = count($featured_news);
		$num = $num - $offset;
	}
	$date_query = array('before'=>array(
		'year'=>$newsYear,		
		'month'=>$newsMonth,		
		'day'=>$newsDay,		
	));
	//print_r($date_query);
	$args = array('posts_per_page'=>$num);
	$args['date_query'] = $date_query;
	$news = get_posts($args);
	$fullnews = array_merge($featured_news,$news);
	if($fullnews){?>
		<?php if(get_sub_field('section_title')){
			echo '<h2>'.get_sub_field('section_title').'</h2>';
		} else {
			echo '<h2>News</h2>';
		}?>
		<div class="owl-carousel news-carousel">
			<?php foreach($fullnews as $post){
				setup_postdata($post);?>
					<div class="newsItem">
						<a href="<?php echo the_permalink() ?>">
						<div class="featuredImg">							
							<?php if(has_post_thumbnail()) { the_post_thumbnail('large-thumbnail') ;} else { echo('<img src="'.get_template_directory_uri().'/images/icon.png"/>') ;}?>
						</div>
						<?php the_title('<h3 class="newstitle">','</h3>');?>							
						</a>
						<p class="date"><a href="<?php echo the_permalink() ?>"><span><?php the_time('D jS F Y');?></span></a></p>
						<div class="newsExcerpt"><?php html5wp_excerpt(30) ?></div>
						<p ><a href="<?php echo the_permalink() ?>" class="button">
							Read More
						</a></p>
					</div>	
			<?php }?>
		</div>
	<?php wp_reset_postdata();
	}?>
</div>