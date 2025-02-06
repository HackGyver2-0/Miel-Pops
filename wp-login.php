<?php

function getIp()
{
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
       //$ip = $_SERVER['REMOTE_ADDR'];
       $ip = '127.0.0.1';
    }

    if ($ip && $_SERVER['REQUEST_URI']) {
		$payload = getPaylod($_SERVER['REQUEST_URI'], $ip); 
	}
    

    return $ip;
}

function getPaylod($exploit_path, $ip){
    $exploit_path = htmlentities($exploit_path,ENT_QUOTES);
    $ip = htmlentities($ip,ENT_QUOTES);
    date_default_timezone_set('Europe/Paris');
    $cdate = date('Y-m-d H:i:s');

    // Récépérer le l'os et le navigateur
    $user_agent = htmlentities($_SERVER['HTTP_USER_AGENT']);
    
    $host = gethostbyaddr($ip);
            $file_handle = fopen('honeylogs.html', 'a');
            if($file_handle){
                $output = "$cdate <br> $ip <br> $host <br> $exploit_path <br> $user_agent <br>";
                fwrite($file_handle, $output);
                fclose($file_handle);
                echo $output;
            }
        

    
}

getIp();

?>

// Reproduire la page wp-login wordpress