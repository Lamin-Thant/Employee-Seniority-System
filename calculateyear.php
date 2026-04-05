<?php
date_default_timezone_set('Asia/Yangon');
require_once('process/dbh.php');

$today = new DateTime('today');
$columns = ['first','second','third','fourth','fifth'];



// Fetch all employees
// $sqlEmp = "SELECT nid, name, lastposition, lastdate FROM employee";
// $resEmp = mysqli_query($conn, $sqlEmp);
// Get selected lastsalary from POST
// Get selected lastsalary from POST
$selectedSalary = isset($_POST['lastsalary']) ? $_POST['lastsalary'] : '';
//echo "Selected Salary: " . htmlspecialchars($selectedSalary) . "<br>";


// Fetch employees according to lastsalary
$sqlEmp = "SELECT nid, name, lastposition, lastdate 
           FROM employee 
           WHERE lastsalary LIKE '" . mysqli_real_escape_string($conn, $selectedSalary) . "%'";

           


$resEmp = mysqli_query($conn, $sqlEmp);

if (!$resEmp) {
    die("Query failed: " . mysqli_error($conn));
}



while($emp = mysqli_fetch_assoc($resEmp)) {
    $nid      = $emp['nid'];
    $lastDate = new DateTime($emp['lastdate']);

    // Always make sure increase row exists
    $sqlCheck = "SELECT * FROM increase WHERE nid='$nid'";
    $resCheck = mysqli_query($conn, $sqlCheck);

    if(mysqli_num_rows($resCheck) > 0) {
        $incRow    = mysqli_fetch_assoc($resCheck);
    } else {
        $sqlInsert = "INSERT INTO increase (nid, first, second, third, fourth, fifth)
                      VALUES ('$nid', NULL, NULL, NULL, NULL, NULL)";
        mysqli_query($conn, $sqlInsert);
        $incRow = array_fill_keys($columns, null);
    }

    // Reset increments before recalculation (so we always update fresh)
    $increments = array_fill_keys($columns, null);

    // Determine starting date
    $prevDate = clone $lastDate;

    // Fetch allow periods for this employee
    $sqlAllow = "SELECT startdate, enddate FROM allow WHERE nid='$nid' ORDER BY startdate ASC";
    $resAllow = mysqli_query($conn, $sqlAllow);

    $allowPeriods = [];
    if($resAllow && mysqli_num_rows($resAllow) > 0) {
        while($allow = mysqli_fetch_assoc($resAllow)) {
            $allowPeriods[] = [
                'start' => new DateTime($allow['startdate']),
                'end'   => new DateTime($allow['enddate'])
            ];
        }
    }

    // Calculate increments fresh
    // Calculate increments fresh
    $sqlsalary = "SELECT salary, increase 
              FROM salary 
              WHERE salaryrange = '" . mysqli_real_escape_string($conn, $_POST['lastsalary']) . "'";
$resultsalary = mysqli_query($conn, $sqlsalary);

if ($resultsalary && mysqli_num_rows($resultsalary) > 0) {
    $row = mysqli_fetch_assoc($resultsalary);

    // Convert to float
    $salarystart = (float)$row['salary'];
    $salaryincrease = (float)$row['increase'];

    $salaryup = $salarystart + $salaryincrease;

    echo "Start Salary: $salarystart <br>";
    echo "Increase: $salaryincrease <br>";
    echo "Updated Salary: $salaryup <br>";
} else {
    echo "No salary record found for this range.";
}

  //$salary="select salary, increase from salary where salaryrange="$selectedSalary"; 
$n = 1;
foreach ($columns as $col) {
    $increment = clone $lastDate;
    $yearsToAdd = 2*$n; // 2^1, 2^2, 2^3, ...
    $increment->add(new DateInterval("P{$yearsToAdd}Y"));
    $n++;
    $salaryup=$salarystart+$salaryincrease;
    $sqlupdate = "UPDATE employee 
              SET currentsalary = '$salaryup' 
              WHERE nid = '$nid'";
mysqli_query($conn, $sqlupdate);

    foreach($allowPeriods as $allow) {
        // Skip if no overlap

        if ($allow['end'] < $prevDate || $allow['start'] > $increment && $prevDate > $allow['start'] ) continue;
        //if($prevDate > $allow['start']) continue;
        //if($prevDate < $allow['start'] && $allow['start'] <= $increment){
        // Overlap exists
        $start = max($allow['start'], $prevDate);
        $end   = min($allow['end'], $increment);

        $yearDiff  = (int)$end->format('Y') - (int)$start->format('Y');
        $monthDiff = (int)$end->format('m') - (int)$start->format('m');
        $totalMonths = $yearDiff * 12 + $monthDiff + 1;

        if ($totalMonths > 0) {
            $increment->modify("+$totalMonths months");
        }//}
    }

    if($increment <= $today) {
        $increments[$col] = $increment->format('Y-m-d');
        $prevDate = clone $increment;
    } else {
        break;
    }
}



    // Update increase table with fresh increments
    $updateParts = [];
    foreach($columns as $col) {
        $val = $increments[$col] ? "'".$increments[$col]."'" : "NULL";
        $updateParts[] = "$col=$val";
    }

    $sqlUpdate = "UPDATE increase SET ".implode(',', $updateParts)." WHERE nid='$nid'";
    mysqli_query($conn, $sqlUpdate);
}

// Fetch data for display
/* $sqlDisplay = "SELECT e.name, e.lastposition, e.lastdate,
                      i.first, i.second, i.third, i.fourth, i.fifth
               FROM employee e
               LEFT JOIN increase i ON e.nid = i.nid";
$resDisplay = mysqli_query($conn, $sqlDisplay); */

