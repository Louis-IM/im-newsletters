<div class="container">
	<?php if(have_rows('featured_events')){?>
		<h2>Events</h2>
		<div class="row newsletterEvents">
			<?php while(have_rows('featured_events')){ the_row();
			$image = get_sub_field('image');
			$link = get_sub_field('link');?>
				<div class="col-md-4">
					<div class="eventsItem">
						<a href="<?php echo $link['url'] ?>">
							<?php echo wp_get_attachment_image($image['id'],'large-thumbnail');?>				
						</a>					
					</div>
				</div>			
			<?php }?>
		</div>
	<?php }
	if(have_rows('button_links')){?>
	<div class="row justify-content-center eventsButtons">
		<?php while(have_rows('button_links')){ the_row();
			$link = get_sub_field('button');
			if($link){?>
			<div class="col-auto">
				<a href="<?php echo $link['url'];?>" class="button" target="<?php echo $link['target'];?>"><?php echo $link['title'];?></a>
			</div>
			<?php }
		}?>
	</div>
	<?php }?>
</div>