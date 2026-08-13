<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="pakicheck.php" method="post"> 
        <div class="container"> 
            <div class="flex-container"> 
                <h1 class="center">Login Form</h1> 
                <input type="text" name="username" placeholder="Username" required> 
                <input type="password" name="password" id="password" placeholder="Password" required> 
                <div class="options"> 
                    <div class="show-password"> 
                        <input type="checkbox" onclick="showpass()"> 
                        <label>Show Password</label> 
                    </div> <a href="forgot_password.html" class="forgot-password"> Forgot Password? </a> 
                </div> 
                <button type="submit">LOG IN</button> 
            </div> 
        </div>
    </form>
</body>
</html>