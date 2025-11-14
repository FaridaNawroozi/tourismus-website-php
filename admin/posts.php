<?php

global $db;
$posts = $db->query( "SELECT * FROM posts ORDER BY id DESC " );
?>

<div class="container">
    <div class="row">
        <div class="col-sm-12">
            <h4 class="dashed-title">پست ها
                <a href="<?php echo base_url(); ?>panel.php" style="float: left;font-size: small;" class="btn btn-warning back">
                    <i class="fa fa-arrow-left"></i>
                </a>
            </h4>
            <a class="btn btn-default" href="<?php echo base_url().'admin/content.php?type=new-post'; ?>">افزودن پست جدید</a>
        </div>
		<?php foreach ( $posts as $post ): ?>
            <div class="col-sm-12">
                <div class="post">
                    <div class="row">
                        <div class="col-sm-9">
                            <h3>
								<?php echo translator( $post['title_fa'], $post['title_en'] ); ?>
                            </h3>
                            <h4 style="color:#ccc">
								<?php echo "دسته بندی: " . $post['type']; ?>
                            </h4>
                            <p>
								<?php echo translator( $post['text_fa'], $post['text_en'] ); ?>
                            </p>
                        </div>
                        <div class="col-sm-3">
							<?php if ( $post['file'] ): ?>
                                <img style="width:100%;"
                                     src="<?php echo base_url() . 'uploads/posts/' . $post['file']; ?>">
							<?php else: ?>
                                <img style="width:100%;" src="<?php echo base_url().'img/default.jpg'; ?>">
                            <?php endif; ?>
                            <a href="edit.php?type=post&id=<?php echo $post['id']; ?> " class="btn btn-info btn-block margin-h">ویرایش</a>
                            <a href="del.php?type=post&id=<?php echo $post['id']; ?> " class="btn btn-danger btn-block margin-h">حذف</a>
                        </div>
                    </div>
                </div>
            </div>
		<?php endforeach; ?>

    </div>
</div>