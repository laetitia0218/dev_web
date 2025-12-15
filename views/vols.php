<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Vols - CorseVoyage</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .header-hidden { transform: translateY(-100%); transition: transform 0.3s ease; }
        .header-visible { transform: translateY(0); transition: transform 0.3s ease; }

        body {
            background: linear-gradient(135deg, rgba(26,150,114,0.3), rgba(10,120,180,0.3)), url('/testa/views/image5.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .input-chic {
            border: 1px solid #a7f3d0;
            border-radius: 12px;
            padding: 0.75rem 1rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            background-color: rgba(255,255,255,0.8);
        }
        .input-chic:focus {
            outline: none;
            border-color: #22c55e;
            box-shadow: 0 4px 8px rgba(34,197,94,0.3);
        }

        .vol-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background-color: rgba(255,255,255,0.85);
            border-radius: 15px;
        }
        .vol-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.15);
        }

        #title { opacity: 0; transform: translateY(20px) scale(0.95); transition: all 1s ease; }

        .btn-reserver {
            background-color: blue;
            color: white;
            padding: 0.5rem 1.25rem;
            border-radius: 12px;
            transition: all 0.3s ease;
        }
        .btn-reserver:hover { background-color: #16a34a; }
    </style>
</head>

<body class="min-h-screen flex flex-col">

<header id="mainHeader" class="fixed top-0 left-0 w-full bg-gray-900 backdrop-blur text-white p-4 shadow z-50 header-visible">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
        <h1 class="text-xl font-bold">
            <a href="index.php?page=acceuil" class="hover:underline">CorseVoyage</a>
        </h1>
        <nav class="space-x-4 flex items-center">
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

<div class="h-28"></div>

<main class="flex-grow p-6 max-w-5xl mx-auto">

    <h2 id="title" class="text-4xl md:text-5xl font-bold text-black text-center mb-10">
        Trouver le meilleur vol
    </h2>
    <style>
@keyframes typing {
    from { width: 0; }
    to { width: 100%; }
}
@keyframes blinkCaret {
    0%, 100% { border-color: transparent; }
    50% { border-color: white; }
}
.animate-type {
    width: 0;
    animation: typing 2s steps(30, end) forwards, blinkCaret 0.75s step-end infinite;
}
</style>

    <form method="POST" class="bg-white/90 backdrop-blur-lg rounded-xl shadow-xl p-6 grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
        <div>
            <label class="block font-semibold mb-1">Source</label>
            <input type="text" name="source" class="input-chic w-full" placeholder="Ex : Paris" required>
        </div>

        <div>
            <label class="block font-semibold mb-1">Destination</label>
            <input type="text" name="destination" class="input-chic w-full" placeholder="Ex : Bastia" required>
        </div>

        <div>
            <label class="block font-semibold mb-1">Date de départ</label>
            <input type="date" name="date" class="input-chic w-full" required>
        </div>

        <div>
            <label class="block font-semibold mb-1">Voyageurs</label>
            <input type="number" name="voyageurs" class="input-chic w-full" min="1" value="1" required>
        </div>

        <div class="md:col-span-4">
            <button type="submit" class="bg-blue-500 text-white px-6 py-3 rounded-xl w-full md:w-auto hover:bg-green-600 transition">
                Rechercher
            </button>
        </div>
    </form>

    <?php if (!empty($error ?? '')): ?>
        <p class="text-red-600 mt-4 text-center"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <div class="mt-8 space-y-6">
        <?php if (!empty($resultats) && count($resultats) > 0): ?>
            <?php foreach ($resultats as $vol): ?>
                <div class="p-5 flex justify-between items-center vol-card">
                    <div>
                        <div class="text-lg font-bold"><?= htmlspecialchars($vol['source']) ?> → <?= htmlspecialchars($vol['destination']) ?></div>
                        <div class="text-sm text-gray-600">Compagnie : <?= htmlspecialchars($vol['compagnie']) ?></div>
                        <div class="text-sm text-gray-600"><?= htmlspecialchars($vol['depart']) ?> → <?= htmlspecialchars($vol['arrivee']) ?></div>
                        <div class="text-sm text-gray-500">Date : <?= htmlspecialchars($vol['date']) ?></div>
                    </div>

                    <div class="text-right">
                        <div class="text-2xl font-bold text-green-600"><?= htmlspecialchars($vol['prix']) ?> €</div>
                        <a href="index.php?page=reservation&vol_id=<?= $vol['id'] ?>&source=<?= urlencode($vol['source']) ?>&destination=<?= urlencode($vol['destination']) ?>&date=<?= urlencode($vol['date']) ?>&voyageurs=<?= $_POST['voyageurs'] ?? 1 ?>&prix=<?= $vol['prix'] ?>" class="mt-2 btn-reserver inline-block">
                            Réserver
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
            <p class="text-center text-red-600 font-semibold">Aucun vol trouvé pour ces critères.</p>
        <?php endif; ?>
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

        <!-- NEWSLETTER -->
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
        if (currentScroll > lastScroll) { header.classList.add("header-hidden"); }
        else { header.classList.remove("header-hidden"); }
        lastScroll = currentScroll;
    });

    window.addEventListener("load", () => {
        const title = document.getElementById("title");
        setTimeout(() => { title.style.opacity = 1; title.style.transform = "translateY(0) scale(1)"; }, 400);
    });
</script>

</body>
</html>
