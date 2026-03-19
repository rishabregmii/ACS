<?php
$database_server = 'localhost';
	$database_name = 'strength';
	$database_user= 'root';
	$database_password = '';

	$connection = mysqli_connect($database_server, $database_user, $database_password, $database_name);
	if (!$connection) {
		die('Database connection failed: ' . mysqli_connect_error());
	}