<?php require_once 'config/init.php'; session_destroy(); session_start(); flash('success','Logged out successfully.'); redirect('index.php'); ?>
