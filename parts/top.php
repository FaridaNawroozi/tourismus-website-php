<!---------------header top------------------------------------------------>
<div class="headerTop">
    <div class="center">
        <ul>
            <li><a class="active"
                   href="<?php echo base_url() . 'lang.php?lang=en&redirect=' . $_SERVER['REQUEST_URI']; ?>">En<img
                            class="img" src="img/uk-flag.png" width="20"></a></li>
            <li><a href="<?php echo base_url() . 'lang.php?lang=fa&redirect=' . $_SERVER['REQUEST_URI']; ?>">Fa<img
                            class="img" src="img/af.png" width="20"></a></li>
			<?php if ( ! is_login() ): ?>
                <li><a href="<?php echo base_url() . 'login.php'; ?>"><?php echo LOGIN; ?>
                        <i class="fas fa-sign-in-alt"></i>
                    </a></li>
                <li><a href="<?php echo base_url() . 'register.php'; ?>"><?php echo REGISTER; ?>
                        <i class="fas fa-user-alt"></i>
                    </a></li>
			<?php else: ?>
                <li>
                    <a href="<?php echo base_url() . 'panel.php'; ?>"><?php echo PANEL_TITLE; ?>
                        <i class="fas fa-user-alt"></i>
                    </a>
                </li>

                <li><a href="<?php echo base_url() . 'logout.php'; ?>"><?php echo EXIT_TITLE; ?>
                        <i class="fas fa-sign-in-alt"></i>
                    </a></li>
			<?php endif; ?>
        </ul>
<!--        <a href="#">-->
<!--            <form action="--><?php //echo base_url() . 'search.php'; ?><!--">-->
<!--                <input type="search" placeholder="--><?php //echo SEARCH; ?><!--" name="search">-->
<!--                <button type="submit"><i class="fa fa-search"></i></button>-->
<!--            </form>-->
<!--        </a>-->
    </div>
</div>
<!------end header top-------->