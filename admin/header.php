<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php
        if (is_admin()){
            echo "پنل مدیریت";
        }else{
            echo "پنل کاربری";
        }
        ?>
    </title>
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>css/admin.css">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>css/fontawesome-all.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>css/responsiveslides.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

    <script src="<?php echo base_url(); ?>js/jquery-3.2.1.min.js"></script>
    <script src="<?php echo base_url(); ?>js/responsiveslides.min.js"></script>
    <script>
        var base_url = "<?php echo base_url(); ?>";
    </script>
    <script src="<?php echo base_url(); ?>js/main.js"></script>
    <style>
        <?php
        global $config;
         if ($config['lang'] == 'en'):
            echo "body{direction:ltr !important}";
         elseif($config['lang'] == 'fa'):
            echo "body{direction:rtl !important}";
         		echo "<style>body{direction:rtl !important} .col-sm-1, .col-sm-10, .col-sm-11, .col-sm-12, .col-sm-2, .col-sm-3, .col-sm-4, .col-sm-5, .col-sm-6, .col-sm-7, .col-sm-8, .col-sm-9{float:right !important;}</style>";

         endif;
         ?>
    </style>
</head>
<body>