<?php 

	$msg 		= utf8_encode($_GET["msg"]);
	$number 	= utf8_encode($_GET["number"]);
	$connection = fopen('https://portal.bulkgate.com/api/1.0/simple/transactional', 'r', false,
		stream_context_create(['http' => [
			'method' => 'POST',
			'header' => [
				'Content-type: application/json'
			],
			'content' => json_encode([
				'application_id' => '25617',
				'application_token' => '5bRuEs3ZU8AmHZ0QOyJKCNTduRctOTCsJvEzf4qo9l05VZPCYk',
				'number' => $number,
				'text' => $msg,
				'sender_id' => '7147',
				'sender_id_value' => 'WorldCraft'
			]),
			'ignore_errors' => true
		]])
	);

	if($connection)
	{
	$response = json_decode(
		stream_get_contents($connection)
	);
/* 	var_dump($response); */

	fclose($connection);
	}



?>