<div class="container">
	<div class="row">
		<div>
			<h4 class="col-sm-12 dashed-title">
				<?php echo CONTENT; ?>
			</h4>
			<div class="col-sm-6">
				<a href="<?php echo base_url().'admin/content.php?type=posts'; ?>" class="admin-link"><?php echo POSTS; ?></a>
			</div>

			<div class="col-sm-6">
				<a href="<?php echo base_url().'admin/content.php?type=hotels'; ?>" class="admin-link"><?php echo HOTELS; ?></a>
			</div>

            <div class="col-sm-6">
                <a href="<?php echo base_url().'admin/content.php?type=cities'; ?>" class="admin-link"><?php echo translator('افزودن استان ها و شهرستانها','add provinces and districts'); ?></a>
            </div>
		</div>
	</div>

	<div class="row">
		<div>
			<h4 class="col-sm-12 dashed-title">
				<?php echo SETTINGS; ?>
			</h4>
			<div class="col-sm-6">
				<a href="<?php echo base_url().'admin/strings.php?type=contact'; ?>" class="admin-link"><?php echo CONTACT_INFO; ?></a>
			</div>
			<div class="col-sm-6">
				<a href="<?php echo base_url().'admin/strings.php?type=copyright'; ?>" class="admin-link"><?php echo COPYRIGHT_TITLE; ?></a>
			</div>
		</div>
	</div>

    <div class="row">
        <div>
            <h4 class="col-sm-12 dashed-title">
				<?php echo 'تنظیمات کاربران'; ?>
            </h4>
            <div class="col-sm-6">
                <a href="<?php echo base_url().'admin/users.php?type=add'; ?>" class="admin-link"><?php echo ADD_USER; ?></a>
            </div>
            <div class="col-sm-6">
                <a href="<?php echo base_url().'admin/users.php?type=list'; ?>" class="admin-link"><?php echo LIST_USER; ?></a>
            </div>
        </div>
    </div>

</div>