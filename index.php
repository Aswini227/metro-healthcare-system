<html>
<head>
    <title>Metro Healthcare System</title>
    <link rel="shortcut icon" type="image/x-icon" href="images/favicon.png" />
    <link rel="stylesheet" type="text/css" href="style1.css">
    <link href="https://fonts.googleapis.com/css?family=IBM+Plex+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
    <link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">

    <style>
        .form-control {
            border-radius: 0.75rem;
        }
        /* Custom UI Branding Overhaul */
        #mainNav {
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364) !important;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .register {
            background: #f8f9fa;
            border-radius: 1rem;
            padding: 3%;
        }
        .register-left {
            text-align: center;
            color: #fff;
            margin-top: 4%;
        }
        .btnRegister {
            background: #2c5364;
            color: #fff;
            border: none;
            border-radius: 1.5rem;
            padding: 2%;
            width: 50%;
            cursor: pointer;
            font-weight: 600;
        }
    </style>

    <script>
        // Custom password validation routine
        var validateMatch = function() {
            if (document.getElementById('password').value == document.getElementById('cpassword').value) {
                document.getElementById('message').style.color = '#28a745';
                document.getElementById('message').innerHTML = 'Secure Match';
            } else {
                document.getElementById('message').style.color = '#dc3545';
                document.getElementById('message').innerHTML = 'Mismatch';
            }
        }

        function restrictAlpha(event) {
            var code = event.keyCode;
            return ((code >= 65 && code <= 90) || code == 8 || code == 32);
        };

        function verifyLength() {
            var passField = document.getElementById("password");  
            if(passField.value.length < 6){  
                alert("Security policy: Password must contain at least 6 characters.");  
                return false;  
            }  
        }
    </script>
</head>

<body>
<nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
    <div class="container">
        <a class="navbar-brand js-scroll-trigger" href="#" style="margin-top: 5px; margin-left:-45px; font-family: 'IBM Plex Sans', sans-serif;">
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

<div class="container register" style="font-family: 'IBM Plex Sans', sans-serif; margin-top: 80px;">
    <div class="row">
        <div class="col-md-3 register-left" style="background: linear-gradient(to right, #2c5364, #203a43); border-radius: 1rem 0 0 1rem; padding: 20px;">
            <img src="https://image.ibb.co/n7oTvU/logo_white.png" alt="logo" style="width: 80px; margin-bottom: 20px;"/>
            <h3>Welcome Portal</h3>
            <p>Advanced Patient & Clinical Management System</p>
        </div>
        
        <div class="col-md-9 register-right" style="background: #fff; border-radius: 0 1rem 1rem 0; padding: 30px;">
            <ul class="nav nav-tabs nav-justified" id="myTab" role="tablist" style="width: 50%;">
                <li class="nav-item">
                    <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Patient</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Doctor</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="admin-tab" data-toggle="tab" href="#admin" role="tab" aria-controls="admin" aria-selected="false">Receptionist</a>
                </li>
            </ul>

            <div class="tab-content" id="myTabContent">
                <!-- Patient Registration Panel -->
                <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                    <h3 class="register-heading" style="margin-top: 20px; margin-bottom: 20px; color: #2c5364;">Patient Portal Registration</h3>
                    <form method="post" action="func2.php">
                        <div class="row register-form">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" placeholder="First Name *" name="fname" onkeydown="return restrictAlpha(event);" required/>
                                </div>
                                <div class="form-group">
                                    <input type="email" class="form-control" placeholder="Your Email Address *" name="email" required/>
                                </div>
                                <div class="form-group">
                                    <input type="password" class="form-control" placeholder="Create Password *" id="password" name="password" onkeyup="validateMatch();" required/>
                                </div>
                                <div class="form-group">
                                    <div class="maxl">
                                        <label class="radio inline"> 
                                            <input type="radio" name="gender" value="Male" checked>
                                            <span> Male </span> 
                                        </label>
                                        <label class="radio inline" style="margin-left: 15px;"> 
                                            <input type="radio" name="gender" value="Female">
                                            <span> Female </span> 
                                        </label>
                                    </div>
                                    <a href="index1.php" style="color: #2c5364; font-size: 13px;">Already registered? Login here</a>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" placeholder="Last Name *" name="lname" onkeydown="return restrictAlpha(event);" required/>
                                </div>
                                <div class="form-group">
                                    <input type="tel" minlength="10" maxlength="10" name="contact" class="form-control" placeholder="Phone Number *" required/>
                                </div>
                                <div class="form-group">
                                    <input type="password" class="form-control" id="cpassword" placeholder="Confirm Password *" name="cpassword" onkeyup="validateMatch();" required/>
                                    <span id="message" style="font-size: 12px; font-weight: bold;"></span>
                                </div>
                                <input type="submit" class="btnRegister" name="patsub1" onclick="return verifyLength();" value="Register Account"/>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Doctor Login Panel -->
                <div class="tab-pane fade show" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                    <h3 class="register-heading" style="margin-top: 20px; margin-bottom: 20px; color: #2c5364;">Doctor Secure Authentication</h3>
                    <form method="post" action="func1.php">
                        <div class="row register-form">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" placeholder="Doctor Username *" name="username3" onkeydown="return restrictAlpha(event);" required/>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="password" class="form-control" placeholder="Password *" name="password3" required/>
                                </div>
                                <input type="submit" class="btnRegister" name="docsub1" value="Sign In"/>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Receptionist / Admin Login Panel -->
                <div class="tab-pane fade show" id="admin" role="tabpanel" aria-labelledby="admin-tab">
                    <h3 class="register-heading" style="margin-top: 20px; margin-bottom: 20px; color: #2c5364;">Receptionist Authentication</h3>
                    <form method="post" action="func3.php">
                        <div class="row register-form">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" placeholder="Admin Username *" name="username1" onkeydown="return restrictAlpha(event);" required/>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="password" class="form-control" placeholder="Password *" name="password2" required/>
                                </div>
                                <input type="submit" class="btnRegister" name="adsub" value="Sign In"/>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
</body>
</html>