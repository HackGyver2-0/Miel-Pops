<?php
require_once 'MielPops_inc/config.php';
require_once 'MielPops_inc/functions.php';

// Déterminer la langue (par défaut 'fr')
$lang = $config['lang'] ?? 'fr';

// Charger les traductions selon la langue définie
$translations = require "MielPops_inc/lang/{$lang}.php";

session_start();
// Vérifier si un mot de passe est défini dans config.php
if (!empty(ADMIN_PASSWORD)) {
    // Vérifier si l'utilisateur est déjà connecté
    if (empty($_SESSION['logged_in'])) {
        // Vérification du captcha en premier
        if (!empty($_POST['captcha'])) {
            if ($_POST['captcha'] != $_SESSION['captcha']) {
                $error = __('LANG_ERROR_CAPTCHA');
            } elseif (!empty($_POST['password'])) {
                // Si le captcha est bon, on vérifie le mot de passe
                if ($_POST['password'] === ADMIN_PASSWORD) {
                    $_SESSION['logged_in'] = true;
                    header("Location: {$_SERVER['PHP_SELF']}");
                    exit;
                } else {
                    $error = __('LANG_ERROR_PASSWORD');
                }
            }
        }

        // Définit le css 'is-error' sur la bonne input en fonction du messsage d'erreur.
        $passwordErrorClass = (!empty($error) && strpos($error, __('LANG_ERROR_PASSWORD')) !== false) ? ' is-error' : '';
        $captchaErrorClass = (!empty($error) && strpos($error, __('LANG_ERROR_CAPTCHA')) !== false) ? ' is-error' : '';
        // Affichage du login.
        echo '
        <!DOCTYPE html>
        <html lang="' . $lang . '">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>' . __('LANG_TITLE_UNLOGED') . '</title>
            <link rel="icon" type="image/png" href="MielPops_imgs/favicon.png" />
            <link href="https://fonts.googleapis.com/css?family=Press+Start 2P" rel="stylesheet">
            <link href="https://unpkg.com/nes.css@2.3.0/css/nes.min.css" rel="stylesheet" />
            <style>
                body { font-family: "Press Start 2P"; font-size: 10px; display: flex; justify-content: center; align-items: center; height: 100vh; } 
                .login-container { text-align: center; } 
                .input-container { display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 10px; } 
                .nes-input { width: 220px; } 
                .captcha-container { display: flex; align-items: center; gap: 10px; } 
                .captcha-container input { width: 170px; text-align: center; } 
                .captcha-container img { width: 90px; height: 30px; border: 1px solid #ccc; }
            </style>
        </head>
        <body>
            <div style="position: absolute; top: 10px; right: 10px;">
            <a href="?lang=fr"><img src="MielPops_imgs/flags/fr.png" alt="Français"></a> <a href="?lang=en"><img src="MielPops_imgs/flags/en.png" alt="English"></a>
            </div>
            <div class="login-container">
                <img src="MielPops_imgs/logo.png" style="width: 30%;"><br><br>
                <form method="POST">
                    <h2>🔒 ' . __('LANG_RESTRICTED_ACCESS') . '</h2>

                    <!-- Mot de passe -->
                    <div class="input-container">
                        <label for="password">' . __('LANG_PASSWORD') . ' :</label>
                        <input type="password" id="password" name="password" class="nes-input' . $passwordErrorClass . '" required>
                    </div>

                    <!-- Captcha -->
                    <div class="input-container">
                        <label for="captcha">' . __('LANG_CAPTCHA') . ' :</label>
                        <div class="captcha-container">
                            <input type="text" id="captcha" name="captcha" class="nes-input' . $captchaErrorClass . '" required>
                            <img src="?captcha=true" alt="Captcha">
                        </div>
                    </div>

                    <br>
                    <button type="submit" class="nes-btn is-primary">' . __('LANG_BTN_LOGIN') . '</button>
                    <br><br>';
                    if (!empty($error)) {
                        echo '<p class="nes-text is-error">'.$error.'</p>';
                    }
        echo '
                </form>
            </div>
        </body>
        </html>';
        exit;
    }
}
// Déconnexion
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: {$_SERVER['PHP_SELF']}");
    exit;
}
// Fonctions pour les stats, appelée depuis inc/functions.php 
$total_logs = countTotalLogs();
$mapData = getMapData();
$Yearzdata = getLogsByMonth();
$chartDataIPs = getTopIPs();
$exploitData = getTopExploitPaths();

