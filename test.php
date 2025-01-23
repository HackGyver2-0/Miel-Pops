<?php
if (getenv(HTTP_X_FORWARDED_FOR)){
	$ip=getenv(HTTP_X_FORWARDED_FOR);
	} else {
		$ip=getenv(REMOTE_ADDR);
	}
  echo 'L adresse IP de l utilisateur est : '.$ip;
?>