<?php require __DIR__.'/config/bootstrap.php'; session_unset(); session_destroy(); session_start(); flash('success','Anda berhasil keluar.'); redirect('login.php');
