<?php

$sql = "SELECT *,posts.id as post_id FROM posts LEFT OUTER JOIN district ON district.id = posts.district WHERE district.city = '$city'";
global $db;
$result = $db->query( $sql );
?>
<div class="container">
    <div class="row">
        <div class="col-sm-12">
            <h4 class="dashed-title">
                <span>جاذبه های گردشگری شهر </span>
                <span><?php echo get_city_name( $city ); ?></span>
            </h4>
        </div>
        <div class="content col-sm-12">
            <div class="row">
				<?php if ( $result ):
					foreach ( $result as $res ):
						?>
                        <div class="col-sm-4">
                            <a href="<?php echo base_url().'single.php?id='.$res['post_id']; ?>">
                                <div class="post" style="height:240px;overflow: hidden">
                                    <img style="height:auto" src="<?php if ( $res['file'] ) {
										echo base_url() . "uploads/posts/" . $res['file'];
									} else {
										echo base_url() . "img/default.jpg";
									}
									?>">
                                    <span><?php echo translator($res['title_fa'],$res['title_en']); ?></span>
                                </div>
                            </a>
                        </div>
					<?php endforeach;
				else: ?>
                    <div class="text-center margin-h">محتوایی یافت نشد</div>
				<?php endif; ?>
            </div>
        </div>
    </div>
</div>

