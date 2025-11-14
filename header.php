<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo get_setting('title',get_lang()); ?>
    </title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="stylesheet" type="text/css" href="css/flickity.css">
    <link rel="stylesheet" type="text/css" href="css/fontawesome-all.min.css">
    <link rel="stylesheet" type="text/css" href="css/responsiveslides.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <!--    <script src="js/bootstrap-select.min.js"></script>-->
    <!--    <link rel="stylesheet" type="text/css" href="css/bootstrap-select.min.css">-->
    <!-- Latest compiled and minified JavaScript -->
    <!--    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.12.4/js/bootstrap-select.min.js"></script>-->
    <!-- (Optional) Latest compiled and minified JavaScript translation files -->

    <script src="js/jquery-3.2.1.min.js"></script>
    <script src="js/responsiveslides.min.js"></script>
    <script src="js/flickity.pkgd.min.js"></script>
    <script>
	    var base_url = "<?php echo base_url(); ?>";
    </script>
    <script src="js/main.js"></script>
    <script src="js/slider.js"></script>
    <script src="js/city.js"></script>
	<?php
	global $config;
	if ( $config['lang'] == 'en' ):
		echo "<style>body{direction:ltr !important}</style>";
	    echo "<link rel='stylesheet' type='text/css' href='".base_url()."css/style-en.css"."'>";
    elseif ( $config['lang'] == 'fa' ):
		echo "<style>body{direction:rtl !important} .col-sm-1, .col-sm-10, .col-sm-11, .col-sm-12, .col-sm-2, .col-sm-3, .col-sm-4, .col-sm-5, .col-sm-6, .col-sm-7, .col-sm-8, .col-sm-9{float:right !important;}</style>";
	endif;
	?>
</head>
<body>