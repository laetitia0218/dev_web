<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Restaurants - CorseVoyage</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .header-hidden { transform: translateY(-100%); transition: transform 0.3s ease; }
        .header-visible { transform: translateY(0); transition: transform 0.3s ease; }

        body {
            background:
                linear-gradient(135deg,
                    rgba(26,150,114,0.35),
                    rgba(10,120,180,0.35)
                ),
                url('/testa/views/image5.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        #title {
            opacity: 0;
            transform: translateY(25px) scale(0.95);
            transition: all 1s ease;
        }

        .input-chic {
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            padding: 0.6rem 0.9rem;
            background-color: rgba(255,255,255,0.85);
            transition: all 0.25s ease;
        }
        .input-chic:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 4px 10px rgba(37,99,235,0.3);
        }

        .btn-search {
            background-color: #2563eb;
            color: white;
            padding: 0.55rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.25s ease;
        }
        .btn-search:hover {
            background-color: #1d4ed8;
        }
        .btn-search:active {
            background-color: #16a34a;
            transform: scale(0.97);
        }
        .input-chic:focus {
            outline: none;
            border-color: #22c55e;
            box-shadow: 0 4px 8px rgba(34,197,94,0.3);
        }

        .restaurant-card {
            background-color: rgba(255,255,255,0.88);
            border-radius: 14px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .restaurant-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.18);
        }
    </style>
</head>

<body class="min-h-screen flex flex-col">

<header id="mainHeader"
        class="fixed top-0 left-0 w-full bg-gray-900 text-white p-4 shadow z-50 header-visible">

    <div class="max-w-7xl mx-auto flex justify-between items-center">
        <h1 class="text-xl font-bold">
            <a href="index.php?page=acceuil" class="hover:underline">CorseVoyage</a>
        </h1>

        <nav class="space-x-4 font-semibold flex items-center">
            <a href="index.php?page=vols" class="hover:underline text-white">Vols</a>
            <a href="index.php?page=hotels" class="hover:underline text-white">Hôtels</a>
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

<div class="h-24"></div>

<main class="flex-grow p-6 max-w-6xl mx-auto">

   
    <h2 id="title"
        class="text-4xl md:text-5xl font-bold text-black text-center mb-10">
        Trouver un restaurant
    </h2>

   <form method="POST"
      class="bg-white/90 backdrop-blur rounded-xl shadow p-6
             grid grid-cols-1 md:grid-cols-4 gap-4 items-end">

    <div>
        <label class="block font-semibold mb-1">Nom</label>
        <input type="text" name="nom" placeholder="saisir le nom.." class="input-chic w-full">
    </div>

    <div>
        <label class="block font-semibold mb-1">Ville</label>
        <input type="text" name="ville" placeholder="saisir la ville.." class="input-chic w-full">
    </div>

    <div>
        <label class="block font-semibold mb-1">Date</label>
        <input type="date" name="date" class="input-chic w-full">
    </div>

    <div>
        <button type="submit" class="btn-search w-full">
            Rechercher
        </button>
    </div>
</form>


    <?php if (!empty($restaurants)): ?>
        <div class="mt-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            <?php foreach ($restaurants as $resto): ?>
                <div class="restaurant-card p-5 flex flex-col justify-between">

                    <div>
                        <h3 class="text-xl font-bold mb-2"><?= htmlspecialchars($resto['nom']) ?></h3>
                        <p><strong>Ville :</strong> <?= htmlspecialchars($resto['ville']) ?></p>
                        <p><strong>Adresse :</strong> <?= htmlspecialchars($resto['adresse']) ?></p>
                        <p><strong>Spécialité :</strong> <?= htmlspecialchars($resto['specialite']) ?></p>
                        <p><strong>Note :</strong> ⭐ <?= htmlspecialchars($resto['note']) ?>/5</p>
                        <p><strong>Prix moyen :</strong> <?= htmlspecialchars($resto['prix_moyen']) ?> €</p>
                    </div>

                    <a href="index.php?page=reservation&type=restaurant
                        &nom=<?= urlencode($resto['nom']) ?>
                        &ville=<?= urlencode($resto['ville']) ?>
                        &date=<?= urlencode($_POST['date'] ?? '') ?>"
                       class="btn-search mt-4 text-center">
                        Réserver
                    </a>

                </div>
            <?php endforeach; ?>

        </div>
    <?php endif; ?>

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
    window.addEventListener("load", () => {
        const title = document.getElementById("title");
        setTimeout(() => {
            title.style.opacity = "1";
            title.style.transform = "translateY(0) scale(1)";
        }, 300);
    });

    let lastScroll = 0;
    const header = document.getElementById("mainHeader");

    window.addEventListener("scroll", () => {
        const currentScroll = window.pageYOffset;
        if (currentScroll > lastScroll) {
            header.classList.add("header-hidden");
            header.classList.remove("header-visible");
        } else {
            header.classList.remove("header-hidden");
            header.classList.add("header-visible");
        }
        lastScroll = currentScroll;
    });
</script>

</body>
</html>
