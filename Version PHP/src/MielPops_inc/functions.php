<?php
const LOGS_PER_PAGE = 20;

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
    require_once 'MielPops_inc/GeoIP/geoip.php';

    $geoip = geoip_open("MielPops_inc/GeoIP/GeoIP.dat", GEOIP_STANDARD);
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

    $ip = get_client_ip();
    $path = $_SERVER['REQUEST_URI'];
    $userAgent = $_SERVER['HTTP_USER_AGENT'];
    $host = gethostbyaddr($ip);
    $country = get_country_code($ip);

    $sql = "INSERT INTO logs (ip, country, host, exploit_path, user_agent) 
            VALUES (:ip, :country, :host, :exploit_path, :user_agent)";

    $stmt = $pdo->prepare($sql);

    $data = [
        'ip' => $ip,
        'country' => $country,
        'host' => $host,
        'exploit_path' => $path,
        'user_agent' => $userAgent,
    ];

    try {
        $stmt->execute($data);
    } catch (PDOException $e) {
        return false;
    }

    return true;
}

/**
 * @return object{
 *   items: array,
 *   page: int,
 *   total_items: int,
 *   pages: int,
 * }
 */
function getLogs(string $search, int $page = 1)
{
    global $pdo;

    $offset = ($page - 1) * LOGS_PER_PAGE;
    $search = isset($_GET['search']) ? trim($_GET['search']) : "";

    $sql = "SELECT * FROM logs";
    $count_sql = "SELECT COUNT(*) FROM logs";

    if (! empty($search)) {
        $sql .= " WHERE ip LIKE :search 
              OR country LIKE :search 
              OR host LIKE :search 
              OR exploit_path LIKE :search 
              OR user_agent LIKE :search";
        $count_sql .= " WHERE ip LIKE :search 
                    OR country LIKE :search 
                    OR host LIKE :search 
                    OR exploit_path LIKE :search 
                    OR user_agent LIKE :search";
    }

    $sql .= " ORDER BY created_at DESC LIMIT :offset, :limit";

    $stmt_count = $pdo->prepare($count_sql);
    if (!empty($search)) {
        $stmt_count->bindValue(':search', "%$search%", PDO::PARAM_STR);
    }
    $stmt_count->execute();
    $total_logs = $stmt_count->fetchColumn();
    $total_pages = ceil($total_logs / LOGS_PER_PAGE);

    $stmt = $pdo->prepare($sql);
    if (!empty($search)) {
        $stmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
    }
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->bindValue(':limit', LOGS_PER_PAGE, PDO::PARAM_INT);
    $stmt->execute();
    $logs = $stmt->fetchAll(PDO::FETCH_OBJ);

    return (object)[
        'items' => $logs,
        'page' => $page,
        'totalItems' => $total_logs,
        'pages' => $total_pages,
    ];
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
    } elseif (preg_match('/MSIE|Trident/i', $user_agent)) {
        $browser = 'Internet Explorer';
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

function exportLogsCSV() {
    global $pdo; // Connexion PDO

    // Définir les en-têtes HTTP pour forcer le téléchargement
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="logs_export.csv"');

    // Ouvrir la sortie en mode écriture CSV
    $output = fopen('php://output', 'w');

    // Écrire les en-têtes de colonnes
    $headers = ['Date', 'IP', 'Pays', 'Hote', 'Chemin', 'User-Agent'];
    $headers = array_map(fn($h) => "\"$h\"", $headers); // Ajoute des guillemets
    fputcsv($output, $headers, ";");

    // Récupérer tous les logs de la base de données
	$sql = "SELECT created_at, ip, country, host, exploit_path, user_agent FROM logs ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    // Vérifier si on a des résultats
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

    $chart_data = [['Pays', "Nombre d'attaques"]];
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

    // Préparation des données pour Google Charts
    $data = [["Mois", "Nombre d'événements"]];

    $months = [
        1 => "Janvier", 2 => "Février", 3 => "Mars", 4 => "Avril",
        5 => "Mai", 6 => "Juin", 7 => "Juillet", 8 => "Août",
        9 => "Septembre", 10 => "Octobre", 11 => "Novembre", 12 => "Décembre"
    ];

    foreach ($results as $row) {
        $monthName = $months[$row['month']];
        $data[] = [$monthName, (int)$row['MonthCount']];
    }

    return json_encode($data);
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

    $chartDataTopIP = [["IP - Pays", "Nombre d'événements"]];
    foreach ($resultsTopIP as $row) {
		$label = $row['ip'] . " - " . strtoupper($row['country']);
        $chartDataTopIP[]  = [$label, (int)$row['count']];
    }

    return json_encode($chartDataTopIP);
}