// L'export des logs
if (!empty($_GET['export'])) {
    switch ($_GET['export']) {
        case 'csv':
            exportLogsCSV();
            break;
        case 'json':
            exportLogsJSON();
            break;
        case 'xml':
            exportLogsXML();
            break;
        case 'sql':
            exportLogsSQL();
            break;
        case 'rss':
            generateRSS();
            break;
        default:
			die(__('LANG_FORMAT_EXPORT_UKNOWN'));
    }
    exit;
}

// Gestion du téléchargement d’archives ZIP
if (isset($_GET['download'])) {
    downloadFile($_GET['download']);
}

// La pagination et la recherche 
$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;

// Nombre de logs par page
$validLimits = [20, 30, 40, 50, 100];
if (!in_array($limit, $validLimits)) {
    $limit = 20;
}

// le filtre par pays
$countryFilter = isset($_GET['country']) ? trim($_GET['country']) : "";

// Vérifier si on veut uniquement les logs avec fichiers
$filterUploads = isset($_GET['filter']) && $_GET['filter'] === 'uploads';

// Sélectionner la bonne fonction, si y'a un filtre, ou non.
if ($filterUploads) {
    $logsData = getLogsWithUploads($search, $page, $limit, $countryFilter);

} else {
    $logsData = getLogs($search, $page, $limit, $countryFilter);

}


$logs = $logsData;
?>

<!DOCTYPE html>
<html lang="<?php echo $lang ?>">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MielPops &middot; <?php echo __('LANG_TITLE_LOGED'); ?></title>
  <link rel="icon" type="image/png" href="MielPops_imgs/favicon.png" />
  <link href="https://fonts.googleapis.com/css?family=Press+Start+2P" rel="stylesheet">
  <link href="https://unpkg.com/nes.css@2.3.0/css/nes.min.css" rel="stylesheet" />
  <style>
    html,
    body,
    pre,
    code,
    kbd,
    samp {
      font-family: "Press Start 2P";
	  font-size: 10px;
    }

    #container {
      display: grid;
      gap: 1rem;
      margin: 1rem;
    }

    #search-box {
      display: flex;
      gap: 1rem;
    }

    #pagination {
      display: grid;
      align-items: center;
      justify-content: center;
      gap: 1rem;
      grid-auto-flow: column;
    }
	
    #log-details-modal {
      max-width: 90vw;
      width: 800px;
      padding: 0;
      box-sizing: border-box;
    }
    
    .dialog-inner-scroll {
      max-height: 70vh;
      overflow-y: auto;
      padding: 1rem;
      box-sizing: border-box;
    }
    
    #log-data,
    #log-files {
      background: #f8f8f8;
      padding: 10px;
      margin: 5px 0;
      white-space: pre-wrap;
      word-break: break-word;
      border: 1px solid #ccc;
      max-height: 300px;
      overflow: auto;
    }

    .grow {
      flex-grow: 1;
    }
	
	span.helpz { cursor: help; }
	
      /* Style pour afficher les graphiques côte à côte */
      .chart-container {
        display: flex;
        justify-content: space-between;
        width: 100%;
      }
.charts-container {
    display: grid;
    grid-template-columns: repeat(2, 1fr); /* 2 colonnes de largeur égale */
    gap: 20px;
    justify-content: center;
}

