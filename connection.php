<?php

    // $db=new mysqli('localhost','root','imMx010m','src');

    // $servername = "sql200.epizy.com";

	// $username = "epiz_27683464";

	// $password = "dkVDGAYvTRJt";

	// $dbname="epiz_27683464_src";



	// $servername = "localhost";

	// $username = "n1566132_uripo";

	// $password = "imMx010*MM";

	// $dbname="n1566132_uripo";



	

	$servername = "localhost";

	$username = "root";

	$password = "";

	$dbname="sticker";
	$conn = new mysqli($servername, $username, $password, $dbname);

    // $db=new mysqli('sql200.epizy.com','epiz_27683464','imMx010m','epiz_27683464_src');

	if ($conn->connect_error) {

		echo date('d/m/Y h:i:sa') . ", Error connect to DB: " . $conn->error;

		$myfile = fopen("error.log", "a");

		fwrite($myfile, "\n\n" . date('d/m/Y h:i:sa') . ", [ERROR DB001]: Error connect to DB: " . $conn->error . "\n");

		fclose($myfile);

		die("Connection failed: " . $conn->connect_error);

	  } else {

		$myfile = fopen("error.log", "a");

		fwrite($myfile, "\n\n" . date('d/m/Y h:i:sa') . ", NO ERROR" . "\n");

		fclose($myfile);

	  }

?>