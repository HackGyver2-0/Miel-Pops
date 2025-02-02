<?php
require_once 'MielPops_inc/config.php';
require_once 'MielPops_inc/functions.php';

// Fonctions pour les stats, appelée depuis inc/functions.php 
$total_logs = countTotalLogs();
$mapData = getMapData();
$Yearzdata = getLogsByMonth();
$chartDataIPs = getTopIPs();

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
      .chart {
        width: 48%;
        height: 400px;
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
</head>

<body>
  <div id="container">
  
	<center><img src="MielPops_imgs/logo.png"></br></br>
	<a href="MielPops_export_logs_CSV.php"><button type="button" class="nes-btn is-primary">Export CSV</button></a>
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
          <th>User-Agent</th>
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
              <?php echo htmlspecialchars($log->exploit_path) ?>
            </td>
            <td>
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
          Précédent
        </a>
      <?php else: ?>
        <button
          class="nes-btn is-disabled">
          Précédent
        </button>
      <?php endif; ?>

      <span>Page <?php echo $logs->page ?> sur <?php echo $logs->pages ?></span>

      <?php if ($logs->page < $logs->pages): ?>
        <a
          class="nes-btn"
          href="?search=<?php echo urlencode($search) ?>&page=<?php echo $logs->page + 1 ?>">
          Suivant
        </a>
      <?php else: ?>
        <button
          class="nes-btn is-disabled">
          Suivant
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
    <div class="chart-container">
    <center>
	<div id="pie_chart" style="width: 900px; height: 500px; margin:0 auto;" class="chart"></div>
    </center>
    </div>
</section>
  </div>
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
</body>

</html>
