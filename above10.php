<?php
header('Content-Type: text/html; charset=UTF-8');
require_once('process/dbh.php');
$conn->set_charset("utf8mb4");

if (!isset($_POST['usedate']) || !isset($_POST['year'])) {
    echo "<p class='text-danger'>ကျေးဇူးပြု၍ ရက်စွဲနှင့် နှစ်ကို ရွေးချယ်ပါ။</p>";
    exit;
}

$usedate = $_POST['usedate'];
$year = $_POST['year'];

$sql = "SELECT * FROM employee ORDER BY currentsalary DESC";
$result = mysqli_query($conn, $sql);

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
<title>ဆယ်နှစ်အထက်ဝန်ထမ်းများ</title>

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
              <li class="nav-item pl-4 pl-md-0 ml-0 ml-md-4"><a class="nav-link" href="./workcalculate.php">အောက်ကြည့်မည်</a></li>
              <li class="nav-item pl-4 pl-md-0 ml-0 ml-md-4"><a class="nav-link" href="./above10.php">အထက်ကြည့်မည်</a></li>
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
    ဝန်ထမ်းစာရင်း (<?php echo $year; ?> နှစ် အထက်)
</h2>

  <form action="above10.php" method="POST" target="_blank">
        <input type="hidden" name="usedate" value="<?php echo $usedate; ?>">
        <button type="submit" class="btn btn-primary" id="btn"><i class="fas fa-print"></i> Print</button>
    </form>
  <!-- TABLE -->
  <table class="table table-bordered table-sm">
    <tr>
      <th>စဉ်</th>
      <th>ဝန်ထမ်းအမည်</th>
      <th>နိုင်ငံသားစိစစ်ရေးကဒ်</th>
      <th>မွေးသက္ကရာဇ်</th>
      <th>အလုပ်စတင်ဝင်ရောက်သည့်ရာထူး</th>
      <th>အလုပ်စတင်ဝင်ရောက်သည့်လစာနှုန်း</th>
      <th>အလုပ်စတင်ခန့်ထားသည့်ရက်စွဲ</th>
      <th>ထမ်းဆောင်ခဲ့သည့်ရာထူးအဆင့်ဆင့်</th>
      <th>ရာထူးအဆင့်အဆင့်တွင်ရရှိခဲ့သည့်လစာနှုန်း</th>
      <th>ရာထူးအဆင့်အဆင့်တွင်အလုပ်ခန့်အပ်သည့်<br>ရက်စွဲ</th>
      <th>လက်ရှိရာထူးတွင်ထုတ်ယူသည့်လစာ</th>
      <th>အမှုထမ်းသက်စုစုပေါင်း (<?php echo $usedate; ?> အထိ)</th>
    </tr>
    <?php
    $num = 1;
    $hasData = false;
    while ($employee = mysqli_fetch_assoc($result)) {
        list($y, $m, $d) = calculateService($employee['firstdate'], $usedate);
        if ($y >= (int)$year) {
            $hasData = true;
            echo "<tr>
                    <td>$num</td>
                    <td>{$employee['name']}</td>
                    <td>{$employee['nid']}</td>
                    <td>{$employee['date']}</td>
                    <td>{$employee['firstposition']}</td>
                    <td>{$employee['firstsalary']}</td>
                    <td>{$employee['firstdate']}</td>
                    <td>{$employee['lastposition']}</td>
                    <td>{$employee['lastsalary']}</td>
                    <td>{$employee['lastdate']}</td>
                    <td>{$employee['currentsalary']}</td>
                    <td>{$y} နှစ်, {$m} လ, {$d} ရက်</td>
                  </tr>";
            $num++;
        }
    }
    if (!$hasData) {
        echo "<tr><td colspan='12' class='text-center'>မည်သည့်ဝန်ထမ်းမှမရှိပါ။</td></tr>";
    }
    ?>
  </table>
</div>

<script>
document.getElementById("btn").addEventListener("click", function () {
    let table = document.querySelector("table");
    let html = table.outerHTML;

    // Add Excel MIME type
    let blob = new Blob([html], { type: "application/vnd.ms-excel" });
    
    // Create download link
    let url = URL.createObjectURL(blob);
    let a = document.createElement("a");
    a.href = url;
    a.download = "Above10Employees.xls"; // Excel file name
    a.click();
    URL.revokeObjectURL(url);
});
</script>




<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
