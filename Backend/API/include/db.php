<?php
	
	function csatlakozasDb()
	{
		global $config;
		$mysqli = new mysqli($config['db']['host'],
							 $config['db']['user'],
							 $config['db']['password'],
							 $config['db']['db']
							 ) or die($mysqli -> error);
		if($mysqli -> connect_error)
			{
				die("Kapcsolódási hiba: " . $mysqli -> connect_error);
			}
		return $mysqli;
	}
?>