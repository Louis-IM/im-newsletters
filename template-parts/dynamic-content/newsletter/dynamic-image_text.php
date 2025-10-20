<div class="container">
	<div class="row g-4">
	<?php if(get_sub_field('image')){
		$image = get_sub_field('image');
		$position = get_sub_field('image_position');
		$imagecol = '';
		if($position == 'right'){
			$imagecol = 'order-md-3';
		} else {
			$imagecol = 'order-md-1';
		}?>
		<div class="col-md-3 <?php echo $imagecol;?>">
			<a href="<?php echo $image['sizes']['large'];?>" data-fancybox>
				<?php echo wp_get_attachment_image($image['id'],'large-thumbnail');?>
			</a>
		</div>
	<?php }?>
	<div class="col-md-9 order-2">
		<?php if(get_sub_field('text')):?>
			<div class="row column-text body-text">
				<div class="col-md">
					<?php the_sub_field('text') ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
	</div>
</div>