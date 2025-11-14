<?php
global $db;
$hotels = $db->query( "SELECT * FROM hotels" );
?>

<div class="container">
	<div class="row">
		<div class="col-sm-12">
			<h4 class="dashed-title">هتل ها
				<a href="<?php echo base_url(); ?>panel.php" style="float: left;font-size: small;" class="btn btn-warning back">
					<i class="fa fa-arrow-left"></i>
				</a>
			</h4>
            <a class="btn btn-default" href="<?php echo base_url().'admin/content.php?type=new-hotel'; ?>">افزودن هتل جدید</a>

        </div>

        <?php foreach ( $hotels as $hotel ): ?>
			<div class="col-sm-12">
				<div class="post">
					<div class="row">
						<div class="col-sm-9">
							<h3>
								<?php echo translator( $hotel['title_fa'], $hotel['title_en'] ); ?>
							</h3>
							<h4 style="color:#ccc">
<!--								--><?php //echo "دسته بندی: " . $hotel['type']; ?>
							</h4>
							<p>
								<?php echo translator( $hotel['text_fa'], $hotel['text_en'] ); ?>
							</p>
						</div>
						<div class="col-sm-3">
                            <ul class="rslides panel-hotel">
								<?php
								$res = get_files( $hotel['id'] , 'hotel' );
								foreach ( $res as $item ):
									?>
                                    <li>
                                        <img src="<?php echo base_url() . 'uploads/hotels/' . $item['name']; ?>">
                                    </li>
								<?php endforeach; ?>
                            </ul>
							<a href="<?php echo base_url().'admin/edit.php?type=hotel&id='.$hotel['id']; ?>" class="btn btn-info btn-block margin-h">ویرایش</a>
							<a href="<?php echo base_url().'admin/del.php?type=hotel&id='.$hotel['id']; ?>" class="btn btn-danger btn-block margin-h">حذف</a>
						</div>
					</div>
				</div>
			</div>
		<?php endforeach; ?>

	</div>
</div>