<?php

function get_client_ip()
{
    if (! empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    }

    if (! empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    }

    return $_SERVER['REMOTE_ADDR'];
    // return '127.0.0.1';
}

function get_country_code(string $ip)
{
    require_once(__DIR__ . '/GeoIP/geoip.php');

    $geoip = geoip_open(__DIR__ . "/GeoIP/GeoIP.dat", GEOIP_STANDARD);

    $country = geoip_country_code_by_addr($geoip, $ip);

    if (empty($country) || ($country === 'a1')) {
        $country = 'xx';
    }

    geoip_close($geoip);

    return $country;
}

function insert_log()
{
    global $pdo;

    $ip         = get_client_ip();
    $path       = $_SERVER['REQUEST_URI'] ?? 'unknown';
    $userAgent  = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
    $host       = @gethostbyaddr($ip) ?: 'unknown';
    $country    = get_country_code($ip);
    $method     = $_SERVER['REQUEST_METHOD'] ?? 'unknown';
    $referer    = $_SERVER['HTTP_REFERER'] ?? 'unknown';
    $language   = $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '';

    $raw_input = file_get_contents("php://input");
    $post_data = $raw_input ? normalize_post_payload($raw_input) : null;

    $uploaded_files = [];
    $archive_path   = null;
    $file_hash      = null;

    if (!empty($_FILES)) {
        $file = reset($_FILES);

        // si plusieur fichiers mais je ne pense pas?
        if (is_array($file['name'])) {
            $tmp_name = $file['tmp_name'][0];
            $original_filename = basename($file['name'][0]);
            $file_type = $file['type'][0];
            $file_size = $file['size'][0];
            $error     = $file['error'][0];
        } else {
            $tmp_name = $file['tmp_name'];
            $original_filename = basename($file['name']);
            $file_type = $file['type'];
            $file_size = $file['size'];
            $error     = $file['error'];
        }

        if ($error === UPLOAD_ERR_OK) {
            $file_content = file_get_contents($tmp_name);
            $file_hash = md5($file_content);

            // Vérif si on connais deja
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM logs WHERE md5_malware = :hash");
            $stmt->execute([':hash' => $file_hash]);
            $is_duplicate = $stmt->fetchColumn() > 0;

            // créé le zip
            $zip = new ZipArchive();
            $md5_filename = md5(time() . rand()) . ".zip";
            $archive_path = UPLOADS_DIR . $md5_filename;

            if ($zip->open($archive_path, ZipArchive::CREATE) === true) {
                $zip->setPassword(ZIP_PASSWORD);
                $zip->addFile($tmp_name, $original_filename);
                $zip->setEncryptionName($original_filename, ZipArchive::EM_AES_256);
                $zip->close();
            }

            $uploaded_files[] = [
                'name' => $original_filename,
                'type' => $file_type,
                'size' => $file_size,
                'hash' => $file_hash,
                'note' => $is_duplicate ? '🔁 dupe' : null
            ];
        }
    }

    $files_data   = !empty($uploaded_files) ? json_encode($uploaded_files, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null;
    $archive_link = !empty($uploaded_files) ? $archive_path : null;

    $sql = "INSERT INTO logs (
        ip, country, host, exploit_path, user_agent, http_method,
        referer, language, post_data, uploaded_files, archive_link, md5_malware
    ) VALUES (
        :ip, :country, :host, :exploit_path, :user_agent, :http_method,
        :referer, :language, :post_data, :uploaded_files, :archive_link, :md5_malware
    )";

    $stmt = $pdo->prepare($sql);

    $data = [
        'ip'             => $ip,
        'country'        => $country,
        'host'           => $host,
        'exploit_path'   => $path,
        'user_agent'     => $userAgent,
        'http_method'    => $method,
        'referer'        => $referer,
        'language'       => $language,
        'post_data'      => $post_data,
        'uploaded_files' => $files_data,
        'archive_link'   => $archive_link,
        'md5_malware'    => $file_hash
    ];

    try {
        $stmt->execute($data);

        if (defined('TELEGRAM_NOTIFICATIONS') && TELEGRAM_NOTIFICATIONS) {
            sendTelegramNotification($ip, $country, $host, $path);
        }

        return true;
    } catch (PDOException $e) {
          error_log(__("LANG_TXT_ERROR_INSERTING_DATAS") . $e->getMessage());
        return false;
    }
}

