<?php
include_once("./connection.php");

ini_set('display_errors', 1);
error_reporting(E_ALL);

if(isset($_POST['submit'])){
    
    $fname     = $_POST['fname'];
    $lname     = $_POST['lname'];
    $email     = $_POST['email'];
    $contact   = $_POST['contact'];
    $district  = $_POST['district'];
    $gender    = $_POST['gender'];
    $password  = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    $hobbies=isset($_POST['hobby'])? implode(",", $_POST['hobby']): "" ;
    if($password != $cpassword){
        echo "<script>
                alert('Passwords do not match!');
                window.history.back();
              </script>";
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO register(fname, lname, contact, email, password, district, hobbies, gender)
            VALUES('$fname', '$lname', '$contact', '$email', '$hashed_password', '$district', '$hobbies', '$gender')";

    if($conn->query($sql) === TRUE){
        echo "<script>
                alert('Registration Successful');
                window.location='web.php';
              </script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        body{
            background-image: url(wp14199750.jpg);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }
    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <link href="./css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-sm bg-dark navbar-dark">
        <div class="container fluid">
            <a class="navbar-brand" href="#">Logo</a>
            <button class="navbar-toggler"type="button"data-bs-toggle="collapse"
             data-bs-target="#collapsibleNavbar">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="collapsibleNavbar">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="https://youtube.com/">Link</a>

                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="https://www.google.com">Link</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="https://www.pinterest.com">Link</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container card mt-5 mb-3 shadow-lg rounded" style="width:600px; background-color: aquamarine;">
    <div class="card">
        <div class="card-header text-white " style="background-color: rgb(16, 122, 7);">
            <h2>Registration</h2>
        </div>
        <div class="card-body">
    <div class="container mt-5">
        <form action="register.php" method="post">
            <div class="mb-3">
                <label for="" class="form-label">First Name</label>
                <input type="text"class="form-control" name="fname" id="fname" placeholder="Enter your First Name" required>
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Last Name</label>
                <input type="text"class="form-control" id="lname" name="lname" placeholder="Enter your Last Name" required>
            </div>
             <div class="mb-3">
                <label for="" class="form-label">Email</label>
                <input type="email"class="form-control" id="email" name="email" placeholder="Enter your Email" required>
            </div>
             <div class="mb-3">
                <label for="" class="form-label">Contact</label>
                <input type="tel"class="form-control"  id= "contact" name="contact" placeholder="Enter your Mobile number" required maxlength="10">
            </div>

            <div class="mb-3">
                <label for="dist"> Select district</label>
                    <select name="district" class="form-control" required>
                        <option value="" >---Select---</option>
                        <option value="WEST TRIPURA" >WEST TRIPURA</option>
                        <option value="DHALAI" >DHALAI</option>
                        <option value="UNAKOTI" >UNAKOTI</option>
                        <option value="SOUTH TRIPURA" >SOUTH TRIPURA</option>
                        <option value="SEPAHIJALA" >SEPAHIJALA</option>
                        <option value="NORTH TRIPURA" >NORTH TRIPURA</option>
                        <option value="GOMATI" >GOMATI</option>
                        <option value="KHOWAI" >KHOWAI</option>
                    </select>
            </div>

            <div class="form-check">
                <label for="Hobby">Select Hobby</label><br>
                <input type="checkbox" class="form-check-input" name="hobby[]" id="Art" value="Art">
                <label for="Art"
                class="form-input-label">Art</label>
            </div>
                        <div class="form-check">
                <input type="checkbox" class="form-check-input" name="hobby[]" id="Music" value="Music">
                <label for="Music"
                class="form-input-label">Music</label>
            </div>
                        <div class="form-check">
                <input type="checkbox" class="form-check-input" name="hobby[]" id="Dance" value="Dance">
                <label for="Dance"
                class="form-input-label">Dance</label>
            </div>
                        <div class="form-check">
                <input type="checkbox" class="form-check-input" name="hobby[]" id="Others" value="Others">
                <label for="Others"
                class="form-input-label">Others</label>
            </div>
            <label for="gender">Select Your Gender</label><br>
            <div class="form-check">
                <input type="radio" class="form-check-input" name="gender" id="Male" value="Male" required>
                <label for="Male"
                class="form-input-label">Male</label>
            </div>
            <div class="form-check">
                <input type="radio" class="form-check-input" name="gender" id="Female" value="Female">
                <label for="Female"
                class="form-input-label">Female</label>
            </div>
            <br>
           
             <div class="mb-3">
                <label for="" class="form-label">Password</label>
                <input type="password"class="form-control shadow-sm" id="password"  placeholder="Enter your Password" name="password" required>
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Confirm Password</label>
                <input type="password"class="form-control shadow-sm" id="cpassword" onchange="checkPassword()" name="cpassword" placeholder="Enter your Confirmed Password" required>
            </div>
            <div class="card-footer">
            <button type="submit" name="submit" class="btn btn-success">Submit</button>
            <a href="#" class="ms-3">Already Registered? Login</a>
        </div>
        </form>
            </div>
        </div>
    </div> 
 </div>
 </div>

        <script src="./js/bootstrap.bundle.min.js" ></script>
        <script>

            function checkPassword(){
                let pass=document.getElementById("password").value;
                let cpass=document.getElementById("cpassword").value;

                if(pass!==cpass){
                    alert("Password does not match!!");
                }
            }
        </script>
</body>
</html>