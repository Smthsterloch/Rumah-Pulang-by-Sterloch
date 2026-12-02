<?php require '../config/helpers.php';if($_SERVER['REQUEST_METHOD']==='POST'&&csrf_ok())session_destroy();header('Location: login.php');