// Fonction utilisé dans insert_log() pour le formatage des donnés POST.
function normalize_post_payload($raw_input) {
    // Test JSON direct
    $json_test = json_decode($raw_input, true);
    if (json_last_error() === JSON_ERROR_NONE) {
        return json_encode($json_test, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }

    // Test XML
    libxml_use_internal_errors(true);
    $xml = simplexml_load_string($raw_input, 'SimpleXMLElement', LIBXML_NOCDATA);
    if ($xml !== false) {
        $arr = json_decode(json_encode($xml), true);
        return json_encode($arr, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }

    // Test si c'est dans l'url
    parse_str($raw_input, $parsed);
    if (!empty($parsed) && is_array($parsed)) {
        return json_encode($parsed, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }

    // Fallback
    return json_encode(['raw' => $raw_input], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
}


/**
 * @return object{
 *   items: array,
 *   page: int,
 *   total_items: int,
 *   pages: int,
 * }
 */

function getLogs(string $search, int $page = 1, int $limit = 20, string $countryFilter = "")
{
    global $pdo;

    $offset = ($page - 1) * $limit;

    $where = [];
    $params = [];

    if (!empty($search)) {
        if (preg_match('/^[a-f0-9]{32}$/i', $search)) {
            $where[] = "md5_malware = :hash_exact";
            $params[':hash_exact'] = $search;
        } else {
            $where[] = "(ip LIKE :search OR country LIKE :search OR host LIKE :search OR exploit_path LIKE :search OR user_agent LIKE :search)";
            $params[':search'] = "%$search%";
        }
    }

    if (!empty($countryFilter)) {
        $where[] = "country = :country";
        $params[':country'] = $countryFilter;
    }

    $whereClause = count($where) ? " WHERE " . implode(" AND ", $where) : "";

    $sql = "SELECT * FROM logs $whereClause ORDER BY created_at DESC LIMIT :offset, :limit";
    $count_sql = "SELECT COUNT(*) FROM logs $whereClause";

    // Requête de comptage
    $stmt_count = $pdo->prepare($count_sql);
    foreach ($params as $key => $val) {
        $stmt_count->bindValue($key, $val);
    }
    $stmt_count->execute();
    $total_logs = $stmt_count->fetchColumn();
    $total_pages = ceil($total_logs / $limit);

    // Requête pour les logs
    $stmt = $pdo->prepare($sql);
    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val);
    }
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);

    $stmt->execute();
    $logs = $stmt->fetchAll(PDO::FETCH_OBJ);

    return (object)[
        'items' => $logs,
        'page' => $page,
        'totalItems' => $total_logs,
        'pages' => $total_pages,
    ];
}

function getLogsWithUploads(string $search = '', int $page = 1, int $limit = 20, string $countryFilter = '')
{
    global $pdo;

    $offset = ($page - 1) * $limit;

    $where = ["uploaded_files IS NOT NULL", "uploaded_files <> '[]'"];
    $params = [];

    if (!empty($search)) {
        if (preg_match('/^[a-f0-9]{32}$/i', $search)) {
            $where[] = "md5_malware = :hash_exact";
            $params[':hash_exact'] = $search;
        } else {
            $where[] = "(ip LIKE :search OR country LIKE :search OR host LIKE :search OR exploit_path LIKE :search OR user_agent LIKE :search)";
            $params[':search'] = "%$search%";
        }
    }

    if (!empty($countryFilter)) {
        $where[] = "country = :country";
        $params[':country'] = $countryFilter;
    }

    $whereClause = " WHERE " . implode(" AND ", $where);

    $sql = "SELECT * FROM logs $whereClause ORDER BY created_at DESC LIMIT :offset, :limit";
    $count_sql = "SELECT COUNT(*) FROM logs $whereClause";

    // Requête de comptage
    $stmt_count = $pdo->prepare($count_sql);
    foreach ($params as $key => $val) {
        $stmt_count->bindValue($key, $val);
    }
    $stmt_count->execute();
    $total_logs = $stmt_count->fetchColumn();
    $total_pages = ceil($total_logs / $limit);

    // Requête pour les logs
    $stmt = $pdo->prepare($sql);
    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val);
    }
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    $logs = $stmt->fetchAll(PDO::FETCH_OBJ);

    return (object)[
        'items' => $logs,
        'page' => $page,
        'totalItems' => $total_logs,
        'pages' => $total_pages,
    ];
}



