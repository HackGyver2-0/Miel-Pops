<?php
require_once 'MielPops_inc/config.php';
require_once 'MielPops_inc/functions.php';

session_start();

// Vérifier si un mot de passe est défini dans config.php
if (!empty(ADMIN_PASSWORD)) {
    // Vérifier si l'utilisateur est déjà connecté
    if (empty($_SESSION['logged_in'])) {
        // Vérification du captcha en premier
        if (!empty($_POST['captcha'])) {
            if ($_POST['captcha'] != $_SESSION['captcha']) {
                $error = "Captcha incorrect.";
            } elseif (!empty($_POST['password'])) {
                // Si le captcha est bon, on vérifie le mot de passe
                if ($_POST['password'] === ADMIN_PASSWORD) {
                    $_SESSION['logged_in'] = true;
                    header("Location: {$_SERVER['PHP_SELF']}");
                    exit;
                } else {
                    $error = "Mot de passe incorrect.";
                }
            }
        }

        // Définit le css 'is-error' sur la bonne input en fonction du messsage d'erreur.
        $passwordErrorClass = (!empty($error) && strpos($error, 'Mot de passe') !== false) ? ' is-error' : '';
        $captchaErrorClass = (!empty($error) && strpos($error, 'Captcha') !== false) ? ' is-error' : '';

        echo '
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Authentification</title>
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
            <div class="login-container">
                <img src="MielPops_imgs/logo.png"><br><br>
                <form method="POST">
                    <h2>🔒 Accès restreint</h2>

                    <!-- Mot de passe -->
                    <div class="input-container">
                        <label for="password">Mot de passe :</label>
                        <input type="password" id="password" name="password" class="nes-input' . $passwordErrorClass . '" required>
                    </div>

                    <!-- Captcha -->
                    <div class="input-container">
                        <label for="captcha">Captcha :</label>
                        <div class="captcha-container">
                            <input type="text" id="captcha" name="captcha" class="nes-input' . $captchaErrorClass . '" required>
                            <img src="?captcha=true" alt="Captcha">
                        </div>
                    </div>

                    <br>
                    <button type="submit" class="nes-btn is-primary">Se connecter</button>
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
            die("Format d'export inconnu.");
    }
    exit; // Stoppe l'exécution après l'export
}

// Gestion du téléchargement d’archives ZIP
if (isset($_GET['download'])) {
    downloadFile($_GET['download']);
}

// La pagination et la recherche 
$page = max(intval($_GET['page'] ?? 1), 1);
$search = trim($_GET['search'] ?? '');

// Fonction pour afficher les logs, appelée depuis inc/functions.php 
$logs = getLogs($search, $page);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MielPops &middot; Journal d'attaques</title>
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
                    title: 'Nombre d\'événements par mois',
                    subtitle: 'Nombre d\'événements enregistrés sur l\'année en cours',
                },
                bars: 'vertical',
                legend: { position: 'none' },
                hAxis: {
                    title: 'Mois',
                },
                vAxis: {
                    title: 'Nombre d\'événements',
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
                title: 'Top 10 des attaquants les plus fréquents',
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
                title: "Top 10 des chemins les plus exploités",
                pieHole: 0.4, // Rend le graphique en anneau (donut)
            };

            var chart = new google.visualization.PieChart(document.getElementById("exploit_chart"));
            chart.draw(data, options);
        }
    </script>
	
</head>
<body>
  <div id="container">
  
	<center><img src="MielPops_imgs/logo.png"></br></br>
	<a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>"><button type="button" class="nes-btn is-primary">Accueil MielPops</button></a>
    <a href="?export=csv"><button type="button" class="nes-btn is-primary">Export CSV</button></a>
    <a href="?export=xml"><button type="button" class="nes-btn is-primary">Export XML</button></a>
    <a href="?export=sql"><button type="button" class="nes-btn is-primary">Export SQL</button></a>
    <a href="?export=json"><button type="button" class="nes-btn is-primary">Export .JSON</button></a>
    <a href="?export=rss"><button type="button" class="nes-btn is-primary">Flux RSS</button></a>
    <button type="button" class="nes-btn is-warning" onclick="document.getElementById('dialog-rounded').showModal();">API INFO</button>
	<?php if (!empty(ADMIN_PASSWORD)): ?>
    <a href="?logout=true"><button type="button" class="nes-btn is-error">Déconnexion</button></a>
    <?php endif; ?>
	</br>
	</center>

    <!-- Search -->
    <form method="GET" id="search-box" style="width: 99%;">
      <div class="nes-field grow">
        <input type="text" name="search" class="nes-input" placeholder="Rechercher..." value="<?php echo htmlspecialchars($search, ENT_QUOTES) ?>">
      </div>

      <button type="submit" class="nes-btn">&#128269; Rechercher</button>
    </form>

    <!-- Logs -->
    <div class="nes-table-responsive">
      <table class="nes-table is-bordered is-centered" style="width: 99%;">
        <tr>
          <th width="220px">Date</th>
          <th width="440px">IP</th>
          <th>Chemin</th>
          <th>Accept-Language - User-Agent</th>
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
              <img
                src="MielPops_imgs/flags/<?php echo strtolower($log->country) ?>.png"
                title="<?php echo strtoupper($log->country) ?>" />
              <span class="helpz" title="<?php echo htmlspecialchars($log->host) ?>"><?php echo htmlspecialchars($log->ip) ?></span>
            </td>
