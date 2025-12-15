<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - CorseVoyage</title>
    <script src="https://cdn.tailwindcss.com"></script>

  <style>
       
        .header-hidden {
            transform: translateY(-100%);
            transition: transform 0.3s ease;
        }
        .header-visible {
            transform: translateY(0);
            transition: transform 0.3s ease;
        }
    </style>
</head>

<body class="min-h-screen flex flex-col bg-[url('/testa/views/image5.jpg')] bg-cover bg-center bg-no-repeat">

<header id="mainHeader"
        class="fixed top-0 left-0 w-full bg-gray-900 text-white p-4 shadow z-50 header-visible">

    <div class="max-w-7xl mx-auto flex justify-between items-center">
        <h1 class="text-xl font-bold">
            <a href="index.php?page=acceuil" class="hover:underline">CorseVoyage</a>
        </h1>

        <nav class="space-x-4 font-semibold flex items-center">
            <a href="index.php?page=vols" class="hover:underline text-white">Vols</a>
            <a href="index.php?page=hotels" class="hover:underline text-white">Hôtels</a>
            <a href="index.php?page=restaurants" class="hover:underline text-white">Restaurants</a>
            <a href="index.php?page=contact" class="hover:underline text-white">Contact</a>
            
            <?php if (isset($_SESSION['email']) && !empty($_SESSION['email'])): ?>
                <span class="text-white font-semibold"><?= htmlspecialchars(explode('@', $_SESSION['email'])[0]) ?></span>
                <a href="index.php?page=logout" class="hover:underline text-white">Déconnexion</a>
            <?php else: ?>
                <a href="index.php?page=login" class="hover:underline text-white">Connexion</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<div class="h-20"></div>

<main class="flex-grow flex justify-center items-center p-6">

    <div class="bg-white/90 backdrop-blur-lg shadow-xl rounded-2xl p-8 w-full max-w-md">

        <h2 class="text-3xl font-bold text-center mb-6 text-gray-900">
            Connexion
        </h2>

        <?php if (isset($error) && !empty($error)): ?>
            <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6 text-sm">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <a href="#" class="flex items-center justify-center gap-3 bg-black text-white font-semibold py-3 rounded-lg hover:bg-green-700 transition mb-4">
            <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-5" />
            Continuer avec Google
        </a>

        <div class="text-center text-gray-500 mb-4">ou</div>

        <form method="POST" action="index.php?page=login_action" class="space-y-4">

            <div>
                <label class="font-semibold">Adresse email</label>
                <input type="email" name="email" required
                       class="w-full bg-gray-100 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-700">
            </div>

            <div>
                <label class="font-semibold">Mot de passe</label>
                <input type="password" name="password" required
                       class="w-full bg-gray-100 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-700">
            </div>

            <button class="w-full bg-gray-900 text-white py-3 rounded-lg font-semibold hover:bg-gray-700 transition">
                Se connecter
            </button>
        </form>

        <p class="text-center mt-4 text-sm">
            Pas de compte ?
            <a href="index.php?page=register" class="text-blue-600 hover:underline font-semibold">Créer un compte</a>
        </p>

    </div>

</main>

<footer class="bg-gray-900 text-white py-16 mt-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 mb-12">
            <div>
                <h2 class="text-2xl font-bold mb-4 text-blue-400">🌴 CorseVoyage</h2>
                <p class="text-gray-400 text-sm leading-relaxed">
                    Votre partenaire de confiance pour découvrir les merveilles de la Corse. Réservez vols, hôtels et restaurants en toute sérénité.
                </p>
                <div class="flex gap-4 mt-4">
                    <a href="#" class="text-gray-400 hover:text-blue-400 transition">📱 Facebook</a>
                    <a href="#" class="text-gray-400 hover:text-blue-400 transition">🐦 Twitter</a>
                    <a href="#" class="text-gray-400 hover:text-blue-400 transition">📸 Instagram</a>
                </div>
            </div>
            <div>
                <h3 class="font-bold mb-4 text-lg">Assistance</h3>
                <ul class="text-gray-400 text-sm space-y-2">
                    <li><a href="#" class="hover:text-blue-400 transition">Centre d'aide</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Gérez vos réservations</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Service Client 24/7</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">FAQ</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Nous contacter</a></li>
                </ul>
            </div>
            <div>
                <h3 class="font-bold mb-4 text-lg">À Découvrir</h3>
                <ul class="text-gray-400 text-sm space-y-2">
                    <li><a href="index.php?page=vols" class="hover:text-blue-400 transition">Nos Vols</a></li>
                    <li><a href="index.php?page=hotels" class="hover:text-blue-400 transition">Nos Hôtels</a></li>
                    <li><a href="index.php?page=restaurants" class="hover:text-blue-400 transition">Nos Restaurants</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Offres Spéciales</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Guides de Voyage</a></li>
                </ul>
            </div>
            <div>
                <h3 class="font-bold mb-4 text-lg">Partenaires</h3>
                <ul class="text-gray-400 text-sm space-y-2">
                    <li><a href="#" class="hover:text-blue-400 transition">Extranet Partenaires</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Ajouter un établissement</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Programme d'affiliation</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Devenir partenaire</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">B2B Solutions</a></li>
                </ul>
            </div>
            <div>
                <h3 class="font-bold mb-4 text-lg">Légal</h3>
                <ul class="text-gray-400 text-sm space-y-2">
                    <li><a href="#" class="hover:text-blue-400 transition">Conditions d'utilisation</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Politique de confidentialité</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Gestion des cookies</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Mentions légales</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Accessibilité</a></li>
                </ul>
            </div>
        </div>

        <div class="bg-blue-900 rounded-lg p-8 mb-12">
            <h3 class="text-xl font-bold mb-2">✉️ Recevez nos meilleures offres</h3>
            <p class="text-gray-300 mb-4">Inscrivez-vous à notre newsletter pour recevoir nos promotions exclusives</p>
            <form class="flex gap-2">
                <input type="email" placeholder="Votre email" class="flex-1 px-4 py-2 rounded-lg text-gray-900" required>
                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg font-semibold transition">
                    S'abonner
                </button>
            </form>
        </div>

        <hr class="border-gray-700 mb-8">
        <div class="flex flex-col md:flex-row justify-between items-center text-gray-400 text-sm">
            <p>© 2025 CorseVoyage - Tous droits réservés</p>
            <p class="mt-4 md:mt-0">
                Devise: <span class="font-bold text-white">EUR €</span> | 
                Langue: <span class="font-bold text-white">Français</span>
            </p>
            <p class="mt-4 md:mt-0">
                ⭐ Nous contacter: <span class="font-bold text-blue-400">contact@corsevoyage.fr</span>
            </p>
        </div>
    </div>
</footer>


<script>
    let lastScroll = 0;
    const header = document.getElementById("mainHeader");

    window.addEventListener("scroll", () => {
        let currentScroll = window.pageYOffset;

        if (currentScroll > lastScroll) {
            header.classList.add("header-hidden");
        } else {
            header.classList.remove("header-hidden");
        }

        lastScroll = currentScroll;
    });
</script>

</body>
</html>
