<?php
header('Content-Type: text/html; charset=UTF-8');
require_once('process/dbh.php');
$conn->set_charset("utf8mb4");

if (!isset($_POST['lastsalary']) || !isset($_POST['yearInput']) || !isset($_POST['selectedDate'])) {
    echo "<p class='text-danger'>ကျေးဇူးပြု၍ ရက်စွဲ နှစ်  လစာနှုန်း ကို ရွေးချယ်ပါ။</p>";
    exit;
}

$lastsalary = $_POST['lastsalary'];
$yearInput = (int)$_POST['yearInput'];
$selectDate = $_POST['selectedDate'];

$sql = "SELECT * FROM employee WHERE lastsalary='$lastsalary' ORDER BY currentsalary DESC";
$result = mysqli_query($conn, $sql);

//$lastdate=$employee['lastdate'];
function calculateService($firstDate, $useDate)
{
    $start = new DateTime($firstDate);
    $end = new DateTime($useDate);

    $years = $end->format('Y') - $start->format('Y');
    $months = $end->format('m') - $start->format('m');
    $days = $end->format('d') - $start->format('d');

    if ($days < 0) {
        $months--;
        $days += (clone $start)->modify("+$months months")->format('t');
    }
    if ($months < 0) {
        $years--;
        $months += 12;
    }

    // Convert useDate string to DateTime for format()
    $usedate1 = new DateTime($useDate);
    $useyears = (int)$usedate1->format('Y');
    $usemonths = (int)$usedate1->format('m');
    $usedays = (int)$usedate1->format('d');

    if (in_array($usedays, [30, 31, 28, 29])) {
        if (($usedays == 30 && in_array($usemonths, [4, 6, 9, 11])) || $usedays == 31) {
            $months += 1;
            $days = "-";
        } elseif (in_array($usedays, [28, 29]) && $usemonths == 2) {
            if (($useyears % 4 == 0 && $useyears % 100 != 0) || $useyears % 400 == 0) { // leap year
                if ($usedays == 29) {
                    $months += 1;
                    $days = "-";
                } else {
                    $days += 1;
                }
            } else {
                $months += 1;
                $days = ($usedays == 29) ? 1 : "-";
            }
        } else {
            if ($usemonths == 12) {
                $years += 1;
                $months = 1;
                $days = "-";
            } else {
                $months += 1;
                $days = "-";
            }
        }
    } else {
        $days += 1;
    }

    return [$years, $months, $days];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title></title>

<!-- Fonts and icons -->
<link href="https://fonts.googleapis.com/css?family=Lobster|Montserrat" rel="stylesheet"/>
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.14.0/css/all.css"/>

<!-- Bootstrap 4.5.2 (matches assign.php) -->
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"/>

<!-- Custom CSS -->
<link rel="stylesheet" type="text/css" href="./sample.css"/>
<link rel="stylesheet" type="text/css" href="./main.css"/>

<style>
  table { table-layout: fixed; width: 100%; }
  th, td { word-wrap: break-word; text-align: center; vertical-align: middle; font-size: 13px; }
  h2 { margin-top: 20px; margin-bottom: 20px; font-size: 1.5rem; font-weight: 500; }
  .navbar-brand { color: white !important; }
  th {
        background: #26c1e8ff;
        color: #fff;
    }
    tr:nth-child(even) {
        background: #f2f2f2;
    }
</style>
</head>
<body class="hero-anime">

<!-- NAVBAR (same as assign.php) -->
<div class="navigation-wrap start-header start-style">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <nav class="navbar navbar-expand-md navbar-light">
          <a class="navbar-brand" href="#">
            <img src="process/images/Logo.png" alt="Logo" style="height:50px; margin-right:8px;">စီမံရေးရာဌာန
          </a>
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ml-auto py-4 py-md-0">
              <li class="nav-item pl-4 pl-md-0 ml-0 ml-md-4"><a class="nav-link" href="./admin_dashboard.php">မူလစာမျက်နှာ</a></li>
              <li class="nav-item pl-4 pl-md-0 ml-0 ml-md-4"><a class="nav-link" href="./viewemp.php">ဝန်ထမ်းစာရင်း</a></li>
              <li class="nav-item pl-4 pl-md-0 ml-0 ml-md-4"><a class="nav-link" href="./increaseposition.php">နှစ်တိုးစာရင်း</a></li>
              <li class="nav-item pl-4 pl-md-0 ml-0 ml-md-4"><a class="nav-link" href="./workcalculate.php">လုပ်သက်တွက်မည်</a></li>
              
              <li class="nav-item pl-4 pl-md-0 ml-0 ml-md-4"><a class="nav-link" href="./index.php">အကောင့်မှထွက်ရန်</a></li>
            </ul>
          </div>
        </nav>
      </div>
    </div>
  </div>
</div>

<!-- HEADER BELOW NAVBAR -->
<div class="container" style="margin-top: 150px;">
  <h2 class="text-dark">
    ရာထူးတိုးစာရင်း
</h2>

 
  <!-- TABLE -->
  <table class="table table-bordered table-sm">
    <tr>
      <th>စဉ်</th>
      <th>ဝန်ထမ်းအမည်</th>
      <th>နိုင်ငံသားစိစစ်ရေးကဒ်</th>
      <th>ထမ်းဆောင်ခဲ့သည့်ရာထူးအဆင့်ဆင့်</th>
      <th>ရာထူးအဆင့်အဆင့်တွင်ရရှိခဲ့သည့်လစာနှုန်း</th>
      <th>ရာထူးအဆင့်အဆင့်တွင်အလုပ်ခန့်အပ်သည့်<br>ရက်စွဲ</th>
      <th>လက်ရှိရာထူးတွင်ထုတ်ယူသည့်လစာ</th>
      
    </tr>
    <?php
$num = 1;
$hasData = false;

if ($result && mysqli_num_rows($result) > 0) {
    while ($emp = mysqli_fetch_assoc($result)) {
        $nid = $emp['nid'];

        // Calculate service period
        list($y, $m, $d) = calculateService($emp['lastdate'], $selectDate);

        // Total months of service
        $totalMonths = $y * 12 + $m;

        // Deduct allowed periods
        $sqlAllow = "SELECT startdate, enddate FROM allow WHERE nid='$nid' ORDER BY startdate ASC";
        $resAllow = mysqli_query($conn, $sqlAllow);
        if ($resAllow && mysqli_num_rows($resAllow) > 0) {
            while ($allow = mysqli_fetch_assoc($resAllow)) {
                list($ay, $am, $ad) = calculateService($allow['startdate'], $allow['enddate']);
                $allowMonths = $ay * 12 + $am + ($ad > 0 ? 1 : 0);
                $totalMonths -= $allowMonths;
            }
        }

        $effectiveYears = floor($totalMonths / 12);

        if ($effectiveYears >= $yearInput) {
            $hasData = true;
            echo "<tr>
                    <td>$num</td>
                    <td>{$emp['name']}</td>
                    <td>{$emp['nid']}</td>
                    <td>{$emp['lastposition']}</td>
                    <td>{$emp['lastsalary']}</td>
                    <td>{$emp['lastdate']}</td>
                    <td>{$emp['currentsalary']}</td>
                  </tr>";
            $num++;
        }
    }
}

if (!$hasData) {
    echo "<tr><td colspan='7' class='text-center'>မည်သည့်ဝန်ထမ်းမှမရှိပါ။</td></tr>";
}
?>
</table>
</div>





<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
