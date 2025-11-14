<div class="footer-bottom">
    <div class="center">
        <?php
        global $db;
        $copyright = $db->single("SELECT value_fa,value_en FROM settings WHERE key_name = 'copyright'");
        echo translator($copyright['value_fa'],$copyright['value_en']);
        ?>
    </div>
</div>
