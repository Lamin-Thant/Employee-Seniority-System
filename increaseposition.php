<?php
require_once('process/dbh.php'); // DB connection

// Get distinct lastsalary values
$sql = "SELECT DISTINCT lastsalary FROM employee WHERE lastsalary IS NOT NULL AND lastsalary <> '' ORDER BY lastsalary ASC";
$result = mysqli_query($conn, $sql);
if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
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

    <div class="section">
      <div class="section">
        <div class="container">
          <div class="row"><div class="col-12">
            <div class="page-wrapper p-t-100 p-b-100 font-robo">
              <div class="wrapper wrapper--w680">
                <div class="card card-1">
                  <div class="card-heading"></div>
                  <div class="card-body">
                    <h2 class="title">ရာထူးတိုးအတွက်လု့ပ်သက်ကြည့်မည်</h2>
                    <form action="./calculateposition.php" method="POST">
                      <label for="lastsalary">လစာနှုန်းထားကို‌ရွေးပါ</label>
                      <select name="lastsalary" id="lastsalary" class="form-control" required>
                        <option value="">လစာနှုန်းထား</option>
                        <?php
                        mysqli_data_seek($result, 0);
                        while ($row = mysqli_fetch_assoc($result)) {
                          $salary = $row['lastsalary'];
                          echo "<option value='" . htmlspecialchars($salary, ENT_QUOTES) . "'>" . htmlspecialchars($salary) . "</option>";
                        }
                        ?>
                      </select>

                      <label for="selectedDate">ရက်စွဲရွေးမည်:</label><br>
                     <input type="date" id="selectedDate" name="selectedDate" class="form-control" required>
    
                     <label for="yearInput">နှစ်ကိုရိုက်ထည့်မည်:</label><br>
                    <input type="number" id="yearInput" name="yearInput" class="form-control" placeholder="" required>
                      <br />
                      <!-- IMPORTANT: no name="lastsalary" on the button -->
                      <button class="btn btn--radius btn--green btn btn-success" type="submit">ထည့်သွင်းမည်</button>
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