.chart {
    width: 100%; /* Chaque graphique prend toute sa colonne */
    height: 500px;
}

  </style>
    <!-- Javascript pour les graphiques Google -->
  <script type="text/javascript" src="https://www.google.com/jsapi"></script>
  <script type="text/javascript">
    google.load('visualization', '1', {
      'packages': ['geochart']
    });
    google.setOnLoadCallback(drawRegionsMap);

    function drawRegionsMap() {
      const data = google.visualization.arrayToDataTable(<?php echo $mapData; ?>);

      const options = {
        backgroundColor: 'white',
        legend: 'none',
        responsive: true,
      };

      const element = document.getElementById('chart_div');
      const chart = new google.visualization.GeoChart(element);
      chart.draw(data, options);
    };
  </script>
  <script type="text/javascript">
        google.charts.load('current', {'packages':['bar']});
        google.charts.setOnLoadCallback(drawChart);

        function drawChart() {
            var data = google.visualization.arrayToDataTable(<?php echo $Yearzdata; ?>);

            var options = {
                chart: {
                    title: '<?php echo __('LANG_BAR1STATS_EVENT_MONTHLY'); ?>',
                    subtitle: '<?php echo __('LANG_BAR1STATS_EVENT_SUBTITLE_MONTHLY'); ?>',
                },
                bars: 'vertical',
                legend: { position: 'none' },
                hAxis: {
                    title: '<?php echo __('LANG_BAR1STATS_EVENT_HAXIS_TITLE'); ?>',
                },
                vAxis: {
                    title: '<?php echo __('LANG_BAR1STATS_EVENT_VAXIS_TITLE'); ?>',
                },
                colors: ['#4285F4']
            };

            var chart = new google.charts.Bar(document.getElementById('bar_chart'));
            chart.draw(data, google.charts.Bar.convertOptions(options));
        }
    </script>
    <script type="text/javascript">
        google.charts.load("current", {packages:["corechart"]});
        google.charts.setOnLoadCallback(drawChart);

        function drawChart() {
            var data = google.visualization.arrayToDataTable(<?php echo $chartDataIPs; ?>);

            var options = {
                title: '<?php echo __('LANG_CORECHART1STATS_EVENT_TITLE'); ?>',
                is3D: true, // Activer le mode 3D
                pieSliceText: 'value', // Affiche les valeurs directement sur le graphique
                slices: { 0: {offset: 0.1}, 1: {offset: 0.05} } // Effet décalé pour visibilité
            };

            var chart = new google.visualization.PieChart(document.getElementById('pie_chart'));
            chart.draw(data, options);
        }
    </script>
    <script type="text/javascript">
        google.charts.load("current", {packages:["corechart"]});
        google.charts.setOnLoadCallback(drawChart);

        function drawChart() {
            var data = google.visualization.arrayToDataTable(<?php echo $exploitData; ?>);

            var options = {
                title: "<?php echo __('LANG_CORECHART2STATS_EVENT_TITLE'); ?>",
                pieHole: 0.4, // Rend le graphique en anneau (donut)
            };

            var chart = new google.visualization.PieChart(document.getElementById("exploit_chart"));
            chart.draw(data, options);
        }
    </script>
<?php
// du PHP qui apelle des fonctions pour le prochain graphique Google.
$diskStats = getDiskUsage();
$extensionsData = countFileExtensions();
$totalFiles = $extensionsData['totalFiles'];
?>
    <script type="text/javascript">
    google.charts.load('current', { 'packages': ['gauge'] });
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {
        var data = google.visualization.arrayToDataTable([
            ['Label', 'Value'],
            ['<?php echo __('LANG_GAUGE_USED_SPACE'); ?>', <?php echo $diskStats['diskUsed']['size']; ?>],

        ]);

        var options = {
            width: 400, height: 200,
            min: 0,
            max: <?php echo $diskStats['diskTotal']['size']; ?>,
            redFrom: 0, redTo: <?php echo $diskStats['diskUsed']['size']; ?>,
            greenFrom: <?php echo $diskStats['diskUsed']['size']; ?>, greenTo: <?php echo $diskStats['diskTotal']['size']; ?>,
            minorTicks: 5
        };

        var chart = new google.visualization.Gauge(document.getElementById('gauge_div'));
        chart.draw(data, options);
    }
    </script>