function downloadFile($filename)
{
    $filename = basename($filename); // Sécurisation du nom de fichier
    $filepath = UPLOADS_DIR . $filename; // Chemin du fichier

    if (!file_exists($filepath)) {
    die(__('LANG_TXT_DOWNLOAD_FILE_NOT_FOUND'));
    }

    // Forcer le téléchargement sécurisé
    header("Content-Type: application/zip");
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header("Content-Length: " . filesize($filepath));
    readfile($filepath);
    exit;
}

// Fonction de traduction
function __($key) {
    global $translations;
    return $translations[$key] ?? $key;
}

function generateCaptcha() {
    session_start();
    // Alors c'est un code piqué de https://blog.alphorm.com/creer-un-captcha-securise-en-php-8
    //Création d'un code alétoire
	$_SESSION['captcha'] = substr(md5(rand()),0,5);
    $captcha = $_SESSION['captcha'];
    //Création d'une image virtuelle
    $img = imagecreate(80, 30);
    $bgColor = imagecolorallocate($img, 0, 0, 0); // Fond noir
    $textColor = imagecolorallocate($img, 255, 255, 255); // Texte blanc
    //Lier le code aléatoire à l'image
    imagestring($img, 5, 15, 8, $captcha, $textColor);
    //Afficher l'image virtuelle
    header('Content-Type: image/png');
    imagepng($img);
    imagedestroy($img);
    exit();
}

// Vérifie si on appelle le captcha directement
if (isset($_GET['captcha'])) {
    generateCaptcha();
}

