<?php
header('Content-Type: text/html; charset=UTF-8');
?>

<!DOCTYPE html>
<html lang="my">
<head>
<meta charset="UTF-8" />
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link href="https://fonts.googleapis.com/css?family=Lobster|Montserrat" rel="stylesheet"/>
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.14.0/css/all.css"/>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"/>
<title>EMS | Work Calculate</title>
<style>
    body { font-size: 0.85rem; }

    /* Navbar styling */
    .navbar { background-color: #143b5a; }
    .navbar-brand { color: white !important; }
    .nav-link { color: white !important; }
    .nav-link:hover { color: #62bdca !important; }

    /* Push content below navbar */
    .content-wrapper { margin-top: 90px; }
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
            <li class="nav-item ml-md-4"><a class="nav-link" href="./assignproject.php">လစာနှုန်းထားများ</a></li>
            <li class="nav-item ml-md-4"><a class="nav-link" href="./workcalculate.php">လုပ်သက်တွက်မည်</a></li>
            <li class="nav-item ml-md-4"><a class="nav-link" href="./adminlogin.html">အကောင့်မှထွက်ရန်</a></li>
        </ul>
    </div>
</nav>

<!-- Main Form -->
<div class="container content-wrapper">
    <h2>လုပ်သက်တွက်ရန်ရက်စွဲကိုရွေးပါ</h2>
    <br>
    <form method="POST" id="workForm">
        <div class="form-group">
            <label>ရက်စွဲရွေးပါ</label> <br>
            <input type="date" name="usedate" class="form-control" required>
        </div>
        <div class="input-group">
     <input
        class="input--style-1 form-control"
        type="number"
        name="year"
        placeholder="နှစ်ကိုရိုက်ထည့်ပါ"
        required     >
</div>
        <div class="form-group mt-3">
            <button type="submit" name="under10" class="btn btn-primary">အောက်ကြည့်မည်</button>
            <button type="submit" name="above10" class="btn btn-success">အထက်ကြည့်မည်</button>
        </div>
    </form>
</div>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['usedate']) && isset($_POST['year'])) {
    $usedate = $_POST['usedate'];
    $year = $_POST['year'];

    if (isset($_POST['under10'])) {
        echo "<form id='redirectForm' method='POST' action='under10.php'>
                <input type='hidden' name='usedate' value='$usedate'>
                <input type='hidden' name='year' value='{$_POST['year']}'>
              </form>
              <script>document.getElementById('redirectForm').submit();</script>";
    }
    if (isset($_POST['above10'])) {
    echo "<form id='redirectForm' method='POST' action='above10.php'>
            <input type='hidden' name='usedate' value='$usedate'>
            <input type='hidden' name='year' value='{$_POST['year']}'>
          </form>
          <script>document.getElementById('redirectForm').submit();</script>";
}

}
?>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