<script>
  google.charts.load('current', {packages: ['corechart']});
  google.charts.setOnLoadCallback(drawChart);

  function drawChart() {
    var data = google.visualization.arrayToDataTable([
      ['<?php echo __('LANG_BAR2STATS_EXTENTIONS'); ?>', '<?php echo __('LANG_BAR2STATS_COUNT'); ?>'],
      <?php
      foreach ($extensionsData['extensions'] as $ext => $count) {
          echo "['$ext', $count],";
      }
      ?>
    ]);

    var options = {
      title: '<?php echo __('LANG_BAR2STATS_EVENT_TITLE'); ?>',
      chartArea: {width: '50%'},

    };

    var chart = new google.visualization.ColumnChart(document.getElementById('chartExtensions_div'));
    chart.draw(data, options);
  }
</script>
</head>

<body>

    <!-- Selection de la langue, en haut, coin droit. -->
<div style="position: absolute; top: 10px; right: 10px;">
<a href="?lang=fr"><img src="MielPops_imgs/flags/fr.png" alt="Français"></a> <a href="?lang=en"><img src="MielPops_imgs/flags/en.png" alt="English"></a>
</div>

    <!-- Le Menu de l'appli -->
  <div id="container">
	<center><img src="MielPops_imgs/logo.png" style="width: 15%;"></br></br>
	<a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>"><button type="button" class="nes-btn is-primary"><?php echo __('LANG_BTN_HOME'); ?></button></a>
	<a href="?filter=uploads"><button type="button" class="nes-btn is-primary"><?php echo __('LANG_BTN_UPLOADS'); ?></button></a>
    <a href="?export=csv"><button type="button" class="nes-btn is-primary"><?php echo __('LANG_BTN_CSV'); ?></button></a>
    <a href="?export=xml"><button type="button" class="nes-btn is-primary"><?php echo __('LANG_BTN_XML'); ?></button></a>
    <a href="?export=sql"><button type="button" class="nes-btn is-primary"><?php echo __('LANG_BTN_SQL'); ?></button></a>
    <a href="?export=json"><button type="button" class="nes-btn is-primary"><?php echo __('LANG_BTN_JSON'); ?></button></a>
    <a href="?export=rss"><button type="button" class="nes-btn is-primary"><?php echo __('LANG_BTN_RSS'); ?></button></a>
    <button type="button" class="nes-btn is-warning" onclick="document.getElementById('dialog-rounded').showModal();"><?php echo __('LANG_BTN_API'); ?></button>
	<?php if (!empty(ADMIN_PASSWORD)): ?>
    <a href="?logout=true"><button type="button" class="nes-btn is-error"><?php echo __('LANG_BTN_LOGOUT'); ?></button></a>
    <?php endif; ?>
	</br>
	</center>

    <!-- La recherche -->
    <form method="GET" id="search-box" style="width: 99%;">
      <div class="nes-field grow">
        <input type="text" name="search" class="nes-input" placeholder="<?php echo __('LANG_INPUT_SEARCH'); ?>" value="<?php echo htmlspecialchars($search, ENT_QUOTES) ?>">
      </div>
	  <div class="nes-select" style="width: 12%;">
      <select name="limit" id="default_select">
            <?php foreach ($validLimits as $option): ?>
                <option value="<?= $option; ?>" <?= $option == $limit ? 'selected' : ''; ?>>
                    <?php echo __('LANG_OPTION_SHOW'); ?> <?= $option; ?> <?php echo __('LANG_OPTION_SHOWLOGS'); ?>
                </option>
            <?php endforeach; ?>
        </select>
		</div>

      <button type="submit" class="nes-btn">&#128269; <?php echo __('LANG_BTN_SEARCH'); ?></button>
    </form>

    <!-- Le tableau principale de lecture des logs -->
    <div class="nes-table-responsive">
      <table class="nes-table is-bordered is-centered" style="width: 99%;">
        <tr>
          <th width="220px"><?php echo __('LANG_MAIN_TABLE_DATE'); ?></th>
          <th width="440px"><?php echo __('LANG_MAIN_TABLE_IP'); ?></th>
          <th><?php echo __('LANG_MAIN_TABLE_PATH'); ?></th>
          <th><?php echo __('LANG_MAIN_TABLE_ACCEPTLANGUAGE_USERAGENT'); ?></th>
        </tr>

        <?php foreach ($logs->items as $log):
		list($browser, $os) = detectBrowserOS($log->user_agent); ?>
          <tr>
            <td>
              <span
                class="log-created_at"
                title="<?php echo htmlspecialchars($log->created_at, ENT_QUOTES) ?>">
                <?php echo htmlspecialchars($log->created_at) ?>
              </span>
            </td>
            <td>
              <a href="?country=<?php echo htmlspecialchars($log->country); ?>&search=<?php echo urlencode($search); ?>&limit=<?php echo $limit; ?><?php echo $filterUploads ? '&filter=uploads' : ''; ?>"><img src="MielPops_imgs/flags/<?php echo strtolower($log->country); ?>.png" title="<?php echo strtoupper($log->country); ?>"/></a>
              <span class="helpz" title="<?php echo htmlspecialchars($log->host) ?>"><?php echo htmlspecialchars($log->ip) ?></span>
            </td>