function getDistinctCountries() {
    global $pdo;
    $stmt = $pdo->query("SELECT DISTINCT country FROM logs WHERE country IS NOT NULL AND country != '' ORDER BY country");
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

function sendTelegramNotification($ip, $country, $host, $path)
{
    if (!TELEGRAM_NOTIFICATIONS) {
        return false; // Si désactivé dans `config.php`, on ne fait rien
    }

global $config, $translations;

    if (!isset($translations)) {
$lang = $config['lang'] ?? 'fr';// Par défaut, français
        if (defined('LANG')) {
            $lang = LANG; // Utiliser la langue définie dans la config
        }
        $translations = include __DIR__ . "/lang/{$lang}.php";
    }

    $token = TELEGRAM_BOT_TOKEN;
    $chat_id = TELEGRAM_CHAT_ID;

$message = "🚨 <b>" . __("LANG_TXT_TELEGRAM_MESSAGE1") . "</b> 🚨\n";
$message .= "📅 " . __("LANG_TXT_TELEGRAM_MESSAGE2") . " : " . date('Y-m-d H:i:s') . "\n";
$message .= "🌍 " . __("LANG_TXT_TELEGRAM_MESSAGE3") . " : " . strtoupper($country) . "\n";
$message .= "🖥️ " . __("LANG_TXT_TELEGRAM_MESSAGE4") . " : " . $ip . "\n";
$message .= "🏠 " . __("LANG_TXT_TELEGRAM_MESSAGE5") . " : " . $host . "\n";
$message .= "🔗 " . __("LANG_TXT_TELEGRAM_MESSAGE6") . " : " . htmlspecialchars($path) . "\n";

    $url = "https://api.telegram.org/bot$token/sendMessage";
    
    $data = [
        'chat_id' => $chat_id,
        'text' => $message,
        'parse_mode' => 'HTML'
    ];

    // Envoi via cURL
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	// curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Désactive la vérification SSL (pour les test localhost)
    // curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false); // Désactive la vérification SSL (pour les test localhost)

    $result = curl_exec($ch);
    // $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    // $curl_error = curl_error($ch);
    curl_close($ch);
    /**
      if ($result === false) {
          echo "Erreur cURL: " . $curl_error;
      } elseif ($http_code != 200) {
          echo "Erreur HTTP: " . $http_code;
          echo "Réponse: " . $result;
      } else {
          echo "Message Telegram envoyé !";
      }
    */

    // return $result;
    return $result ? true : false;
}

function detectBrowserOS($user_agent)
{
    $browser = 'Inconnu';
    $os = 'Inconnu';

    if (preg_match('/Firefox/i', $user_agent)) {
        $browser = 'Firefox';
    } elseif (preg_match('/Chrome/i', $user_agent) && !preg_match('/Edg/i', $user_agent)) {
        $browser = 'Chrome';
    } elseif (preg_match('/Safari/i', $user_agent) && !preg_match('/Chrome/i', $user_agent)) {
        $browser = 'Safari';
    } elseif (preg_match('/Edg/i', $user_agent)) {
        $browser = 'Edge';
    } elseif (preg_match('/Opera|OPR/i', $user_agent)) {
        $browser = 'Opera';
    } elseif (preg_match('/Apache/i', $user_agent)) {
        $browser = 'Apache';
    } elseif (preg_match('/DuckDuckBot/i', $user_agent)) {
        $browser = 'DuckDuckGo';
    } elseif (preg_match('/MSIE|Trident/i', $user_agent)) {
        $browser = 'Internet Explorer';
    } elseif (preg_match('/python-requests/i', $user_agent)) {
        $browser = 'Python';
    } elseif (preg_match('/Go-http-client/i', $user_agent)) {
        $browser = 'Golang';
    } elseif (preg_match('/GuzzleHttp/i', $user_agent)) {
        $browser = 'Guzzle';
    } elseif (preg_match('/TelegramBot/i', $user_agent)) {
        $browser = 'Telegram';
    } elseif (preg_match('/Googlebot/i', $user_agent)) {
        $browser = 'Google';
    } elseif (preg_match('/python-httpx/i', $user_agent)) {
        $browser = 'python-httpx';
    }



    if (preg_match('/Windows/i', $user_agent)) {
        $os = 'Windows';
    } elseif (preg_match('/Macintosh|Mac OS X/i', $user_agent)) {
        $os = 'Mac';
    } elseif (preg_match('/Linux/i', $user_agent)) {
        $os = 'Linux';
    } elseif (preg_match('/Android/i', $user_agent)) {
        $os = 'Android';
    } elseif (preg_match('/iPhone|iPad|iOS/i', $user_agent)) {
        $os = 'iOS';
    }

    return [$browser, $os];
}

function getDiskUsage() {
    function getFolderSize($folder) {
        $size = 0;
        foreach (glob(rtrim($folder, '/') . '/*', GLOB_NOSORT) as $file) {
            $size += is_file($file) ? filesize($file) : getFolderSize($file);
        }
        return $size;
    }

    $diskTotal = disk_total_space("/"); // Total disk space in bytes
    $diskFree = disk_free_space("/");   // Free space in bytes
    $uploadsSize = getFolderSize('uploads/'); // Size of 'uploads/' folder

    $diskUsed = ($diskTotal - $diskFree) - $uploadsSize; // Used space without counting uploads twice

    // Convert bytes to MB, GB, or TB dynamically
function formatSize($bytes) {
    $units = ['MB' => 1024 * 1024, 'GB' => 1024 * 1024 * 1024, 'TB' => 1024 * 1024 * 1024 * 1024];

    foreach ($units as $unit => $value) {
        if ($bytes < $value * 1024) {
            return ['size' => round($bytes / $value, 2), 'unit' => $unit];
        }
    }

    // Default return to prevent float access error
    return ['size' => round($bytes / (1024 * 1024 * 1024 * 1024), 2), 'unit' => 'TB'];
}

    return [
        'diskTotal' => formatSize($diskTotal),
        'diskUsed'  => formatSize($diskUsed),
        'diskFree'  => formatSize($diskFree),
        'uploads'   => formatSize($uploadsSize),
    ];
}

function countFileExtensions() {
    global $pdo; // Use the global database connection

    $extensionsCount = [];
    $totalFiles = 0;

    $sql = "SELECT uploaded_files FROM logs"; // Adjust table name if needed
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
$files = [];
if (!empty($row['uploaded_files']) && is_string($row['uploaded_files'])) {
    $files = json_decode($row['uploaded_files'], true) ?? [];
}

        if (is_array($files)) {
            $totalFiles += count($files); // Count total files
            
            foreach ($files as $file) {
                $filename = $file['name'] ?? '';

                // Extract file extension
                $ext = pathinfo($filename, PATHINFO_EXTENSION);

                if ($ext) { // Count only if there's an extension
                    $ext = strtolower($ext); // Normalize to lowercase
                    $extensionsCount[$ext] = ($extensionsCount[$ext] ?? 0) + 1;
                }
            }
        }
    }

    return [
        'totalFiles' => $totalFiles,
        'extensions' => $extensionsCount
    ];
}

