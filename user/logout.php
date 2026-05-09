<?php
require_once __DIR__.'/../config/config.php';
logoutUser();
setFlash('success','Logged out successfully');
redirect('/user/index.php');

