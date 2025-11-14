<div class="hotel">
    <div class="center">
        <div class="fade-line2"></div>
        <div class="container-fluid">
            <div class="row">
                <div class="main-carousel">

					<?php
					global $db;
					$h       = $db->query( "SELECT * FROM hotels LIMIT 4" );
					foreach ( $h as $htl ):
						$id = $htl['id'];
						$pic = $db->single( "SELECT name FROM files WHERE type = 'hotel' AND type_id = '$id'" );
						?>
                        <div class="col-sm-4 carousel-cell">
                            <div class="post post-color">
                                <img src="<?php echo base_url() . 'uploads/hotels/' . $pic['name']; ?>" width="100%"
                                     height="140" class="img-responsive">
                                <p><?php echo translator( $htl['title_fa'], $htl['title_en'] ); ?></p>
                                <a href="<?php echo base_url() . 'hotel.php?id=' . $htl['id']; ?>"><?php echo READ_MORE; ?></a>
                            </div>
                        </div>

						<?php
					endforeach;
					?>
                </div>
            </div>
        </div>
    </div>
</div>