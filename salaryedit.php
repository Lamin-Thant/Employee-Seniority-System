<?php
require_once('process/dbh.php');

// GET method used to load the form with existing values
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = mysqli_query($conn, "SELECT * FROM salary WHERE id = $id");
    if ($row = mysqli_fetch_assoc($result)) {
        $position = $row['position'];
         $salaryrange   = $row['salaryrange'];
        $salary   = $row['salary'];
    } else {
        die("Record not found.");
    }
}

// UPDATE process when form submitted
if (isset($_POST['update'])) {
    $id       = intval($_POST['id']);
    $position = mysqli_real_escape_string($conn, $_POST['position']);
    $salaryrange   = mysqli_real_escape_string($conn, $_POST['salaryrange']);
    $salary   = mysqli_real_escape_string($conn, $_POST['salary']);

    $update = mysqli_query($conn, "UPDATE salary SET position='$position', salaryrange='$salaryrange',salary='$salary' WHERE id=$id");

    if ($update) {
        echo ("<SCRIPT LANGUAGE='JavaScript'>
            window.alert('Successfully Updated');
            window.location.href='assignproject.php';
        </SCRIPT>");
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>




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
     <!-- Vendor CSS-->
     <link href="vendor/select2/select2.min.css" rel="stylesheet" media="all">
    <link href="vendor/datepicker/daterangepicker.css" rel="stylesheet" media="all">
    <link rel="stylesheet" type="text/css" href="../sample.css" />
    <link rel="stylesheet" type="text/css" href="./main.css">
    <title>EMS | UPDATE</title>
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
               <a class="navbar-brand d-flex align-items-center" href="#">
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
                    <a class="nav-link" href="./addemp.php">ဝန်ထမ်းအသစ်ထည့်မည်</a>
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
              <div class="page-wrapper  p-t-100 p-b-100 font-robo">
        <div class="wrapper wrapper--w680">
            <div class="card card-1">
                <div class="card-heading"></div>
                <div class="card-body">
                    <h2 class="title">ပြင်မည်</h2>
                    <form id = "registration" action="salaryedit.php" method="POST">

                       




                                                                        
                    <div class="input-group">
                        <label>ရာထူး</label>
                            <input class="input--style-1" type="text" name="position" value="<?php echo $position;?>">
                        </div>
                        <div class="input-group">
                        <label>လစာနှုန်းထား</label>

                            <input class="input--style-1" type="text" name="salaryrange" value="<?php echo $salaryrange;?>">
                        </div>
                        <div class="input-group">
                        <label>လစာ</label>

                            <input class="input--style-1" type="text" name="salary" value="<?php echo $salary;?>">
                        </div>

                        
                         
                       
                        <input type="hidden" name="id" id="textField" value="<?php echo $id;?>" required="required"><br><br>
                        <div class="p-t-20">
                            <button class="btn btn--radius btn--green" type="submit" name="update">ပြင်မည် </button>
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
    <!-- <script src="./script.js"></script> -->
  </body>
</html>