function exportLogsCSV() {
    global $pdo;

    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="logs_export.csv"');

    $output = fopen('php://output', 'w');

    $headers = ['Date', 'IP', 'Pays', 'Hote', 'Chemin', 'User-Agent', 'Methode HTTP', 'Langue du navigateur', 'Donnee POST', 'Fichier uploader'];
    $headers = array_map(fn($h) => "\"$h\"", $headers); // Ajoute des guillemets
    fputcsv($output, $headers, ";");


	$sql = "SELECT created_at, ip, country, host, exploit_path, user_agent, http_method, language,  post_data, uploaded_files FROM logs ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    while ($log = $stmt->fetch(PDO::FETCH_ASSOC)) {
        // Ajout automatique de guillemets autour des valeurs
        foreach ($log as &$value) {
            if (strpos($value, ";") !== false) {
                $value = '"' . $value . '"';
            }
        }
        fputcsv($output, $log, ";");
    }

    // Fermer le fichier
    fclose($output);
    exit();
}

function exportLogsJSON() {
    global $pdo;

    header('Content-Type: application/json; charset=UTF-8');
    header('Content-Disposition: attachment; filename="logs_export.json"');

    $sql = "SELECT created_at, ip, country, host, exploit_path, user_agent, http_method, language,  post_data, uploaded_files FROM logs ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Convertir en JSON et afficher
    echo json_encode($logs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function exportLogsXML() {
    global $pdo;

    header('Content-Type: application/xml; charset=UTF-8');
    header('Content-Disposition: attachment; filename="logs_export.xml"');

    $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><logs></logs>');

    $sql = "SELECT created_at, ip, country, host, exploit_path, user_agent, http_method, language,  post_data, uploaded_files FROM logs ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    while ($log = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $logEntry = $xml->addChild('log');
        $logEntry->addChild('date', $log['created_at']);
        $logEntry->addChild('ip', $log['ip']);
        $logEntry->addChild('country', $log['country']);
        $logEntry->addChild('host', $log['host']);
        $logEntry->addChild('exploit_path', htmlspecialchars($log['exploit_path'], ENT_QUOTES, 'UTF-8'));
        $logEntry->addChild('user_agent', htmlspecialchars($log['user_agent'], ENT_QUOTES, 'UTF-8'));
		$logEntry->addChild('http_method', htmlspecialchars($log['http_method'], ENT_QUOTES, 'UTF-8'));
		$logEntry->addChild('language', htmlspecialchars($log['language'], ENT_QUOTES, 'UTF-8'));
		$logEntry->addChild('post_data', htmlspecialchars($log['post_data'], ENT_QUOTES, 'UTF-8'));
		$logEntry->addChild('uploaded_files', htmlspecialchars($log['uploaded_files'], ENT_QUOTES, 'UTF-8'));	
    }

    // Afficher le XML
    echo $xml->asXML();
    exit;
}

function exportLogsSQL() {
    global $pdo;
    
    header('Content-Type: application/sql');
    header('Content-Disposition: attachment; filename="logs_export.sql"');

    $sqlDump = "-- Export SQL de la table logs\n";
    $sqlDump .= "-- Généré le : " . date('Y-m-d H:i:s') . "\n\n";
    $sqlDump .= "CREATE TABLE IF NOT EXISTS `logs` (\n";
    $sqlDump .= "    `id` INT AUTO_INCREMENT PRIMARY KEY,\n";
    $sqlDump .= "    `created_at` DATETIME NOT NULL,\n";
    $sqlDump .= "    `ip` VARCHAR(45) NOT NULL,\n";
    $sqlDump .= "    `country` VARCHAR(8) NOT NULL,\n";
    $sqlDump .= "    `host` VARCHAR(255) NOT NULL,\n";
    $sqlDump .= "    `exploit_path` TEXT NOT NULL,\n";
    $sqlDump .= "    `user_agent` TEXT NOT NULL,\n";
    $sqlDump .= "    `http_method` VARCHAR(10) DEFAULT NULL,\n";
    $sqlDump .= "    `referer` TEXT,\n";
    $sqlDump .= "    `language` TEXT,\n";
    $sqlDump .= "    `post_data` TEXT,\n";
    $sqlDump .= "    `uploaded_files` TEXT,\n";
    $sqlDump .= "    `archive_link` TEXT,\n";
    $sqlDump .= "    `md5_malware` CHAR(32) DEFAULT NULL,\n";
    $sqlDump .= "    KEY `idx_md5_malware` (`md5_malware`)\n";
    $sqlDump .= ") ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;\n\n";

    $sql = "SELECT * FROM logs ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    while ($log = $stmt->fetch(PDO::FETCH_ASSOC)) {
        // Fonction helper pour gérer les valeurs NULL
        $quote = function($value) use ($pdo) {
            return $value === null ? 'NULL' : $pdo->quote($value);
        };

        $created_at = $quote($log['created_at']);
        $ip = $quote($log['ip']);
        $country = $quote($log['country']);
        $host = $quote($log['host']);
        $exploit_path = $quote($log['exploit_path']);
        $user_agent = $quote($log['user_agent']);
        $http_method = $quote($log['http_method']);
        $referer = $quote($log['referer']);
        $language = $quote($log['language']);
        $post_data = $quote($log['post_data']);
        $uploaded_files = $quote($log['uploaded_files']);
        $archive_link = $quote($log['archive_link']);
        $md5_malware = $quote($log['md5_malware']);
        
        // Correction: Il manquait une apostrophe fermante après archive_link
        $sqlDump .= "INSERT INTO `logs` (`created_at`, `ip`, `country`, `host`, `exploit_path`, `user_agent`, `http_method`, `referer`, `language`, `post_data`, `uploaded_files`, `archive_link`, `md5_malware`) ";
        $sqlDump .= "VALUES ($created_at, $ip, $country, $host, $exploit_path, $user_agent, $http_method, $referer, $language, $post_data, $uploaded_files, $archive_link, $md5_malware);\n";
    }

    echo $sqlDump;
    exit;
}

