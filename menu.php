<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/styles/app.css">
    <title>le menu</title>
</head>

<body>
    <nav class="menu">
        <img src="assets/images/logo/logo_orange.jpg" alt="Logo" class="logo">
        <ul>
            <li id="acceuil1" class="">
                <a href="index.php">Accueil</a>
            </li>
            <li id="produit1" class="">
                <a href="produit.php">Produits</a>
            </li>

            <li id="activite1" class="">
                <a href="activite.php">Nos Actions</a>
            </li>
            <li id="apropos1" class="">
                <a href="apropos.php">A Propos</a>
            </li>
            <li id="contact1" class="">
                <a href="contact.php">Contact</a>
            </li>
        </ul>
    </nav>
    <script>
        const links = document.querySelectorAll(" li a");
        const currentPage = window.location.pathname.split("/").pop();

        links.forEach(link => {
            if (link.getAttribute("href") === currentPage) {
                link.parentElement.classList.add("active");
            }
        });
    </script>
</body>

</html>