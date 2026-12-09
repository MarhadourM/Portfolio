<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matthieu Marhadour — Portfolio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- Thème : remplacer theme-simple.css par un autre fichier de thème pour changer le style -->
    <link rel="stylesheet" href="css/theme-simple.css">
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="barre-navigation">
        <div class="logo-mm"><a href="home">MM</a></div>

        <div class="groupe-liens">
            <a href="home" class="bouton-menu <?php echo ($page === 'home') ? 'actif' : ''; ?>">Accueil</a>
            <a href="competences" class="bouton-menu <?php echo ($page === 'competences') ? 'actif' : ''; ?>">Compétences</a>
            <a href="projets" class="bouton-menu <?php echo ($page === 'projets') ? 'actif' : ''; ?>">Projets</a>
            <a href="parcours" class="bouton-menu <?php echo ($page === 'parcours') ? 'actif' : ''; ?>">Parcours</a>
            <a href="contact" class="bouton-menu <?php echo ($page === 'contact') ? 'actif' : ''; ?>">Contact</a>
        </div>
    </nav>
