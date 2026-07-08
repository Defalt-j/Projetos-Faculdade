<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.3.1/css/all.css">

    <link rel="stylesheet" href="../CSS/Estilo.css">
    <title>ChefHouse - Receitas e Gastronomia</title>
    <link rel="icon" href="../Imagens/chefhat.png">
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-md navbar-light bg-light fixed-top">
        <div class="container">
            <a href="home.php" class="navbar-brand font-weight-bold text-danger">
                <img src="../Imagens/chefhat.png" width="40"> ChefHouse
            </a>
            <button class="navbar-toggler" data-toggle="collapse" data-target="#nav-principal">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="nav-principal">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item"><a href="#receitas" class="nav-link">Receitas</a></li>
                    <li class="nav-item"><a href="#dicas" class="nav-link">Dicas</a></li>
                    <li class="nav-item"><a href="#busca" class="nav-link">Buscar</a></li>
                    <li class="nav-item"><a href="#contato" class="nav-link">Contato</a></li>

                    <?php if (isset($_SESSION['usuario'])): ?>
                    <li class="nav-item nav-link font-weight-bold ml-3 text-danger">
                        Olá,
                        <?php echo $_SESSION['usuario']; ?>!
                    </li>
                    <li class="nav-item">
                        <a href="../PHP/logout.php" class="nav-link btn btn-outline-danger ml-3">Sair</a>
                    </li>
                    <?php else: ?>
                    <li class="nav-item">
                        <a href="../HTML/login.html" class="nav-link btn btn-outline-danger ml-3">Entrar</a>
                    </li>
                    <li class="nav-item">
                        <a href="../HTML/cadastro.html" class="nav-link btn btn-outline-danger ml-3">Cadastre-se</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Carrossel - Pratos do Dia -->
    <section id="home" class="mt-5 pt-4">
        <div id="carousel-pratos" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner">

                <div class="carousel-item active text-center">
                    <img src="../Imagens/Peixe.jpg" class="d-block w-100" alt="Prato do dia 1">
                    <div class="carousel-caption d-none d-md-block">
                        <h2>Peixe Assado</h2>
                        <p>Perfeito para um jantar leve e sofisticado.</p>
                        <a href="../HTML/receita-peixe.html">Ver Receita</a>
                    </div>
                </div>

                <div class="carousel-item text-center">
                    <img src="../Imagens/massa.jpg" class="d-block w-100" alt="Prato do dia 2">
                    <div class="carousel-caption d-none d-md-block">
                        <h2>Macarrão Tradicional</h2>
                        <p>Uma opção saudável e deliciosa!</p>
                        <a href="../HTML/receita-massa.html">Ver Receita</a>
                    </div>
                </div>

                <div class="carousel-item text-center">
                    <img src="../Imagens/frango.jpg" class="d-block w-100" alt="Prato do dia 3">
                    <div class="carousel-caption d-none d-md-block">
                        <h2>Frango Temperado</h2>
                        <p>Sabores intensos e irresistíveis.</p>
                        <a href="../HTML/receita-frango.html">Ver Receita</a>
                    </div>

                </div>

                <a class="carousel-control-prev" href="#carousel-pratos" role="button" data-slide="prev">
                    <i class="fas fa-chevron-left fa-2x text-dark"></i>
                </a>
                <a class="carousel-control-next" href="#carousel-pratos" role="button" data-slide="next">
                    <i class="fas fa-chevron-right fa-2x text-dark"></i>
                </a>
            </div>
    </section>

    <!-- Seção de Receitas Rápidas -->
    <section id="receitas" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-4 text-danger">Receitas Rápidas</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <img src="../Imagens/Tapioca.jpg" class="card-img-top" alt="Tapioca Recheada">
                        <div class="card-body">
                            <h5 class="card-title">Tapioca Recheada</h5>
                            <p class="card-text">Uma receita simples e nutritiva para o café da manhã.</p>
                            <a href="../HTML/receita-tapioca.html" class="btn btn-danger btn-block">Ver Receita</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <img src="../Imagens/panqueca.jpg" class="card-img-top" alt="Panqueca de Banana">
                        <div class="card-body">
                            <h5 class="card-title">Panqueca de Banana</h5>
                            <p class="card-text">Prática, saudável e feita em poucos minutos.</p>
                            <a href="../HTML/receita-panqueca.html" class="btn btn-danger btn-block">Ver Receita</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <img src="../Imagens/Omelete.jpg" class="card-img-top" alt="Omelete de Legumes">
                        <div class="card-body">
                            <h5 class="card-title">Omelete de Legumes</h5>
                            <p class="card-text">Colorida e cheia de sabor, pronta em 10 minutos!</p>
                            <a href="../HTML/receita-omelete.html" class="btn btn-danger btn-block">Ver Receita</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Dicas de Cozinha -->
    <section id="dicas" class="py-5">
        <div class="container">
            <h2 class="text-center mb-4 text-danger">Dicas de Cozinha</h2>
            <div class="row">
                <div class="col-md-6">
                    <h4><i class="fas fa-lightbulb"></i> Use ervas frescas!</h4>
                    <p>Elas elevam o sabor dos pratos e trazem um toque gourmet à sua refeição.</p>
                </div>
                <div class="col-md-6">
                    <h4><i class="fas fa-clock"></i> Organize os ingredientes antes</h4>
                    <p>Deixe tudo pronto antes de começar — isso agiliza o preparo e evita erros.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Busca por ingredientes -->
    <section id="busca" class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="text-danger mb-4">Busque receitas por ingrediente</h2>
            <form class="form-inline justify-content-center">
                <input class="form-control mr-2 w-50" type="search" placeholder="Ex: frango, batata, arroz..."
                    aria-label="Buscar">
                <button class="btn btn-danger" type="submit">Buscar</button>
            </form>
        </div>
    </section>

    <!-- Rodapé -->
    <footer id="contato" class="bg-dark text-light text-center py-4">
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
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>
</body>

</html>