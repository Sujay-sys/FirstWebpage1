<?php

$fname = isset($_GET['name']) ? htmlspecialchars($_GET['name']) : "User";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="./css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{
            background-image: url('wp14199750.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }
        .card {
            margin-top: 100px;
            width: 600px;
            background-color: aquamarine;
        }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center">
        <div class="card shadow-lg rounded">
            <div class="card-header text-white" style="background-color: rgb(16, 122, 7);">
                <h2>Welcome, <?php echo $fname; ?>!</h2>
            </div>
            <div class="card-body">
                <p>You have successfully registered.</p>
                <a href="index4.html" class="btn btn-primary">Go Back to Form</a>
            </div>
        </div>
    </div>
</body>
</html>
