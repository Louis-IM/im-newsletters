<div class="container">
	<?php if(get_sub_field('title')){
		echo '<h2>'.get_sub_field('title').'</h2>';
	}?>
	<?php if(have_rows('image_blocks')){?>
		<div class="row">
		<?php while(have_rows('image_blocks')){ the_row();
		$image = get_sub_field('image');
		$link = get_sub_field('link');
		echo '<div class="col-md-4 linkBox">';
		if($image){
			if($link){
				echo '<a href="'.$link['url'].'" target="'.$link['target'].'">';
			}
			echo '<div class="linkboxImg">'.wp_get_attachment_image($image['id'],'large-thumbanil').'</div>';
			if($link){
				echo '</a>';
			}
		}
		if( get_sub_field('documents')){
			$docs = get_sub_field('documents'); 
			echo '<div class="row documents">';
			$i=1; foreach( $docs as $doc ):
			$document = $doc['file'];?>
			<div class="col-6">
				<a class="document-link readmore" href="<?php echo $document['link'] ?>" target="_blank">
					<?php echo $document['title'] ; ?>
				</a>
			</div>
			<?php $i++; endforeach;
			echo '</div>';
		}
		?>
		
		<?php 
		echo '</div>';
		}?>
		</div>
	<?php }?>
</div>