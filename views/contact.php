<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - CorseVoyage</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex flex-col bg-[url('/testa/views/image_dev3.jpg')] bg-cover bg-center bg-no-repeat">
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
            
            <?php if (isset($_SESSION['email']) && !empty($_SESSION['email'])): ?>
                <span class="text-white font-semibold"><?= htmlspecialchars(explode('@', $_SESSION['email'])[0]) ?></span>
                <a href="index.php?page=logout" class="hover:underline text-white">Déconnexion</a>
            <?php else: ?>
                <a href="index.php?page=login" class="hover:underline text-white">Connexion</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="flex-grow flex flex-col justify-center items-center p-6">

    <h2 class="text-3xl font-bold text-white mb-6">Contactez-nous</h2>

    <?php if (!empty($success)): ?>
        <p class="bg-green-600 text-white px-4 py-2 rounded mb-4">
            <?= $success ?>
        </p>
    <?php endif; ?>

    <form method="POST" class="w-full max-w-xl bg-white rounded-lg shadow p-6 flex flex-col gap-4">

        <div>
            <label class="block font-semibold mb-1">Nom :</label>
            <input type="text" name="nom" placeholder="Votre nom" class="w-full border p-2 rounded" required>
        </div>

        <div>
            <label class="block font-semibold mb-1">Email :</label>
            <input type="email" name="email" placeholder="Votre email" class="w-full border p-2 rounded" required>
        </div>

        <div>
            <label class="block font-semibold mb-1">Sujet :</label>
            <input type="text" name="sujet" placeholder="Sujet du message" class="w-full border p-2 rounded" required>
        </div>

        <div>
            <label class="block font-semibold mb-1">Message :</label>
            <textarea name="message" placeholder="Écrivez votre message..." class="w-full border p-2 rounded h-32" required></textarea>
        </div>

        <button class="bg-gray-800 text-white font-semibold px-6 py-3 rounded w-full hover:bg-gray-900 transition">
            Envoyer
        </button>

    </form>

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
            // On descend → cacher header
            header.classList.remove("header-visible");
            header.classList.add("header-hidden");
        } else {
            // On monte → montrer header
            header.classList.remove("header-hidden");
            header.classList.add("header-visible");
        }

        lastScroll = currentScroll;
    });
</script>

</body>
</html>