<td>
    <?php if (!empty($log->post_data) || !empty($log->uploaded_files) || !empty($log->archive_link)): ?>
        <a href="#" onclick="openLogDetails(
            '<?php echo $log->id; ?>', 
            '<?php echo htmlspecialchars($log->http_method); ?>', 
            '<?php echo htmlspecialchars(addslashes($log->post_data)); ?>', 
            '<?php echo htmlspecialchars(addslashes($log->uploaded_files)); ?>',
            '<?php echo htmlspecialchars(addslashes($log->archive_link)); ?>'
        ); return false;">
            🔍</a> <?php endif; ?>
	    <?php if (!empty($log->uploaded_files)): ?>💾️<?php endif; ?>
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
              <?php echo htmlspecialchars(substr($log->user_agent, 0, 25) . "...") ?>  
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>

    <!-- Pagination -->
    <div id="pagination">
      <?php if ($logs->page > 1): ?>
        <a
          class="nes-btn"
          href="?search=<?php echo urlencode($search) ?>&page=<?php echo $logs->page - 1 ?>">
          ⬅️ Précédent
        </a>
      <?php else: ?>
        <button
          class="nes-btn is-disabled">
          ⬅️ Précédent
        </button>
      <?php endif; ?>

      <span>Page <?php echo $logs->page ?> sur <?php echo $logs->pages ?></span>

      <?php if ($logs->page < $logs->pages): ?>
        <a
          class="nes-btn"
          href="?search=<?php echo urlencode($search) ?>&page=<?php echo $logs->page + 1 ?>">
          Suivant ➡️
        </a>
      <?php else: ?>
        <button
          class="nes-btn is-disabled">
          Suivant ➡️
        </button>
      <?php endif; ?>
    </div>
	<br>
    <!-- Affichage des graphiques Google -->
<section class="nes-container with-title" style="width: 99%;"><h3 class="title"><?php echo "<p style=\"font-size: 15px;\">Nombre total d'événements : <span class=\"nes-text is-success\">" . $total_logs . "</span></p><br>"; ?></h3>
    <div class="chart-container">
    <div id="chart_div" style="width: 760px; height: 500px; margin:0 auto;" class="chart"></div>
	<div id="bar_chart" style="width: 900px; height: 500px; margin:0 auto;" class="chart"></div>
    </div><br>
<div class="charts-container">
    <div id="pie_chart" class="chart"></div>
    <div id="exploit_chart" class="chart"></div>
</div>
</section>

<center>
<p>Mielpops v<?php echo MIELPOPS_VERSION; ?></p>
<a href="https://github.com/HackGyver2-0" class="nes-badge"><span class="is-warning">Github</span></a>
<a href="https://hackgyver.fr" class="nes-badge"><span class="is-dark">WebSite</span></a>
<a href="https://www.facebook.com/HackGyver/" class="nes-badge"><span class="is-success">Facebook</span></a>
</center>
  </div>

<dialog class="nes-dialog is-rounded" id="log-details-modal">
    <form method="dialog">
        <p class="title">📜 Détails de la requête</p>
        <p><strong>Méthode :</strong> <span id="log-method"></span></p>
        <p><strong>Données :</strong> <pre id="log-data"></pre></p>
<div id="file-section">
    <p><strong>Fichiers uploadés :</strong></p>
    <pre id="log-files">Aucun fichier</pre>
</div>

<div id="archive-section">
    <p><strong>Archive ZIP :</strong></p>
    <p id="log-archive">
        <a href="#" target="_blank">Aucun fichier</a>
    </p>
</div>
        <menu class="dialog-menu">
            <button class="nes-btn is-success">Fermer</button>
        </menu>
    </form>
</dialog>

  <dialog class="nes-dialog is-rounded" id="dialog-rounded">
    <form method="dialog">
      <p class="title">Utilisation de l'API</p>
      <p>- MielPops_inc/MielPops_API.php?ip=127.0.0.1<br>
	  Retourne en JSON les informations sur l'adresse IP.</p>
      <menu class="dialog-menu">
        <button class="nes-btn is-error">Okay</button>
      </menu>
    </form>
  </dialog>
  
    <!-- Date -->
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
document.addEventListener("DOMContentLoaded", function () {
function openLogDetails(id, method, data, files, archive) {
    
    document.getElementById('log-method').textContent = method || "Inconnu";

    // 🛠️ Gérer les données POST
    try {
        let parsedData = JSON.parse(data);
        document.getElementById('log-data').textContent = JSON.stringify(parsedData, null, 4);
    } catch (e) {
        document.getElementById('log-data').textContent = data ? data : "Aucune donnée";
    }

    // 🛠️ Gérer l'affichage des fichiers uploadés
    let fileSection = document.getElementById('file-section');
    let fileElement = document.getElementById('log-files');

    try {
        let parsedFiles = JSON.parse(files);
        if (parsedFiles.length > 0) {
            let fileList = parsedFiles.map(file => `💾️ ${file.name} (${file.type}, ${file.size} bytes)`).join("\n");
            fileElement.textContent = fileList;
            fileSection.style.display = "block"; // Afficher la section
        } else {
            fileSection.style.display = "none"; // Cacher la section
        }
    } catch (e) {
        fileSection.style.display = "none"; // Cacher la section
    }

    // 🛠️ Gérer l'affichage de l'archive ZIP
    let archiveSection = document.getElementById('archive-section');
    let archiveElement = document.getElementById('log-archive').querySelector('a');

    if (archive && archive !== "null" && archive !== "undefined" && archive.trim() !== "") {
        archiveElement.href = "?download=" + archive;
        archiveElement.textContent = "📥 Télécharger l'archive (mot de passe : infected)";
        archiveSection.style.display = "block"; // Afficher la section
    } else {
        archiveSection.style.display = "none"; // Cacher la section
    }

    document.getElementById('log-details-modal').showModal();
}

    window.openLogDetails = openLogDetails; // Rend la fonction accessible globalement
});
</script>

</body>

</html>
