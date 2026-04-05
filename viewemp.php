<?php
header('Content-Type: text/html; charset=UTF-8');
require_once ('process/dbh.php');
$conn->set_charset("utf8mb4");
$sql = "SELECT * FROM employee ORDER BY currentsalary DESC;";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="my">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://fonts.googleapis.com/css?family=Lobster|Montserrat" rel="stylesheet" />
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
    <title>EMS | EMPLOYEE DETAILS</title>
    <style>
        body { font-size: 0.85rem; }

        /* Navbar styling */
        .navbar { background-color: #143b5a; }
        .navbar-brand { color: white !important; }
        .nav-link { color: white !important; }
        .nav-link:hover { color: #62bdca !important; }

        /* Push content below navbar */
        .content-wrapper { margin-top: 60px; }

        /* Table styling */
        .table-title {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            color: #143b5a;
            margin-bottom: 15px;
        }
        .employee-table {
            border: 2px solid #444;
            font-size: 0.85rem;
            table-layout: fixed;
            width: 100%;
        }
        .employee-table th,
        .employee-table td {
            padding: .3rem .2rem;
            vertical-align: middle;
            text-align: center;
            word-break: break-word;
            border: 2px solid #666;
        }
        .employee-table thead.thead-custom th {
            background: #62bdca;
            color: #fff;
            font-weight: 600;
        }

        /* Narrow column widths */
        .employee-table th:nth-child(1),  .employee-table td:nth-child(1)  { width: 35px; }
        .employee-table th:nth-child(2),  .employee-table td:nth-child(2)  { width: 110px; }
        .employee-table th:nth-child(3),  .employee-table td:nth-child(3)  { width: 140px; white-space: nowrap; }
        .employee-table th:nth-child(4),  .employee-table td:nth-child(4)  { width: 90px; white-space: nowrap; }
        .employee-table th:nth-child(5),  .employee-table td:nth-child(5)  { width: 140px; }
        .employee-table th:nth-child(6),  .employee-table td:nth-child(6)  { width: 100px; white-space: nowrap; }
        .employee-table th:nth-child(7),  .employee-table td:nth-child(7)  { width: 110px; white-space: nowrap; }
        .employee-table th:nth-child(8),  .employee-table td:nth-child(8)  { width: 140px; }
        .employee-table th:nth-child(9),  .employee-table td:nth-child(9)  { width: 140px; white-space: nowrap; }
        .employee-table th:nth-child(10), .employee-table td:nth-child(10) { width: 140px; white-space: nowrap; }
        .employee-table th:nth-child(11), .employee-table td:nth-child(11) { width: 120px; white-space: nowrap; }
        .employee-table th:nth-child(12), .employee-table td:nth-child(12) { width: 120px; white-space: nowrap; }

        /* Smaller action buttons */
        .btn-sm {
            padding: .25rem .4rem;
            font-size: .75rem;
        }

        .employee-table th {
    white-space: normal;   /* allow wrapping */
    word-wrap: break-word; /* break long words if necessary */
}
    </style>
</head>
<body>
    <!-- SINGLE NAVBAR -->
    <nav class="navbar navbar-expand-md navbar-light">
        <a class="navbar-brand d-flex align-items-center" href="#">
            <img src="process/images/Logo.png" alt="Logo" style="height: 50px; margin-right: 8px;">
            စီမံရေးရာဌာန
        </a>

        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto py-4 py-md-0">
                <li class="nav-item ml-md-4"><a class="nav-link" href="./admin_dashboard.php">မူလစာမျက်နှာ</a></li>
                <li class="nav-item ml-md-4"><a class="nav-link" href="./addemp.php">ဝန်ထမ်းအသစ်ထည့်မည်</a></li>
                <li class="nav-item ml-md-4"><a class="nav-link" href="./viewemp.php">ဝန်ထမ်းစာရင်း</a></li>
                <li class="nav-item ml-md-4"><a class="nav-link" href="./assign.php">လစာနှုန်းထားထည့်မည်</a></li>
                <li class="nav-item ml-md-4"><a class="nav-link" href="./workcalculate.php">လုပ်သက်တွက်မည်</a></li>
                <li class="nav-item ml-md-4"><a class="nav-link" href="./increase.php">လစာမဲ့ခွင့်</a></li>
                <li class="nav-item ml-md-4"><a class="nav-link" href="./index.php">အကောင့်မှထွက်ရန်</a></li>
            </ul>
        </div>
    </nav>

    <div class="container-fluid content-wrapper">
        <h4 class="text-center table-title">ဝန်ထမ်းစာရင်း</h4>
        <table class="table table-hover employee-table">
            <thead class="thead-custom">
                <tr>
                    <th>စဉ်</th>
                    <th>ဝန်ထမ်းအမည်</th>
                    <th>နိုင်ငံသားစိစစ်ရေးကဒ်</th>
                    <th>မွေးသက္ကရာဇ်</th>
                    <th>အလုပ်စတင်ဝင်ရောက်သည့်ရာထူး</th>
                    <th>အလုပ်စတင်ဝင်ရောက်<br>သည့်လစာနှုန်း</th>
                    <th>အလုပ်စတင်ခန့်ထား<br>သည့်ရက်စွဲ</th>
                    <th>ထမ်းဆောင်ခဲ့သည့်<br>ရာထူးအဆင့်ဆင့်</th>
                    <th>ရာထူးအဆင့်အဆင့်တွင်<br>ရရှိခဲ့သည့်လစာနှုန်း</th>
                    <th>ရာထူးအဆင့်အဆင့်တွင်<br>အလုပ်ခန့်အပ်သည့်<br>ရက်စွဲ</th>
                    <th>လက်ရှိရာထူးတွင်<br>ထုတ်ယူသည့်လစာ</th>
                    <th>လုပ်ဆောင်မှု</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $num = 1;
                while ($employee = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>".$num."</td>";
                    echo "<td>".$employee['name']."</td>";
                    echo "<td>".$employee['nid']."</td>";
                    echo "<td>".$employee['date']."</td>";
                    echo "<td>".$employee['firstposition']."</td>";
                    echo "<td>".$employee['firstsalary']."</td>";
                    echo "<td>".$employee['firstdate']."</td>";
                    echo "<td>".$employee['lastposition']."</td>";
                    echo "<td>".$employee['lastsalary']."</td>";
                    echo "<td>".$employee['lastdate']."</td>";
                    echo "<td>".$employee['currentsalary']."</td>";
                    echo "<td>
                        <a href=\"edit.php?nid={$employee['nid']}\" class=\"btn btn-sm btn-warning\">ပြင်မည်</a>
                        <a href=\"delete.php?nid={$employee['nid']}\" class=\"btn btn-sm btn-danger\" onClick=\"return confirm('Are you sure?')\">ဖျက်မည်</a>
                    </td>";
                    echo "</tr>";
                    $num++;
                }
                ?>
            </tbody>
        </table>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
