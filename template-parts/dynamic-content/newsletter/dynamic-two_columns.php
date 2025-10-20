<div class="container">
	<?php if(get_sub_field('section_title')){
		echo '<h2>'.get_sub_field('section_title').'</h2>';
	}?>
	<div class="row columnrow">
		
		<div class="col-md-6">			
			<?php echo get_sub_field('column_one') ?>
		</div>

		<div class="col-md-6 col2" >
		<?php echo get_sub_field('column_two') ?>
		</div>

	</div>
	
</div>