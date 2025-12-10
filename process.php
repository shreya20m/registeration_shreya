<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Details</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="container">
        <h1>Submitted Details</h1>

        <p><strong>Name:</strong> <?php echo $_POST["name"]; ?></p>
        <p><strong>Email:</strong> <?php echo $_POST["email"]; ?></p>
        <p><strong>Phone:</strong> <?php echo $_POST["phone"]; ?></p>
         <p><strong>Gender:</strong> <?php echo $_POST["gender"]; ?></p>
        <p><strong>Course:</strong> <?php echo $_POST["course"]; ?></p>

        <br>
        <a class="btn" href="index.html">Go Back</a>
    </div>
</body>
</html>
