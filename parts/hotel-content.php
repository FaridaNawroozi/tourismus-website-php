<?php
global $db;
$hotel = $db->single( "SELECT * FROM hotels WHERE id='$id'" );
//print_r($hotel);
?>
<div class="center">
    <div class="title">
		<?php
		if ( get_lang() == 'fa' ) {
			echo "<strong>نام هتل: </strong>" . $hotel['title_fa'];
		} else if ( get_lang() == 'en' ) {
			echo "<strong>Hotel Name: </strong>" . $hotel['title_en'];
		}
		?>
    </div>
    <div class="slider" style="margin-top:15px">
        <ul class="rslides hotel-single">
			<?php
			$res = get_files( $id , 'hotel' );
			foreach ( $res as $item ):
				?>
                <li>
                    <img src="<?php echo base_url() . 'uploads/hotels/' . $item['name']; ?>">
                </li>
			<?php endforeach; ?>
        </ul>
    </div>

    <div class="hotel-info">
		<?php
		if ( get_lang() == 'fa' ) {
			echo "<div><label><strong>شماره تماس: </strong></label><span style='direction:ltr !important'>" . $hotel['phone'] . "</span></div>";
			echo "<div><label><strong>آدرس: </strong></label>" . $hotel['address_fa'] . "</div>";
			echo "<div><label><strong>وب سایت: </strong></label>" . $hotel['email'] . "</div>";

		} else if ( get_lang() == 'en' ) {
			echo "<div><label><strong>Phone Number: </strong></label>" . $hotel['phone'] . "</div>";
			echo "<div><label><strong>Address: </strong></label>" . $hotel['address_en'] . "</div>";
			echo "<div><label><strong>Website: </strong></label>" . $hotel['email'] . "</div>";
		}
		?>
    </div>
</div>