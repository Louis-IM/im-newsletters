
<div class="container">
	<?php if(get_sub_field('section_title')){
		echo '<h2>'.get_sub_field('section_title').'</h2>';
	}?>
<?php if(have_rows('link_block')){?>	
<div class="row excerptLinks justify-content-center">
	<?php while(have_rows('link_block')){ the_row();
	$link = get_sub_field('link');
	$image = get_sub_field('image')?>
	<div class="col-md-3 col-lg-2">
		<div class="excerptLink">
			<?php if($image){
				echo '<a href="'.$link['url'].'" target="'.$link['target'].'"><div class="excerptLinkImg">'.wp_get_attachment_image($image['id'],'large').'</div></a>';
			}?>
			<div class="excerptLinkTxt">
				<?php if(get_sub_field('title')){?><div class="h4"><?php the_sub_field('title');?></div><?php }?>
				<?php the_sub_field('excerpt');?>
				<?php if($link){
					echo '<a href="'.$link['url'].'" target="'.$link['target'].'">Read More</a>';
				}?>
			</div>
		</div>		
	</div>
	<?php }?>
</div>
<?php }?>
</div>