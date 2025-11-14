<?php
global $db;
$post = $db->single( "SELECT * FROM posts WHERE id='$id'" );
?>
<div class="center">
    <div class="title">
		<?php
		if ( get_lang() == 'fa' ) {
			echo "<strong>عنوان مطلب: </strong>" . $post['title_fa'];
		} else if ( get_lang() == 'en' ) {
			echo "<strong>Post title: </strong>" . $post['title_en'];
		}
		?>
    </div>
    <div class="slider" style="margin-top:15px">
        <ul class="rslides">
			<?php
			$res = get_post_files( $id);
			if ( $res ) {
					?>
                    <li>
                        <img src="<?php echo base_url() . 'uploads/posts/' . $res['file']; ?>">
                    </li>
				<?php
			} else {
				?>
                <li>
                    <img src="<?php echo base_url() . 'img/default.jpg'; ?>">
                </li>
				<?php
			}
			?>
        </ul>
    </div>

    <div class="post-content">
        <a class="like-post" status="<?php if (isset($_COOKIE['likes-'.$id])){echo 1;}else{echo 0;} ?>" id="<?php echo $id; ?>" href="#"><i class="fas fa-thumbs-up"></i>
            <span>
                <?php echo get_likes($id); ?>
            </span>
        </a>
		<?php
		if ( get_lang() == 'fa' ) {
			echo "<h5 style='color:gray'>تاریخ انتشار: ".substr($post['create_date'],1,10)."</h5><div><span style='direction:ltr !important'>" . $post['text_fa'] . "</span></div>";

		} else if ( get_lang() == 'en' ) {
			echo "<h5 style='color:gray'>Publish date: ".substr($post['create_date'],1,10)."</h5><div><span style='direction:ltr !important'>" . $post['text_en'] . "</span></div>";

		}
		?>
    </div>
</div>