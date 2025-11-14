<div class="center">
    <form class="accounts" method="post" action="">
        <div class="fade-line3"></div>
        <?php
        if(isset($error)){
            echo "<div class='error'>".$error."</div>";
        }
        ?>
        <label><?php echo EMAIL; ?></label>
        <input name="email" placeholder="<?php echo ENTER_EMAIL; ?>" type="email">

        <label><?php echo PASSWORD; ?></label>
        <input name="password" placeholder="<?php echo ENTER_PASSWORD; ?>" type="password">

        <input type="submit" value="<?php echo LOGIN; ?>">

    </form>
</div>