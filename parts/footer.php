<!---------------------footer------------------>
<div class="footer">
    <div class="center">
        <div class="contact-us">
            <p style="font-size: larger"><strong><?php echo CONTACT_US; ?></strong></p>
            <div class="addres">
				<?php echo translator( get_setting( 'address_fa', 'fa' ), get_setting( 'address_en', 'en' ) ); ?>
                <br>
                <?php echo PHONE; ?>
				<?php echo translator( get_setting( 'phone', 'fa' ), get_setting( 'phone', 'en' ) ); ?>
                <br>
                <?php echo EMAIL; ?>
				<?php echo translator( get_setting( 'email', 'fa' ), get_setting( 'email', 'en' ) ); ?>
            </div>
            <ul>
                <li><a href="<?php echo get_setting('facebook','fa'); ?>"><i class="fa fa-facebook-square"></i></a></li>
                <li><a href="<?php echo get_setting('twitter','fa'); ?>"><i class="fa fa-twitter-square"></i></a></li>
                <li><a href="<?php echo get_setting('instagram','fa'); ?>"><i class="fa fa-instagram"></i></a></li>
                <li><a href="<?php echo get_setting('telegram','fa'); ?>"><i class="fa fa-telegram"></i></a></li>
            </ul>
        </div>
    </div>
</div>