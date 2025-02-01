<?php
require_once 'inc/config.php';
require_once 'inc/functions.php';

$mapData = getMapData(); // fonction pour les stats, appelée depuis functions.php 
$Yearzdata = getLogsByMonth();

$page = max(intval($_GET['page'] ?? 1), 1);
$search = trim($_GET['search'] ?? '');

$logs = getLogs($search, $page);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MielPops &middot; Journal d'attaques</title>
  <link rel="icon" type="image/png" href="imgs/favicon.png" />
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
                bars: 'vertical', // Display bars vertically
                legend: { position: 'none' },
                hAxis: {
                    title: 'Mois',
                },
                vAxis: {
                    title: 'Nombre d\'événements',
                },
                colors: ['#4285F4'] // Google Blue
            };

            var chart = new google.charts.Bar(document.getElementById('bar_chart'));
            chart.draw(data, google.charts.Bar.convertOptions(options));
        }
    </script>

</head>

<body>
  <div id="container">
  
	<center><img src="imgs/logo.png"></br></center>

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
                src="imgs/flags/<?php echo strtolower($log->country) ?>.png"
                title="<?php echo strtoupper($log->country) ?>" />
              <span class="helpz" title="<?php echo htmlspecialchars($log->host) ?>"><?php echo htmlspecialchars($log->ip) ?></span>
            </td>
            <td>
              <?php echo htmlspecialchars($log->exploit_path) ?>
            </td>
            <td>
			  <img src="imgs/browsers/<?php echo strtolower($browser) ?>.png" alt="<?php echo $browser ?>" title="<?php echo $browser ?>" width="16px" height="16px">
              <img src="imgs/os/<?php echo strtolower($os) ?>.png" alt="<?php echo $os ?>" title="<?php echo $os ?>" width="16px" height="16px">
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
<section class="nes-container with-title" style="width: 99%;"><h3 class="title"><?php countTotalLogs(); echo "<p style=\"font-size: 15px;\">Nombre total d'événements : <span class=\"nes-text is-success\">" . $total_logs . "</span></p><br>"; ?></h3>
    <div class="chart-container">
    <div id="chart_div" style="width: 760px; height: 500px; margin:0 auto;" class="chart"></div>
	<div id="bar_chart" style="width: 900px; height: 500px; margin:0 auto;" class="chart"></div>
    </div>
</section>
  </div>
  
  

  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  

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