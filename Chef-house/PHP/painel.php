<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../HTML/login.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.3.1/css/all.css">
    <link rel="stylesheet" href="../CSS/estilo.css">

    <title>Painel | ChefHouse</title>
    <link rel="icon" href="../Imagens/chefhat.png">
</head>

<nav class="navbar navbar-expand-md navbar-light bg-light fixed-top">
    <div class="container">
        <a href="../PHP/home.php" class="navbar-brand font-weight-bold text-danger">
            <img src="../Imagens/chefhat.png" width="40"> ChefHouse
        </a>

        <div class="collapse navbar-collapse" id="nav-principal">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item nav-link font-weight-bold ml-3 text-danger">
                    Olá, <?php echo $_SESSION['usuario']; ?>!
                </li>
                <li class="nav-item">
                    <a href="../PHP/home.php" class="nav-link btn btn-outline-danger ml-3">Home</a>
                </li>
                <li class="nav-item">
                    <a href="logout.php" class="nav-link btn btn-outline-danger ml-3">Sair</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container text-center py-5" style="margin-top: 80px;">
    <h1 class="text-danger mb-4">Painel do Usuário</h1>

    <div class="card p-4 mx-auto" style="max-width: 600px;">
        <h3 class="card-title">Bem-vindo(a), <?php echo $_SESSION['usuario']; ?>!</h3>
        <p class="card-text">Você está logado no sistema ChefHouse e tem acesso total aos recursos.</p>
        <hr>
        <p>Selecione uma opção:</p>
        <div class="d-flex justify-content-center">
            <a href="../PHP/home.php" class="btn btn-outline-danger mx-2">Ver Receitas</a>
            <a href="logout.php" class="btn btn-dark mx-2">Sair</a>
        </div>
    </div>
</main>

<footer id="contato" class="bg-dark text-light text-center py-4 fixed-bottom">
    <div class="container">
        <p>&copy; 2025 ChefHouse - Receitas e Gastronomia. Todos os direitos reservados.</p>
        <div>
            <a href="#"><i class="fab fa-facebook fa-lg text-light mx-2"></i></a>
            <a href="#"><i class="fab fa-instagram fa-lg text-light mx-2"></i></a>
            <a href="#"><i class="fab fa-youtube fa-lg text-light mx-2"></i></a>
        </div>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>
</body>

</html>