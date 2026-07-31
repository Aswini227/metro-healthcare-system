<?php
include("header.php");
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link href="https://fonts.googleapis.com/css?family=IBM+Plex+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta/css/bootstrap.min.css" integrity="sha384-/Y6pD6FV/Vv2HJnA6t+vslU6fwYXjCFtcEpHbNJ0lyAFsXTsjBbfaDjzALeQsN6M" crossorigin="anonymous">
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
    <link href="font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="style2.css">
  </head>

  <style type="text/css">
    #inputbtn:hover { cursor: pointer; }
    .card {
        background: #f8f9fa;
        border-radius: 1rem;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        border: none;
    }
    #mainNav {
        background: linear-gradient(135deg, #0f2027, #203a43, #2c5364) !important;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .btn-primary {
        background-color: #2c5364;
        border-color: #2c5364;
        border-radius: 1.5rem;
        padding: 8px 30px;
        font-weight: 600;
    }
    .btn-primary:hover {
        background-color: #1f3540;
        border-color: #1f3540;
    }
  </style>

  <body style="background: linear-gradient(135deg, #0f2027, #203a43, #2c5364); background-size: cover; min-height: 100vh;">
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
      <div class="container">
        <a class="navbar-brand js-scroll-trigger" href="index.php" style="margin-top: 5px; margin-left:-45px; font-family: 'IBM Plex Sans', sans-serif;">
            <h4><i class="fa fa-medkit" aria-hidden="true"></i>&nbsp METRO HEALTHCARE</h4>
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarResponsive">
          <ul class="navbar-nav ml-auto">
            <li class="nav-item" style="margin-right: 30px;">
              <a class="nav-link js-scroll-trigger" href="index.php" style="color: white; font-family: 'IBM Plex Sans', sans-serif;"><h6>HOME</h6></a>
            </li>
            <li class="nav-item" style="margin-right: 30px;">
              <a class="nav-link js-scroll-trigger" href="services.html" style="color: white; font-family: 'IBM Plex Sans', sans-serif;"><h6>ABOUT US</h6></a>
            </li>
            <li class="nav-item">
              <a class="nav-link js-scroll-trigger" href="contact.html" style="color: white; font-family: 'IBM Plex Sans', sans-serif;"><h6>CONTACT</h6></a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <div class="container-fluid" style="margin-top:90px; margin-bottom:60px; color:#34495E;">
      <div class="row align-items-center">
        
        <div class="col-md-7 text-center" style="padding-left: 100px;">
           <div style="-webkit-animation: mover 2s infinite alternate; animation: mover 1.5s infinite alternate;">
             <img src="images/ambulance1.png" alt="Ambulance" style="width: 25%; margin-top: 80px; margin-bottom:15px">
         </div>
         <div style="color: white; margin-top: 20px;">
              <h3 style="font-family: 'IBM Plex Sans', sans-serif; font-weight: 300; letter-spacing: 1px;">We are here for your health & care!</h3>
         </div>
        </div>

        <div class="col-md-4" style="margin-top: 3%;">
          <div class="card" style="font-family: 'IBM Plex Sans', sans-serif;">
            <div class="card-body p-4">
              <center>
                <i class="fa fa-hospital-o fa-3x" aria-hidden="true" style="color:#2c5364"></i>
                <br>
                <h3 style="margin-top: 8%; color: #2c5364; font-weight: 600;">Patient Login</h3><br>
                
                <form class="form-group" method="POST" action="func.php">
                  <div class="row align-items-center" style="margin-top: 5%">
                    <div class="col-md-4 text-left"><label style="font-size: 14px; font-weight: bold;">Email-ID:</label></div>
                    <div class="col-md-8"><input type="text" name="email" class="form-control" placeholder="Enter email ID" required style="border-radius: 0.75rem;"/></div>
                    
                    <div class="col-md-4 text-left" style="margin-top: 6%"><label style="font-size: 14px; font-weight: bold;">Password:</label></div>
                    <div class="col-md-8" style="margin-top: 6%"><input type="password" class="form-control" name="password2" placeholder="Enter password" required style="border-radius: 0.75rem;"/></div>
                  </div>

                  <div class="row" style="margin-top: 8%">
                   <div class="col-md-12 text-center">
                      <input type="submit" id="inputbtn" name="patsub" value="Secure Login" class="btn btn-primary">
                   </div> 
                  </div>
                </form>
              </center>
            </div>
          </div>
        </div>

      </div>
    </div>

    <!-- Optional JavaScript -->
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js" integrity="sha384-b/U6ypiBEHpOf/4+1nzFpr53nxSS+GLCkfwBdFNTxtclqqenISfwAzpKaMNFNmj4" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta/js/bootstrap.min.js" integrity="sha384-h0AbiXch4ZDo7tp9hKZ4TsHbi047NrKGLO3SEJAg45jXxnGIfYzk4Si90RDIqNm1" crossorigin="anonymous"></script>
  </body>
</html>