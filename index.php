<?php
require __DIR__.'/config.php';
if (!logged_in()) redirect('login.php');
redirect('dashboard.php');