<td>
<?php
$icon = '';
if (!empty($log->uploaded_files)) {
    $files = json_decode($log->uploaded_files, true);
    if (is_array($files)) {
        $is_duplicate = false;
        foreach ($files as $file) {
            if (!empty($file['note']) && strpos($file['note'], '🔁') !== false) {
                $is_duplicate = true;
                break;
            }
        }
        $icon = $is_duplicate 
            ? '<span title="' . __('LANG_TXT_DOWNLOAD_DUPE_FILE') . '">🔁</span>' 
            : '<span title="' . __('LANG_TXT_DOWNLOAD_NEW_FILE') . '">💾️</span>';
        
    } else {
        $icon = '💾️'; // fallback if JSON is invalid
    }
}
?>

    <?php if (!empty($log->post_data) || !empty($log->uploaded_files) || !empty($log->archive_link) || !empty($log->md5_malware)): ?>
        <a href="#"
        data-id="<?= (int)$log->id ?>"
        data-method="<?= htmlspecialchars((string)$log->http_method, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
        data-post='<?= htmlspecialchars((string)($log->post_data ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>'
        data-files='<?= htmlspecialchars((string)($log->uploaded_files ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>'
        data-archive='<?= htmlspecialchars((string)($log->archive_link ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>'
        data-hash='<?= htmlspecialchars((string)($log->md5_malware ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>'
        onclick="openLogDetailsFromElement(this); return false;">🔍</a>
    <?php endif; ?>

    <?php echo $icon; ?>
    <?php echo htmlspecialchars($log->exploit_path); ?>
</td>
            <td>
			<?php
			$language_code = !empty($log->language) ? strtolower(substr($log->language, 3, 2)) : 'xx';
			$language_full = !empty($log->language) ? htmlspecialchars($log->language, ENT_QUOTES, 'UTF-8') : 'Inconnu';
			?>
            <img src="MielPops_imgs/flags/<?php echo $language_code; ?>.png" title="<?php echo $language_full; ?>" />
              <img src="MielPops_imgs/browsers/<?php echo strtolower($browser) ?>.png" alt="<?php echo $browser ?>" title="<?php echo $browser ?>" width="16px" height="16px">
              <img src="MielPops_imgs/os/<?php echo strtolower($os) ?>.png" alt="<?php echo $os ?>" title="<?php echo $os ?>" width="16px" height="16px">
              <span title="<?php echo htmlspecialchars($log->user_agent, ENT_QUOTES); ?>"><?php echo htmlspecialchars(substr($log->user_agent, 0, 25) . "..."); ?></span>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>

