<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
</head>
<body>
    <h2>User Login</h2>
    <form method="POST" action="login.php">
        <input type="email" name="email" placeholder="User Email" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <input type="hidden" name="login_type" value="user">
        <button type="submit">Login as User</button>
    </form>
</body>
</html>
