<?php
require_once('../MielPops_inc/config.php');
require_once('../MielPops_inc/functions.php');
insert_log();
?>
<!DOCTYPE html> <html lang=en-US><!--
MielPops!
--><?php
// Define specific UIDs for cases where option = 2 or 4
$uid1 = "d65b5283-d3d7-447e-91ef-378a2f37e6a9";
$uid2 = "d65b5283-d3d7-447e-91ef-378a2f37e6a9";

// Check if 'uid' and 'option' are present in the query
if (isset($_GET['uid']) && isset($_GET['option'])) {
    $uid = $_GET['uid'];
    $option = $_GET['option'];

    // Case 1: uid=d65b5283-d3d7-447e-91ef-378a2f37e6a9 and option=4
    if ($uid === $uid1 && $option == 4) {
        echo "<pre>";
        print_r([
            0 => "#AVER_START#\n#AVER_END#",
            1 => "AOL Mail (686) - Mozilla Firefox\n[s]yep[s]1  [s]let's doit[n] [n][n] it![s]  9[s];00 okay wtih [n][n][n][n]ith you?[s]S[s]ee you at am[n] unless [s]i hear from ou[n][n]you otherwid[n]se![s][s]wednesday [e][e][s]may check inw[n] with ou on[n][n][n][n]n [s][s]tuesday to be sure![s]  ;[s]0",
            3 => "AOL Mail (694) - Mozilla Firefox\n[s]yea for first item![s]  [s]bll[n][n]ooflr[n][n][n] for second item![s]",
            5 => "AOL Mail (689) - Mozilla Firefox\n[s]hey [s]daphne,[e][s]W[s]e were ready to turn in [s]cai[n]mi's unifr[n]orm on [s]wed., but after [s]i washed it, i[n][s]i realized there were some stains still on it and i[s][n][s]i h[n]just haven't had a minute to go back and work on them.. [n][n] [s]we will do our best to get them back by [s]tued[n][n][n][n]her shirt",
            7 => "AOL Mail (689) - Mozilla Firefox\nit all[s]tuesday, but with the holiday and family y[n]here, [s]wednesday may be more realistic.   this past[e][e][s]thanks,[e]C[s]aludia",
            9 => "Document1 - Microsoft Word\nWELCOME[e]FRIENDS OF[e]RICH AN[n][n][s]7 ANGELA[s]1[e]COME ON IN![s][e][e][s]PA[n][n][n][n]PARTY IS [e]DWO[n][n]OWNSTAIRS[e][e][e][e][s]9[s]push down hard on the latch to oe[n]pen door[s].[n][s][s][s][s][s][s])[s]",
            11 => "Document2 - Microsoft Word\nBEER[e][e][e]S[n][n]SODAS[e][e][e][e][n]WATER",
            12 => "CWATERS (E:)\n[e]EXAM MATERIALS\n[e]BIOLOGY EXAM MATERIAL\n[e]GENETICS\n[e][e][e][e][e][e][e][e][e][e][e][e][e][e][e][e][e][e][e][e][e][e][e][e][e][e]",
        ]);
        echo "</pre>";

    // Case 2: uid=944a8445-0c79-4ba3-9628-e37ba9a128f0 and option=2
    } elseif ($uid === $uid2 && $option == 2) {
        echo "ID: <b>$uid</b><br />0 Dump<br><br><pre>";

    // Case 3: Any valid UID and option=1
    } elseif (preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/', $uid) && $option == 1) {
        echo "<b>$uid</b><br /><textarea rows='1' cols='36' readonly='readonly'> </textarea>";

    } else {
        echo "Invalid request.";
    }
} else {
    echo "Invalid request.";
}
?>