$sqlDisplay = "SELECT e.name, e.lastposition, e.lastdate,
                      i.first, i.second, i.third, i.fourth, i.fifth
               FROM employee e
               LEFT JOIN increase i ON e.nid = i.nid
               WHERE e.lastsalary LIKE '" . mysqli_real_escape_string($conn, $selectedSalary) . "%'";
$resDisplay = mysqli_query($conn, $sqlDisplay);

$rows = [];
if($resDisplay && mysqli_num_rows($resDisplay) > 0){
    while($r = mysqli_fetch_assoc($resDisplay)){
        $rows[] = $r;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://fonts.googleapis.com/css?family=Lobster|Montserrat" rel="stylesheet"/>
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.14.0/css/all.css"/>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link rel="stylesheet" type="text/css" href="./sample.css" />
    <link rel="stylesheet" type="text/css" href="./main.css" />
    <title>EMS | PROJECT</title>
    <style>.navbar-brand { color: white !important; }

    table {
        width: 80%; 
        border-collapse: collapse;
    }
    th, td {
        padding: 12px 20px; 
        font-size: 16px; 
        text-align: center;       /* horizontal center */
        vertical-align: middle;
        
    }
    th {
        background: #26c1e8ff;
        color: #fff;
    }
    tr:nth-child(even) {
        background: #f2f2f2;
    }
    button{
      margin-left: 100px;
    }
    </style>
  </head>
  <body class="hero-anime">
    <div class="navigation-wrap start-header start-style">
      <div class="container">
        <div class="row"><div class="col-12">
          <nav class="navbar navbar-expand-md navbar-light">
            <a class="navbar-brand" href="#" target="_blank">
              <img src="process/images/Logo.png" alt="Logo" style="height: 50px; margin-right: 8px;">
              စီမံရေးရာဌာန
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent">
              <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
              <ul class="navbar-nav ml-auto py-4 py-md-0">
                <li class="nav-item pl-4 pl-md-0 ml-0 ml-md-4"><a class="nav-link" href="./admin_dashboard.php">မူလစာမျက်နှာ</a></li>
                <li class="nav-item pl-4 pl-md-0 ml-0 ml-md-4"><a class="nav-link" href="./viewemp.php">ဝန်ထမ်းစာရင်း</a></li>
                <li class="nav-item pl-4 pl-md-0 ml-0 ml-md-4"><a class="nav-link" href="./assign.php">လစာနှုန်းထားထည့်မည်</a></li>
                <li class="nav-item pl-4 pl-md-0 ml-0 ml-md-4"><a class="nav-link" href="./assignproject.php">လစာနှုန်းထားများ</a></li>
                <li class="nav-item pl-4 pl-md-0 ml-0 ml-md-4"><a class="nav-link" href="./increase.php">လစာမဲ့ခွင့်</a></li>
                <li class="nav-item pl-4 pl-md-0 ml-0 ml-md-4"><a class="nav-link" href="./yearincrease.php">နှစ်တိုးစာရင်း</a></li>
                <li class="nav-item pl-4 pl-md-0 ml-0 ml-md-4"><a class="nav-link" href="./index.php">အကောင့်မှထွက်ရန်</a></li>
              </ul>
            </div>
          </nav>
        </div></div>
      </div>
    </div>

  <!--   <div class="section">
      <div class="section">
        <div class="container"> -->
          <!-- <div class="row"><div class="col-12">
            <div class="page-wrapper p-t-100 p-b-100 font-robo">
              <div class="wrapper wrapper--w680">
                <div class="card card-1">
                  <div class="card-heading"></div>
                  <div class="card-body" --> -->

<!-- Main content: just the table -->
<h3 style="text-align:center; margin: 80px 0;">
    နှစ်တိုးစာရင်း လစာစကေး: <?= htmlspecialchars($selectedSalary) ?>
</h3>
<form action="calculateyear.php" method="POST" target="_blank">
        
        <button type="submit" class="btn btn-primary" id="btn"><i class="fas fa-print" ></i> Print</button>
    </form>
<center>
  
<table>
    <tr style="background:#007bff; color:#fff;">
        <th>စဉ်</th>
        <th>အမည်</th>
        <th>ရာထူး</th>
        <th>လက်ရှိရာထူးရရက်စွဲ</th>
        <th>ပထမနှစ်တိုး</th>
        <th>ဒုတိယနှစ်တိုး</th>
        <th>တတိယနှစ်တိုး</th>
        <th>စတုတ္ထနှစ်တိုး</th>
        <th>ပဉ္စမနှစ်တိုး</th>
    </tr>
        <?php $i = 1; foreach ($rows as $r): ?>
    <tr style="text-align:center;">
        <td><?= $i++ ?></td> 
        <td><?= htmlspecialchars($r['name']) ?></td>
        <td><?= htmlspecialchars($r['lastposition']) ?></td>
        <td><?= htmlspecialchars($r['lastdate']) ?></td>
        <td><?= $r['first']  ? htmlspecialchars($r['first'])  : '' ?></td>
        <td><?= $r['second'] ? htmlspecialchars($r['second']) : '' ?></td>
        <td><?= $r['third']  ? htmlspecialchars($r['third'])  : '' ?></td>
        <td><?= $r['fourth'] ? htmlspecialchars($r['fourth']) : '' ?></td>
        <td><?= $r['fifth']  ? htmlspecialchars($r['fifth'])  : '' ?></td>
    </tr>
    <?php endforeach; ?>
</table>
        </center>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div></div>
        </div>
      </div>
    </div>

    <div class="my-5 py-5"></div>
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
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/select2/select2.min.js"></script>
    <script src="vendor/datepicker/moment.min.js"></script>
    <script src="vendor/datepicker/daterangepicker.js"></script>
    <script src="js/global.js"></script>
  </body>
</html>
