<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="stylesheet.css">
    <title>Login</title>
</head>
<body>
    <nav class="signupNav">

        <a href="index.php" class="tourlyLogo">
            <img src="../images/logo1.png">
        </a>
</nav>

    <main class="loginContainer">
        <section class="loginForm">
            
            <h1> Log in </h1>

        <form method="post" action="">
            <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Enter your username"required>
            <br>

            <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Password" required>
            <br>
                <button type="submit" name="submit">Login</button>
        </form>

        <p><a href="Tourlysignup.php">Saknar du konto?</a></p>
      </section>
    </main>
</body>
</html>