<?php
$fullname = $_POST['fullname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$gender = $_POST['gender'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Application Submitted</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            padding: 20px;
        }
        .box {
            background: white;
            padding: 25px;
            width: 450px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0 0 10px #888;
        }
        h2 {
            text-align: center;
            color: #007bff;
        }
        p {
            font-size: 18px;
            line-height: 1.5;
        }
        .label {
            font-weight: bold;
        }
    </style>

</head>
<body>

    <div class="box">
        <h2>Application Details</h2>

        <p><span class="label">Full Name:</span> <?php echo $fullname; ?></p>
        <p><span class="label">Email:</span> <?php echo $email; ?></p>
        <p><span class="label">Phone:</span> <?php echo $phone; ?></p>
        <p><span class="label">Gender:</span> <?php echo $gender; ?></p>
    </div>

</body>
</html>