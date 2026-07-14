<?php require __DIR__.'/config/bootstrap.php'; redirect(logged_in()?'dashboard.php':'login.php');
