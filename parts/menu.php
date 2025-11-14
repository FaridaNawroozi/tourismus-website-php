<div class="menu">
    <div class="center">
        <ul>
            <li><a href="<?php echo base_url(); ?>"><?php echo HOME; ?></a></li>
            <li><a href=""><?php echo MEET_CITIES; ?></a>
                <ul class="submenu">
					<?php
					global $db;
					$cities = $db->query( "SELECT * FROM posts where type = 'city'" );
					foreach ( $cities as $c ):
						?>
                        <li>
                            <a href="<?php echo base_url() . 'single.php?id=' . $c['id']; ?>"><?php echo translator( $c['title_fa'], $c['title_en'] ); ?></a>
                        </li>
					<?php endforeach; ?>
                </ul>
            </li>
            <li><a href=""><?php echo TOURIST_ATTRACTIONS; ?></a>
                <ul class="submenu">
					<?php
					global $db;
					$cities2 = get_cities( translator( 'fa', 'en' ) );
					foreach ( $cities2 as $c2 ):
						?>
                        <li>
                            <a href="<?php echo base_url() . 'category.php?city=' . $c2['id']; ?>"><?php echo $c2['name']; ?></a>
                        </li>
					<?php endforeach; ?>
                </ul>
            </li>
            <li><a href="<?php echo base_url() . 'single.php?id=2' ?>"><?php echo ABOUTUS; ?></a></li>
            <li><a href="<?php echo base_url() . 'single.php?id=3' ?>"><?php echo CONTACTUS; ?></a></li>
        </ul>
        <a href="#" class="menu-btn" status="0">
            <i class="fas fa-bars"></i>
        </a>
        <a class="logo" href="<?php echo base_url(); ?>">
            <img class="logo-pic" src="img/tourism_logo_design.png" width="150">
        </a>
    </div>
</div>