<div id="pagination" style="margin: 20px 0; text-align: center;">
  <?php
  // Conserver le paramètre filter si actif
  $filterParam = $filterUploads ? '&filter=uploads' : '';
  $countryParam = !empty($_GET['country']) ? '&country=' . urlencode($_GET['country']) : '';
  if ($page > 1): ?>
    <a class="nes-btn" href="?search=<?php echo urlencode($search); ?>&page=1&limit=<?php echo $limit . $filterParam. $countryParam; ?>">⏮️ <?php echo __('LANG_BTN_PAGINATION_START'); ?></a>
    <a class="nes-btn" href="?search=<?php echo urlencode($search); ?>&page=<?php echo $page - 1; ?>&limit=<?php echo $limit . $filterParam. $countryParam; ?>">⬅️ <?php echo __('LANG_BTN_PAGINATION_PREVIOUS'); ?></a>
  <?php else: ?>
    <button class="nes-btn is-disabled">⏮️ <?php echo __('LANG_BTN_PAGINATION_START'); ?></button>
    <button class="nes-btn is-disabled">⬅️ <?php echo __('LANG_BTN_PAGINATION_PREVIOUS'); ?></button>
  <?php endif; ?>

  <span style="margin: 0 10px;"><?php echo __('LANG_TXT_PAGINATION_PAGE'); ?> <?php echo $page; ?> <?php echo __('LANG_TXT_PAGINATION_ON'); ?> <?php echo $logs->pages; ?></span>

  <?php if ($page < $logs->pages): ?>
    <a class="nes-btn" href="?search=<?php echo urlencode($search); ?>&page=<?php echo $page + 1; ?>&limit=<?php echo $limit . $filterParam. $countryParam; ?>"><?php echo __('LANG_BTN_PAGINATION_NEXT'); ?> ➡️</a>
    <a class="nes-btn" href="?search=<?php echo urlencode($search); ?>&page=<?php echo $logs->pages; ?>&limit=<?php echo $limit . $filterParam. $countryParam; ?>"><?php echo __('LANG_BTN_PAGINATION_LAST'); ?> ⏭️</a>
  <?php else: ?>
    <button class="nes-btn is-disabled"><?php echo __('LANG_BTN_PAGINATION_NEXT'); ?> ➡️</button>
    <button class="nes-btn is-disabled"><?php echo __('LANG_BTN_PAGINATION_LAST'); ?> ⏭️</button>
  <?php endif; ?>

<!-- Choix de la limite par page -->
<div class="nes-select">
  <form method="GET">
    <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
    
    <!-- Garder "filter=uploads" si actif -->
    <?php if (!empty($_GET['filter']) && $_GET['filter'] === 'uploads'): ?>
      <input type="hidden" name="filter" value="uploads">
    <?php endif; ?>
    <select name="limit" class="nes-select" id="limit" onchange="this.form.submit()">
      <?php foreach ([20, 30, 40, 50, 100] as $option): ?>
        <option value="<?php echo $option; ?>" <?php echo ($limit == $option) ? 'selected' : ''; ?>>
          <?php echo $option; ?>
        </option>
      <?php endforeach; ?>
    </select>
  </form>
</div>
</div>


	<br>
    <!-- Affichage des graphiques Google -->
<section class="nes-container with-title" style="width: 99%;"><h3 class="title"><p style="font-size: 15px;"><?php echo __('LANG_TXT_STATS_TOTAL_EVENTS') . " : <span class=\"nes-text is-success\">" . $total_logs . "</span></p></h3>"; ?><br>
    <div class="chart-container">
    <div id="chart_div" style="width: 760px; height: 500px; margin:0 auto;" class="chart"></div>
	<div id="bar_chart" style="width: 900px; height: 500px; margin:0 auto;" class="chart"></div>
    </div><br>
<div class="charts-container">
    <div id="pie_chart" class="chart"></div>
    <div id="exploit_chart" class="chart"></div>
