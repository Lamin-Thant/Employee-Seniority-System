<?php

require_once ('process/dbh.php');
$sql = "SELECT * FROM `employee`;" ;

//echo "$sql";
$result = mysqli_query($conn, $sql);
if(isset($_POST['update']))
{

	$name = mysqli_real_escape_string($conn, $_POST['name']);
	$nid = mysqli_real_escape_string($conn, $_POST['nid']);
	$date = mysqli_real_escape_string($conn, $_POST['date']);
	$firstposition = mysqli_real_escape_string($conn, $_POST['firstposition']);
	$firstsalary = mysqli_real_escape_string($conn, $_POST['firstsalary']);
	$firstdate = mysqli_real_escape_string($conn, $_POST['firstdate']);
	$lastposition = mysqli_real_escape_string($conn, $_POST['lastposition']);
	$lastsalary = mysqli_real_escape_string($conn, $_POST['lastsalary']);
	$lastdate = mysqli_real_escape_string($conn, $_POST['lastdate']);
	$currentsalary = mysqli_real_escape_string($conn, $_POST['currentsalary']);
	//$salary = mysqli_real_escape_string($conn, $_POST['salary']);





	// $result = mysqli_query($conn, "UPDATE `employee` SET `firstName`='$firstname',`lastName`='$lastname',`email`='$email',`password`='$email',`gender`='$gender',`contact`='$contact',`nid`='$nid',`salary`='$salary',`address`='$address',`dept`='$dept',`degree`='$degree' WHERE id=$id");


$result = mysqli_query($conn, "UPDATE `employee` SET `name`='$name',`nid`='$nid',`date`='$date',`firstposition`='$firstposition',`firstsalary`='$firstsalary',`firstdate`='$firstdate',`lastposition`='$lastposition',`lastsalary`='$lastsalary',`lastdate`='$lastdate',`currentsalary`='$currentsalary' WHERE nid='$nid';");
	echo ("<SCRIPT LANGUAGE='JavaScript'>
    window.alert('Succesfully Updated')
    window.location.href='viewemp.php';
    </SCRIPT>");


	
}
$conn->set_charset("utf8mb4");
?>




<?php
	$nid = mysqli_real_escape_string($conn, $_GET['nid']);
$sql = "SELECT * FROM employee WHERE nid = '$nid'";

	$result = mysqli_query($conn, $sql);
	if($result){
	while($res = mysqli_fetch_assoc($result)){
	$name = $res['name'];
	$nid = $res['nid'];
	$date = $res['date'];
	$firstposition = $res['firstposition'];
	$firstsalary = $res['firstsalary'];
	$firstdate = $res['firstdate'];
	$lastposition = $res['lastposition'];
	$lastsalary = $res['lastsalary'];
	$lastdate = $res['lastdate'];
	$currentsalary = $res['currentsalary'];
	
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
              <a class="navbar-brand" href="#">
            <img src="process/images/Logo.png" alt="Logo" style="height:50px; margin-right:8px;">စီမံရေးရာဌာန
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
                    <a class="nav-link" href="./addemp.php">ဝန်ထမ်းအသစ်ထည့်မည်</a>
                  </li>

                  <li class="nav-item pl-4 pl-md-0 ml-0 ml-md-4">
                    <a class="nav-link" href="./viewemp.php">ဝန်ထမ်းစာရင်း</a>
                  </li>
                  <li class="nav-item pl-4 pl-md-0 ml-0 ml-md-4">
                    <a class="nav-link" href="./assign.php">လစာနှုန်းထားထည့်မည်</a>
                  </li>
                  <li class="nav-item pl-4 pl-md-0 ml-0 ml-md-4">
                    <a class="nav-link" href="./assignproject.php">လစာနှုန်းထားထည့်မည်</a>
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
                    <h2 class="title">ဝန်ထမ်း၏အချက်အလက်များကိုပြင်မည်</h2>
                    <form id = "registration" action="edit.php" method="POST">

                        <div class="row row-space">
                            <div class="col-2">
                                <div class="input-group">
                                  <label>အမည်</label>
                                     <input class="input--style-1" type="text" name="name" value="<?php echo $name;?>" >
                                </div>
                            </div>
                            <div class="col-2">
                                <div class="input-group">
                                <label>နိုင်ငံသားစိစစ်ရေးကဒ်</label>
                                    <input class="input--style-1" type="text" name="nid" value="<?php echo $nid;?>">
                                </div>
                            </div>
                        </div>





                        <div class="input-group">
                        <label>မွေးသက္ကရာဇ်</label>
                            <input class="input--style-1" type="date"  name="date" value="<?php echo $date;?>">
                        </div>
                        <div class="row row-space">
                            <div class="col-2">
                                <div class="input-group">
                                <label>အလုပ်စတင်ဝင်ရောက်သည့်ရာထူး</label>
                                    <input class="input--style-1" type="text" name="firstposition" value="<?php echo $firstposition;?>">
                                   
                                </div>
                            </div>
                            <div class="col-2">
                                <div class="input-group">
                                <label>အလုပ်စတင်ဝင်ရောက်သည့်လစာနှုန်း</label>
									<input class="input--style-1" type="text" name="firstsalary" value="<?php echo $firstsalary;?>">
                                </div>
                            </div>
                        </div>
                        
                        <div class="input-group">
                        <label>အလုပ်စတင်ခန့်ထားသည့်ရက်စွဲ</label>
                            <input class="input--style-1" type="date" name="firstdate" value="<?php echo $firstdate;?>">
                        </div>

                        <div class="input-group">
                        <label>ထမ်းဆောင်ခဲ့သည့်ရာထူးအဆင့်ဆင့်</label>

                            <input class="input--style-1" type="text" name="lastposition" value="<?php echo $lastposition;?>">
                        </div>

                        
                         <div class="input-group">
                        <label>ရာထူးအဆင့်အဆင့်တွင်ရရှိသည့်လစာနှုန်း</label>

                            <input class="input--style-1" type="text"  name="lastsalary" value="<?php echo $lastsalary;?>">
                        </div>

                        <div class="input-group">
                        <label>ရာထူးအဆင့်အဆင့်တွင်အလုပ်ခန့်အပ်သည့်ရက်စွဲ</label>

                            <input class="input--style-1" type="date" name="lastdate" value="<?php echo $lastdate;?>">
                        </div>

                        <div class="input-group">
                        <label>လက်ရှိရာထူးတွင်ထုတ်ယူသည့်လစာ</label>
                          
                            <input class="input--style-1" type="text" name="currentsalary" value="<?php echo $currentsalary;?>">
                        </div>
                        <input type="hidden" name="nid" id="textField" value="<?php echo $nid;?>" required="required"><br><br>
                        <div class="p-t-20">
                            <button class="btn btn--radius btn--green" type="submit" name="update">အတည်ပြုမည်</button>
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

