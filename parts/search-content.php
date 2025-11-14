<?php
$type     = $_GET['type'];
$district = $_GET['district'];
$province = $_GET['province'];
?>
<!--------post----------------------------------------------------------------------------->
<div class="main-content">
    <div class="center">
        <div class="dashed-title">
			<?php echo SEARCH_FOR; ?>
			<?php
			if ( $type == 1 ) {
				echo "<span>" . translator( 'اماکن گردشگری', 'Torest Places' ) . "</span>";
			} else if ( $type == 2 ) {
				echo "<span>" . translator( 'هتل ها', 'Hotels' ) . "</span>";
			} else {
				echo "<span>" . translator( 'شهرها', 'Cities' ) . "</span>";
			}

			global $db;
			$location = $db->single( "SELECT city.city_fa,city.city_en,district.district_fa,district.district_en FROM city LEFT OUTER JOIN district ON city.id = district.city WHERE city.id='$province' AND district.id ='$district' " );
			echo translator( " در " . $location['city_fa'] . " - " . $location['district_fa'], " at " . $location['city_en'] . " - " . $location['district_en'] );
			?>
        </div>
        <div class="container-fluid">
            <div class="row">
				<?php
				global $db;

				if ( $type == 1 ) {
					$last = $db->query( "SELECT * FROM posts WHERE type ='area' AND district = '$district'" );
				} else if ( $type == 2 ) {
					$last = $db->query( "SELECT * FROM hotels WHERE district = '$district'" );
				} else {
					$last = $db->query( "SELECT * FROM posts WHERE type ='city' AND district = '$district'" );
				}


				if ( $last ) {
					foreach ( $last as $post ):
						?>
                        <div class="col-sm-3">

                            <div class="post">
								<?php if ( $type == 2 ):
									$pics = get_files( $post['id'],'hotel'); ?>
                                        <img src="<?php echo base_url() . 'uploads/hotels/' . $pics[0]['name']; ?>"
                                             width="100%"
                                             height="140" class="img-responsive">
										<?php
								else: ?>
                                    <img src="<?php echo base_url() . 'uploads/posts/' . $post['file']; ?>" width="100%"
                                         height="140" class="img-responsive">
								<?php endif; ?>
                                <p>
									<?php
									echo translator( $post['title_fa'], $post['title_en'] );
									?>
                                </p>
                                <a href="<?php echo base_url() . 'single.php?id=' . $post['id']; ?>">
									<?php echo translator( 'ادامه مطلب', 'read more' ); ?>
                                </a>
                            </div>
                        </div>
						<?php
					endforeach;
				} else {
					echo "<h4 class='text-center margin-h'>نتیجه ای یافت نشد</h4>";
				}

				?>
            </div>
        </div>
    </div>
</div>
<!----------------------------------------------------------------->