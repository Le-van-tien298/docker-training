<!DOCTYPE html>
<html>

<head>
    <title>CSRF Test</title>
</head>

<body>
    <form method="POST" action="http://localhost:8080/delete_user.php">
        <input type="hidden" name="id" value="18">
        <input type="hidden" name="csrf_token" value="INVALID_TOKEN">
        <button type="submit">Delete</button>
    </form>
</body>

</html>