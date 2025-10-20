<?php get_header(); 
$term = get_the_terms($post,'newsletter-type');
$postID = $post->ID;
$main_term = $term[0];?>
<div id="newsletterPage" class="newsletterPage">
		<div class="newsletterNavigation">
		<div class="container">
			<div class="row">
				<div class="col-md-6 navItem">
					<?php the_field('newsletter_title');?>
				</div>
				<div class="col-md-6 text-md-end navItem">
					<?php the_time('j F Y');?>
				</div>
			</div>
		</div>
	</div>	
	<?php while ( have_posts() ) :
				the_post();?>
	<div class="newsletterIntro">
		<div class="container">			
				<div class="row">
					<!-- page title -->
					<?php if(has_post_thumbnail()):?>
					<div class="col-lg-4">
						<div class="postThumb">
							<?php the_post_thumbnail('large'); ?>
						</div>
					</div>
					<?php endif;?>
					<!-- main content -->
					<div class="col">
						<div class="body-text">
							<?php the_title('<h1>','</h1>');?>
							<div class="row">
								<div class="col-md">
									<?php the_content(); ?>
								</div>
							</div>
						</div>
					</div>
					<?php 
					if ( ! post_password_required() ) {?>
					<?php //get_template_part('dynamic-content'); 
					the_dynamic_content('column_content',null,null,null,true);
					}?>
				</div>
			<div class="dividera"></div>
		</div>
	</div>
	<?php the_dynamic_content('newsletter_content','newsletter');?>
		<?php 
			endwhile; // End of the loop.?>
	<?php if($main_term){?>
	<div class="newsletterArchive">		
		<div class="container">
		<h2>Newsletter Archives</h2>
		<div class="row">
		<?php $archive_posts = get_posts(array('posts_per_page'=>-1,'post_type'=>'newsletter','tax_query' => array(
		array(
			'taxonomy' => $main_term->taxonomy,
			'field'    => 'id',
			'terms'    => $main_term->term_id
		)
	)));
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
	</div>
	<?php }?>
</div>
<?php get_footer(); ?>