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

    <link rel="stylesheet" type="text/css" href="./sample.css" />
    <title>EMS | ADMIN-LOGIN</title>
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
            <!-- navbar starts Here -->

            <nav class="navbar navbar-expand-md navbar-light">
                <a class="navbar-brand" href="#">
            <img src="process/images/Logo.png" alt="Logo" style="height:50px; margin-right:8px;">စီမံရေးရာဌာန ၊ ကွန်ပျူတာတက္ကသိုလ်(မုံရွာ)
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
               
              </div>
            </nav>

            <!-- navbar Ends Here -->
          </div>
        </div>
      </div>
    </div>
    <div class="section">
      <div class="absolute-center">
        <div class="section">
          <div class="container">
            <div class="row">
              <div class="col-12">
                <!-- Login Section starts Here -->

                <div class="loginbox">
                  <h1>အကောင့်သို့ဝင်ရန်</h1>
                  <form action="process/aprocess.php" method="POST">
                    <label>အမည်</label>
                    <input
                      type="text"
                      name="mailuid"
                      placeholder="အမည်ကို ရိုက်ထည့်ပါ"
                      required="required"
                    />
                    <label>စကားဝှက်</label>
                    <input
                      type="password"
                      name="pwd"
                      placeholder="စကားဝှက်ထည့်ပါ"
                      required="required"
                    />
                    <input type="submit" name="Login-submit" value="ဝင်ရောက်မည်">
                  </form>
                </div>

                <!-- Login form Ends Here -->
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
  </body>
</html>

<?php
if (isset($_GET['error'])) {
    $error = htmlspecialchars($_GET['error']);
    echo "<script>alert('$error');</script>";
}
?>
