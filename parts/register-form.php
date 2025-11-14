<div class="center">
    <form class="accounts" method="post" action="">
        <div class="fade-line4"></div>

        <?php
        if(isset($error)){
            echo "<div class='error'>".$error."</div>";
        }
        ?>

        <label><?php echo FULL_NAME; ?></label>
        <input name="name" placeholder="<?php echo FULL_NAME_TEXT; ?>" type="name">

        <label><?php echo EMAIL; ?></label>
        <input name="email" placeholder="<?php echo EMAIL_TEXT; ?>" type="email">

        <label><?php echo PASSWORD; ?>?</label>
        <input name="password" placeholder="<?php echo PASSWORD_TEXT; ?>" type="password">

        <label><?php echo PASSWORD_CONFIRM; ?></label>
        <input name="password2" placeholder="<?php echo CONFIRM_PASSWORD_TEXT; ?>" type="password">

        <input type="submit" value="<?php echo REGISTER; ?>">



    </form>
</div>