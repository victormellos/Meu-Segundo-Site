<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Se cadastre</title>
</head>
<body>
    <form action=<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?> method ="post">
    <div class="sign-box">
        <div class="titulo"><h4>Realize seu cadastro!</h4></div>

        Nome: <input type="text" name="username"><br>

        Email: <input type="text" name="email"><br>

        Senha: <input type="password" name="senha"><br>

        Confirmar Senha: <input type="password" name="confirmar_senha"><br>

        <input type="submit" value="login">
        </div>
    </form>
</body>



</html>

<?php
if ($_SERVER['REQUEST_METHOD'] == "POST")
    {
        if (isset($_POST["username"]))
            {
            if ($_POST["senha"] == $_POST["confirmar_senha"])
            {

                $_SESSION['username'] = htmlspecialchars($_POST["username"]);    

            }
            }

    }

?>