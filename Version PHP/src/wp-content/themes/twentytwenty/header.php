<?php
require_once(__DIR__ . '/../../../MielPops_inc/config.php');
require_once(__DIR__ . '/../../../MielPops_inc/functions.php');
insert_log();

// Fake command execution responses
function fake_exec($cmd) {
    $responses = [
        'whoami' => "www-data\n",
        'id' => "uid=33(www-data) gid=33(www-data) groups=33(www-data)\n",
        'uname -a' => FAKE_SITE_UNAME . "\n", // Directly using the constant
        'pwd' => "/var/www/html/wp-content/themes/twentytwenty\n",
        'ls' => "header.php\nstyle.css\nfunctions.php\n",
        'nc' => "Connection established to attacker IP\n",
        'bash -i' => "Interactive shell opened\n",
        'wget' => "File downloaded successfully\n",
        'curl' => "Remote content fetched\n",
		'cat /etc/passwd' => "root:x:0:0:root:/root:/bin/bash\nwww-data:x:33:33:www-data:/var/www:/usr/sbin/nologin\n",
		'ps aux' => "USER       PID %CPU %MEM    VSZ   RSS TTY      STAT START   TIME COMMAND\n" .
            		"www-data   123  0.0  0.1 123456 7890 ?        S    Jan01   0:00 apache2\n",
        'curl' => "  % Total    % Received % Xferd  Average Speed   Time    Time     Time  Current\n                                 Dload  Upload   Total   Spent    Left  Speed\n100  123k  100  123k    0     0   120k      0  0:00:01  0:00:01 --:--:--  120k\n"
    ];
    
    foreach ($responses as $pattern => $output) {
        if (strpos($cmd, $pattern) !== false) {
            return $output;
        }
    }
    
    return "Command executed successfully\n";
}

// Process reverse shell attempt
if (isset($_GET['cmd'])) {
    sleep(rand(1, 3));
    header('Content-Type: text/plain');
    echo fake_exec($_GET['cmd']);
    exit;
}
?>