function generateRSS() {
    global $pdo;
    global $config, $translations;

    if (!isset($translations)) {
$lang = $config['lang'] ?? 'fr';// Par défaut, français
        if (defined('LANG')) {
            $lang = LANG; // Utiliser la langue définie dans la config
        }
        $translations = include __DIR__ . "/lang/{$lang}.php";
    }

    // Détection de l'URL actuelle pour le flux RSS
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'];
    $rssURL = "$protocol://$host" . $_SERVER['REQUEST_URI'];
	$currentDirectory = dirname(htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8'));
	$currentUrl = rtrim($protocol . '://' . $host . $currentDirectory, '/');
    $xslURL = $currentUrl . "/MielPops_inc/rss-style.xsl";

    // Envoi du bon header pour éviter le téléchargement
    header('Content-Type: application/rss+xml; charset=UTF-8');

    // Début du flux RSS
    echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
    echo "<?xml-stylesheet type=\"text/xsl\" href=\"$xslURL\"?>\n"; // Lien vers XSLT externe

    echo "<rss version=\"2.0\" xmlns:atom=\"http://www.w3.org/2005/Atom\">\n";
    echo "<channel>\n";
    echo "<title>MielPops - " . __("LANG_RSS_TITLE") . "</title>\n";
    echo "<link>$rssURL</link>\n";
    echo "<atom:link href=\"$rssURL\" rel=\"self\" type=\"application/rss+xml\" />\n";
    echo "<description>" . __("LANG_RSS_DESCRIPTION") . "</description>\n";
    echo "<language>". $config['lang'] ."</language>\n";

    $sql = "SELECT id, created_at, ip, country, host, exploit_path, user_agent FROM logs ORDER BY created_at DESC LIMIT 40";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    while ($log = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $title = "MielPops Log ID " . $log['id'];
        $description = "📅 " . htmlspecialchars($log['created_at']) . 
                       " | 🌍 " . __("LANG_RSS_IP") . ": " . htmlspecialchars($log['ip']) . 
                       " | 🇨🇵 " . __("LANG_RSS_COUNTRY") . ": " . strtoupper(htmlspecialchars($log['country'])) . 
                       " | 🏠 " . __("LANG_RSS_HOST") . ": " . htmlspecialchars($log['host']) . 
                       " | 🔗 " . __("LANG_RSS_EXPLOITPATH") . ": " . htmlspecialchars($log['exploit_path']) . 
                       " | 🖥️ " . __("LANG_RSS_USERAGENT") . ": " . htmlspecialchars($log['user_agent']);

        $pubDate = date(DATE_RSS, strtotime($log['created_at']));

        echo "<item>\n";
        echo "<title>" . htmlspecialchars($title) . "</title>\n";
        echo "<description><![CDATA[$description]]></description>\n"; // CDATA pour éviter les erreurs XML
        echo "<pubDate>$pubDate</pubDate>\n";
        echo "<guid isPermaLink=\"false\">HGMPID00" . $log['id'] . "</guid>\n";
        echo "</item>\n";
    }

    echo "</channel>\n";
    echo "</rss>\n";
    exit;
}

// Les fonctions suivantes sont pour les statistiques du honeypot
function countTotalLogs()
{
    global $pdo;
	$sql = "SELECT COUNT(*) AS TotalCount FROM logs";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $total_logs = $stmt->fetchColumn();
}

function getMapData()
{
    global $pdo;

    $sql = "SELECT country, COUNT(*) as count FROM logs GROUP BY country ORDER BY count DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $country_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $chart_data = [[__("LANG_GEOMAPSTATS_EVENT_COUNTRY"), __("LANG_GEOMAPSTATS_EVENT_NUMBERZ")]];
    foreach ($country_data as $row) {
        $chart_data[] = [$row['country'], (int)$row['count']];
    }
    return json_encode($chart_data);
}

function getLogsByMonth() {
    global $pdo;

    $sql = "SELECT MONTH(created_at) AS `month`, COUNT(*) AS `MonthCount`
              FROM `logs`
              WHERE YEAR(`created_at`) = YEAR(CURDATE())
              GROUP BY MONTH(created_at)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $data = [[__("LANG_BAR1STATS_EVENT_HAXIS_TITLE"), __("LANG_BAR1STATS_EVENT_VAXIS_TITLE")]];

    $months = [];
    for ($i = 1; $i <= 12; $i++) {
       $key = sprintf('LANG_TXT_STATS_MONTH_NAME_%02d', $i);
       $months[$i] = __($key);
    }

    foreach ($results as $row) {
        $monthName = $months[$row['month']];
        $data[] = [$monthName, (int)$row['MonthCount']];
    }

    return json_encode($data);
}

function getLogByIP($ip) {
    global $pdo;
    global $config, $translations;

    if (!isset($translations)) {
$lang = $config['lang'] ?? 'fr';// Par défaut, français
        if (defined('LANG')) {
            $lang = LANG; // Utiliser la langue définie dans la config
        }
        $translations = include __DIR__ . "/lang/{$lang}.php";
    }

    $sql = "SELECT created_at, ip, country, host, exploit_path, user_agent FROM logs WHERE ip = :ip LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':ip', $ip, PDO::PARAM_STR);
    $stmt->execute();

    $log = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($log) {
        return json_encode(["status" => "success", "data" => $log], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    } else {
        return json_encode(["status" => "error", "message" =>  __("LANG_API_IP_NOT_FOUND")], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}

function getTopIPs() {
    global $pdo;
	
    $sql = "SELECT ip, country, COUNT(*) AS count 
        FROM logs 
        GROUP BY ip, country 
        ORDER BY count DESC 
        LIMIT 10";
			  
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $resultsTopIP = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $chartDataTopIP = [[__("LANG_STATS_TOPIP_IP_COUNTRY"), __("LANG_BAR1STATS_EVENT_VAXIS_TITLE")]];
    foreach ($resultsTopIP as $row) {
		$label = $row['ip'] . " - " . strtoupper($row['country']);
        $chartDataTopIP[]  = [$label, (int)$row['count']];
    }

    return json_encode($chartDataTopIP);
}

function getTopExploitPaths() {
    global $pdo;

    $sql = "SELECT exploit_path, COUNT(*) AS count
            FROM logs
            GROUP BY exploit_path
            ORDER BY count DESC
            LIMIT 10";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $topPaths = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $chartData = [[__("LANG_STATS_MOST_EXPLOITED_PATH"), __("LANG_STATS_MOST_EXPLOITED_EMERGENCE")]];
    foreach ($topPaths as $path) {
        $safePath = htmlspecialchars($path["exploit_path"], ENT_QUOTES, 'UTF-8');
        $chartData[] = [$safePath, (int) $path["count"]];
    }

    return json_encode($chartData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}