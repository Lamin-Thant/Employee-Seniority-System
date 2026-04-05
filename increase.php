<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      href="https://fonts.googleapis.com/css?family=Lobster|Montserrat"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://use.fontawesome.com/releases/v5.14.0/css/all.css"
    />
    <link
      rel="stylesheet"
      href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"
    />
    <!-- CSS only -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3"
      crossorigin="anonymous"
    />
    <link rel="stylesheet" type="text/css" href="./sample.css" />
    <link rel="stylesheet" type="text/css" href="./main.css" />
    <title>EMS | PROJECT</title>
     <style>
    .navbar-brand {
      color: white !important;
    }
    </style>
  </head>
  <body class="hero-anime">
    <div class="navigation-wrap start-header start-style">
      <div class="container">
        <div class="row">
          <div class="col-12">
            <nav class="navbar navbar-expand-md navbar-light">
              <a class="navbar-brand" href="#" target="_blank">
                <img src="process/images/Logo.png" alt="Logo" style="height: 50px; margin-right: 8px;">
            စီမံရေးရာဌာန
              </a>

              <button
                class="navbar-toggler"
                type="button"
                data-toggle="collapse"
                data-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent"
                aria-expanded="false"
                aria-label="Toggle navigation"
              >
                <span class="navbar-toggler-icon"></span>
              </button>

              <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ml-auto py-4 py-md-0">
                  <li class="nav-item pl-4 pl-md-0 ml-0 ml-md-4">
                    <a class="nav-link" href="./admin_dashboard.php">မူလစာမျက်နှာ</a>
                  </li>

                  <li class="nav-item pl-4 pl-md-0 ml-0 ml-md-4">
                    <a class="nav-link" href="./viewemp.php">ဝန်ထမ်းစာရင်း</a>
                  </li>
                  <li class="nav-item pl-4 pl-md-0 ml-0 ml-md-4">
                    <a class="nav-link" href="./assign.php">လစာနှုန်းထားထည့်မည်</a>
                  </li>
                  <li class="nav-item pl-4 pl-md-0 ml-0 ml-md-4">
                    <a class="nav-link" href="./assignproject.php">လစာနှုန်းထားများ</a>
                  </li>
                  <li class="nav-item pl-4 pl-md-0 ml-0 ml-md-4">
                    <a class="nav-link" href="./increase.php">လစာမဲ့ခွင့်</a>
                  </li>
                  <li class="nav-item pl-4 pl-md-0 ml-0 ml-md-4">
                    <a class="nav-link" href="./yearincrease.php">နှစ်တိုးစာရင်း</a>
                  </li>

                  <li class="nav-item pl-4 pl-md-0 ml-0 ml-md-4">
                    <a class="nav-link" href="./index.php">အကောင့်မှထွက်ရန်</a>
                  </li>
                </ul>
              </div>
            </nav>
          </div>
        </div>
      </div>
    </div>
    <div class="section">
      <!-- <div class="absolute-center"> -->
        <div class="section">
          <div class="container">
            <div class="row">
              <div class="col-12">
                <div class="page-wrapper p-t-100 p-b-100 font-robo">
                  <div class="wrapper wrapper--w680">
                    <div class="card card-1">
                      <div class="card-heading"></div>
                      <div class="card-body">
                        <h2 class="title">လစာမဲ့ခွင့်ယူထားသူများရှိပါက ဖြည့်ရန်</h2>
                        <form
                          action="./increase.php"
                          method="POST"
                          enctype="multipart/form-data"
                        >
                             <div class="input-group">
                            <input
                              class="input--style-1"
                              type="text"
                              placeholder="ဝန်ထမ်းအမည် "
                              name="name"
                            />
                          </div>
                           <div class="input-group">
                            <input
                              class="input--style-1"
                              type="text"
                              placeholder=" နိုင်ငံသားစီစစ်ရေးကဒ် "
                              name="nid"
                            />
                          </div>
                           <label>ခွင့်စတင်ယူမည့်ရက်စွဲ</label>
                              <div class="input-group">
                                    <input class="input--style-1" type="date" name="startdate" />
                                </div>

                                <label>ခွင့်နောက်ဆုံးယူမည့်ရက်စွဲ</label>
                                <div class="input-group">
                                    <input class="input--style-1" type="date" name="enddate" />
                                </div>
                          <div class="p-t-20">
                            <button
                              class="btn btn--radius btn--green"
                              type="submit"
                              name="submit"
                            >
                              ထည့်သွင်းမည်
                            </button> 
                            </div>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="my-5 py-5"></div>

    <!-- //Latest compiled JavaScript -->
    <script
      src="https://code.jquery.com/jquery-3.5.1.slim.min.js"
      integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"
      integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"
      integrity="sha384-B4gt1jrGC7Jh4AgTPSdUtOBvfO8shuf57BaghqFfPlYxofvL8/KUEfYiJOMMV+rV"
      crossorigin="anonymous"
    ></script>
    <script src="vendor/jquery/jquery.min.js"></script>
    <!-- Vendor JS-->
    <script src="vendor/select2/select2.min.js"></script>
    <script src="vendor/datepicker/moment.min.js"></script>
    <script src="vendor/datepicker/daterangepicker.js"></script>

    <!-- Main JS-->
    <script src="js/global.js"></script>

    <!-- <script src="./script.js"></script> -->
  </body>
</html>

<?php
// Database connection
require_once ('process/dbh.php');
$conn->set_charset("utf8mb4");

// Check if form submitted
if (isset($_POST['submit'])) {
    $name      = trim($_POST['name']);
    $nid       = trim($_POST['nid']);
    $startdate = $_POST['startdate'];
    $enddate   = $_POST['enddate'];

    // Basic validation
    if ($name && $nid && $startdate && $enddate) {
        // Prepare statement to prevent SQL injection
        $stmt = $conn->prepare("INSERT INTO allow (name, nid, startdate, enddate) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $nid, $startdate, $enddate);

        if ($stmt->execute()) {
            echo "<script>alert('Data inserted successfully!'); window.location.href='../increase.php';</script>";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "<script>alert('Please fill in all fields.'); window.history.back();</script>";
    }
}

$conn->close();
?>