</div>
<hr>
    <h2><?php echo __('LANG_TXT_STATS_DISK_USAGE'); ?></h2>
    <p><?php echo __('LANG_TXT_STATS_DISK_TOTAL') . ": " . $diskStats['diskTotal']['size'] . " " . $diskStats['diskTotal']['unit']; ?></p>
    <p><?php echo __('LANG_TXT_STATS_DISK_USED') . ": " . $diskStats['diskUsed']['size'] . " " . $diskStats['diskUsed']['unit']; ?></p>
    <p><?php echo __('LANG_TXT_STATS_DISK_FREE') . ": " . $diskStats['diskFree']['size'] . " " . $diskStats['diskFree']['unit']; ?></p>
    <h2>Honeypot</h2>
    <p><?php echo __('LANG_TXT_STATS_UPLOAD_FOLDER') . ": " . $diskStats['uploads']['size'] . " " . $diskStats['uploads']['unit']; ?></p>
    <p><?php echo __('LANG_TXT_STATS_UPLOAD_TOTAL') . ": <strong>" . $totalFiles; ?></strong></p>

<div class="charts-container">
    <div id="gauge_div"></div>
<div id="chartExtensions_div"></div>
</div>

</section>

    <!-- Le footer -->
<center>
<p>Mielpops v<?php echo MIELPOPS_VERSION; ?></p>
<a href="https://github.com/HackGyver2-0" class="nes-badge"><span class="is-warning">Github</span></a>
<a href="https://hackgyver.fr" class="nes-badge"><span class="is-dark">WebSite</span></a>
<a href="https://www.facebook.com/HackGyver/" class="nes-badge"><span class="is-success">Facebook</span></a>
</center>
  </div>
  
    <!-- Les dialogs pour le javascript. -->
<dialog class="nes-dialog is-rounded" id="log-details-modal">
    <form method="dialog">
        <div class="dialog-inner-scroll">

            <p class="title">📜 <?php echo __('LANG_TXT_DIALOG_DETAIL_TITLE'); ?></p>
            <p><strong><?php echo __('LANG_TXT_DIALOG_DETAIL_METHOD'); ?> :</strong> <span id="log-method"></span></p>

            <p><strong><?php echo __('LANG_TXT_DIALOG_DETAIL_DATAS'); ?> :</strong></p>
            <pre id="log-data" class="log-box"></pre>

            <div id="file-section">
                <p><strong><?php echo __('LANG_TXT_DIALOG_DETAIL_FILE_UPLOADED'); ?></strong></p>
                <pre id="log-files"><?php echo __('LANG_TXT_DIALOG_DETAIL_NOFILE'); ?></pre>
                <br><span id="log-archive-info" style="display:none;"></span>
            </div>

            <div id="archive-section">
                <p><strong><?php echo __('LANG_TXT_DIALOG_DETAIL_ARCHIVEZIP'); ?> :</strong></p>
                <p id="log-archive">
                    <a href="#" target="_blank"><?php echo __('LANG_TXT_DIALOG_DETAIL_NOFILE'); ?></a>
                </p>
            </div>

        </div>

        <menu class="dialog-menu">
            <button class="nes-btn is-success"><?php echo __('LANG_BTN_DETAIL_CLOSE'); ?></button>
        </menu>
    </form>
</dialog>
  <dialog class="nes-dialog is-rounded" id="dialog-rounded">
    <form method="dialog">
      <p class="title"><?php echo __('LANG_TXT_DIALOG_API_TITLE'); ?></p>
      <p>- MielPops_inc/MielPops_API.php?ip=127.0.0.1<br>
	  <?php echo __('LANG_TXT_DIALOG_API_DETAILS'); ?></p>
      <menu class="dialog-menu">
        <button class="nes-btn is-error"><?php echo __('LANG_BTN_DETAIL_CLOSE'); ?></button>
      </menu>
    </form>
  </dialog>
  
    <!-- Du JavaScript pour fermé les dialogues, si l'utilisateur click ailleurs que l'intérieur du dialogue --> 
<script>
  function enableDialogCloseOnOutsideClick(dialogId) {
    const dialog = document.getElementById(dialogId);

    if (dialog) {
      dialog.addEventListener('click', (event) => {
        const rect = dialog.getBoundingClientRect();
        if (
          event.clientX < rect.left ||
          event.clientX > rect.right ||
          event.clientY < rect.top ||
          event.clientY > rect.bottom
        ) {
          dialog.close();
        }
      });
    }
  }
  // La liste des dialogues a fermé
  enableDialogCloseOnOutsideClick('dialog-rounded');
  enableDialogCloseOnOutsideClick('log-details-modal');
