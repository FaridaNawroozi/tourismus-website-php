<!--------post----------------------------------------------------------------------------->
<div class="main-content">
    <div class="center">
        <div class="fade-line"></div>
        <div class="container-fluid">
            <div class="row">
				<?php
				global $db;
				$last = $db->query( "SELECT * FROM posts WHERE `type`='city' order by id desc limit 4" );
				if($last){
				foreach ( $last as $post ):
					?>
                    <div class="col-sm-3">

                        <div class="post">
                            <img src="<?php echo base_url() . 'uploads/posts/' . $post['file']; ?>" width="100%"
                                 height="140" class="img-responsive">
                            <p>
								<?php
								echo translator( $post['title_fa'], $post['title_en'] );
								?>
                            </p>
                            <p>
								<?php
								//                                    echo translator(substr($post['text_fa'],0,20),substr($post['text_en'],0,20));

								?>
                            </p>
                            <a href="<?php echo base_url() . 'single.php?id=' . $post['id']; ?>">
								<?php echo READ_MORE; ?>
                            </a>
                        </div>
                    </div>
					<?php
				endforeach;
				}else{
					echo "<h4 class='text-center'>مطلبی یافت نشد</h4>";
                }
				?>
            </div>
        </div>
    </div>
</div>
<!----------------------------------------------------------------->


<div class="main-content">
    <div class="center">
        <div class="fade-line5"></div>
        <div class="container-fluid">
            <div class="row">
				<?php
				global $db;
				$last = $db->query( "SELECT * FROM posts WHERE `type` = 'area' order by id desc limit 4 " );
				if ($last){
				foreach ( $last as $post ):
					?>
                    <div class="col-sm-3">

                        <div class="post">
                            <img src="<?php echo base_url() . 'uploads/posts/' . $post['file']; ?>" width="100%"
                                 height="140" class="img-responsive">
                            <p>
								<?php
								echo translator( $post['title_fa'], $post['title_en'] );
								?>
                            </p>
                            <p>
								<?php
								//                                    echo translator(substr($post['text_fa'],0,20),substr($post['text_en'],0,20));

								?>
                            </p>
                            <a href="<?php echo base_url() . 'single.php?id=' . $post['id']; ?>">
								<?php echo READ_MORE; ?>
                            </a>
                        </div>
                    </div>
					<?php
				endforeach;
				}else{
				    echo "<h4 class='text-center'>مطلبی یافت نشد</h4>";
                }
				?>


            </div>
        </div>
    </div>
</div>