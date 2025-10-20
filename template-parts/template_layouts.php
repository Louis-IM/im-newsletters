<?php function im_newsletter_archive_listing($main_term = false){
	if($main_term != false){
		$archive_posts = get_posts(array('posts_per_page'=>-1,'post_type'=>'im-newsletter','tax_query' => array(
			array(
				'taxonomy' => 'im-newsletter-type',
				'field'    => 'id',
				'terms'    => $main_term
			)
		)));
		return $archive_posts;
	}	
}
function im_newsletter_archives($main_term = false){
	if($main_term != false){?>
			<div class="newsletterArchive">		
				<h2>Newsletter Archives</h2>
				<?php $archive_posts = im_newsletter_archive_listing($main_term);
				if($archive_posts){?>
				<div class="row">
				<?php 
				foreach($archive_posts as $achive_post){
					//print_r($achive_post);
					echo '<div class="col-lg-4 archiveItem">';
					$title = $achive_post->post_title;
					if(get_field('newsletter_title',$achive_post->ID)){
						$title = get_field('newsletter_title',$achive_post->ID);
					}
					if($achive_post->ID == $postID){
						echo '<span class="current">'.$title.'</span>';
					} else {
					echo '<a href="'.get_the_permalink($achive_post->ID).'">'.$title.'</a>';
					}
					echo '</div>';
				}?>		
				</div>
				<?php }?>
			</div>
		<?php 
	}
}