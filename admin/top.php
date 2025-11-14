<!---------------header top------------------------------------------------>
<div class="headerTop">
    <div class="center">
        <ul>
            <li><a class="active"
                   href="<?php echo base_url() . 'lang.php?lang=en&redirect=' . $_SERVER['REQUEST_URI']; ?>">En<img
                            class="img" src="<?php echo base_url(); ?>img/uk-flag.png" width="20"></a></li>
            <li><a href="<?php echo base_url() . 'lang.php?lang=fa&redirect=' . $_SERVER['REQUEST_URI']; ?>">Fa<img
                            class="img" src="<?php echo base_url(); ?>img/af.png" width="20"></a></li>
            <li>
                <a href="<?php echo base_url() . 'panel.php'; ?>"><?php echo WELCOME_TO_PANEL; ?>
                    <i class="fas fa-user-alt"></i>
                </a>
            </li>
            <li>
                <a href="<?php echo base_url(); ?>">
                    <i class="fas fa-home"></i>
                </a>
            </li>
            <li>
                <a href="<?php echo base_url() . 'admin/change.php'; ?>"><?php echo CHANGE_PASS; ?>
                    <i class="fas fa-key"></i>
                </a></li>

            <li>
                <a href="<?php echo base_url() . 'logout.php'; ?>"><?php echo EXIT_TITLE; ?>
                    <i class="fas fa-sign-in-alt"></i>
                </a>
            </li>
        </ul>
    </div>
</div>
<!------end header top-------->