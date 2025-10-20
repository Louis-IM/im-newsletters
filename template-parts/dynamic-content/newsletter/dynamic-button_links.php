<div class="container <?php if(get_sub_field('intro_text')){echo 'buttonLinkHasContent';}?>">
	<?php if(get_sub_field('intro_text')){
		echo '<div class="text">'.get_sub_field('intro_text').'</div>';
	}?>
	<?php if(have_rows('links')):?>
	<div class="row justify-content-center">
		<?php while(have_rows('links')): the_row();
		$link = get_sub_field('link');
		if($link){?>
		<div class="col-auto">
			<a href="<?php echo $link['url'];?>" class="button" target="<?php echo $link['target'];?>"><?php echo $link['title'];?></a>
		</div>
		<?php }
		endwhile;?>
	</div>
	<?php endif;?>
</div>