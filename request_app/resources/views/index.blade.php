<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Request-App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Barre de navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="fas fa-envelope"></i> Request App</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-home"></i> Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-list"></i> Mes Requêtes</a></li>
                    <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-user-shield"></i> Admin</a></li>
                    <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-info-circle"></i> About</a></li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-light text-primary" href="login.html">
                            <i class="fas fa-sign-in-alt"></i> Connexion</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contenu principal -->
    <div class="container text-center mt-5">
        <h2 class="mb-4 text-primary">Bienvenue sur Request-App</h2>
        <p>Je suis nouveau : <a href="register.html" class="fw-bold"><i class="fas fa-user-plus"></i> Créer un compte</a></p>
        <p>Je suis étudiant : <a href="login.html" class="fw-bold"><i class="fas fa-sign-in-alt"></i> Connectez-vous</a></p>
    </div>

    <!-- Pied de page -->
    <footer class="text-center mt-5 py-3 bg-primary text-white">
        <p>&copy; CASI 2024 - 2025 | Développement Backend</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>