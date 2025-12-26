<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>sql injection</title>
</head>
<body>
    <form action="sql_logic.php" method="post">
        <label>enter the name:</label> <br>
        <input type="text" name="username"> <br><br>
        <input type="submit" name="search" value="search">
    </form>
</body>
</html>