</script>

    <!-- Encore du javascript, pour la date dans le tableau -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/dayjs/1.11.13/dayjs.min.js" integrity="sha512-FwNWaxyfy2XlEINoSnZh1JQ5TRRtGow0D6XcmAWmYCRgvqOUTnzCxPc9uF35u5ZEpirk1uhlPVA19tflhvnW1g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/dayjs/1.11.13/plugin/relativeTime.min.js" integrity="sha512-MVzDPmm7QZ8PhEiqJXKz/zw2HJuv61waxb8XXuZMMs9b+an3LoqOqhOEt5Nq3LY1e4Ipbbd/e+AWgERdHlVgaA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script>
    dayjs.extend(window.dayjs_plugin_relativeTime);

    const elements = document.getElementsByClassName('log-created_at');
    for (let e of elements) {
      const timeText = e.textContent.trim();
      const datetime = dayjs(timeText);
      const relativeTime = datetime.fromNow();

      e.textContent = relativeTime;
    }
  </script>
  
<script>
function openLogDetailsFromElement(el) {
    const id        = el.dataset.id;
    const method    = el.dataset.method;
    const postData  = el.dataset.post;
    const files     = el.dataset.files;
    const archive   = el.dataset.archive;
    const hash      = el.dataset.hash;

    openLogDetails(id, method, postData, files, archive, hash);
}

document.addEventListener("DOMContentLoaded", function () {
    function openLogDetails(id, method, data, files, archive, md5_malware) {
        document.getElementById('log-method').textContent = method || "Inconnu";

        try {
            const parsedData = JSON.parse(data);
            document.getElementById('log-data').textContent = JSON.stringify(parsedData, null, 4);
        } catch (e) {
            document.getElementById('log-data').textContent = data
                ? data
                : "<?php echo __('LANG_TXT_DIALOG_DETAIL_NODATAS'); ?>";
        }

        const fileSection = document.getElementById('file-section');
        const fileElement = document.getElementById('log-files');

        try {
            const parsedFiles = JSON.parse(files);
            if (Array.isArray(parsedFiles) && parsedFiles.length > 0) {
                const fileList = parsedFiles.map(file => {
                    const icon = (file.note && file.note.includes('🔁')) ? '🔁' : '💾️';
                    let line = `${icon} ${file.name} (${file.type}, ${file.size} bytes)`;
					<!-- Affichage des graphiques Google -->

                    return line;
                }).join("</br>");

                fileElement.innerHTML = fileList;
                fileSection.style.display = "block";
            } else {
                fileSection.style.display = "none";
            }
        } catch (e) {
            fileSection.style.display = "none";
        }

        const archiveSection = document.getElementById('archive-section');
        const archiveElement = document.getElementById('log-archive').querySelector('a');
        const archiveInfo = document.getElementById('log-archive-info');

        if (archive && archive !== "null" && archive !== "undefined" && archive.trim() !== "") {
            archiveElement.href = "?download=" + archive;
            archiveElement.textContent = "📥 <?php echo __('LANG_TXT_DIALOG_DETAIL_DOWNLOAD_FILE'); ?>";
            archiveSection.style.display = "block";

            if (md5_malware && md5_malware.length === 32) {
                archiveInfo.innerHTML = `md5 : <a href='?search=${md5_malware}' target='_blank'><code>${md5_malware}</code></a> - <a href='https://www.virustotal.com/gui/search/${md5_malware}' target='_blank'><code>[VT]</code></a></br></br>`;
                archiveInfo.style.display = "inline";
            } else {
                archiveInfo.innerHTML = "";
                archiveInfo.style.display = "none";
            }
        } else {
            archiveSection.style.display = "none";
            archiveInfo.innerHTML = "";
            archiveInfo.style.display = "none";
        }

        document.getElementById('log-details-modal').showModal();
    }

    window.openLogDetails = openLogDetails;
});
</script>

</body>
</html>