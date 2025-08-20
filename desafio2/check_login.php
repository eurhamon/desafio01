<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Verificação de Login</title>
</head>

<body>
    <?php
    if (isset($_POST['admin']) && isset($_POST['admin123'])) {
            $username = $_POST['admin'];
            $password = $_POST['admin123'];

            if ($username === 'admin' && $password === 'admin123') {
                $_SESSION['loggedin'] = true;
            echo '<div class="container"><p class="error">login bem sucedido</p></div>';
            } else {
                echo '<div class="container"><p class="error">Usuário ou senha incorretos!</p></div>';
            }
        }
    ?>
</body>

</html>