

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

$random_number = rand(1,3); 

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

<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title><?php echo $exploit_path; ?></title>
</head>
<body>
<article> 
<?php echo $exploit_path; ?></article>
<figure><a href="<?php echo $exploit_path; ?>" title="<?php echo $exploit_path; ?>" alt="<?php echo $exploit_path; ?>"><img src="<?php echo $_SERVER["SERVER_NAME"]; ?>/images/<?php echo $random_number; ?>.jpg" /></a></figure>
<footer><a href="<?php echo $exploit_path; ?>" title="<?php echo $exploit_path; ?>"><?php echo $exploit_path; ?></a></footer>
</body>
</html>