<?php

require_once 'loader.php';
unset($_SESSION['user']);

header('location:'.base_url());