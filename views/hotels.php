<?php
require_once "models/HotelModel.php";

$model = new HotelModel();
$hotels = [];

if (!empty($_POST)) {
    $nom = $_POST['nom'] ?? '';
    $ville = $_POST['ville'] ?? '';

    $nom = empty($nom) ? '%' : "%$nom%";
    $ville = empty($ville) ? '%' : "%$ville%";

    $hotels = $model->getHotels($nom, $ville);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hôtels - CorseVoyage</title>
<script src="https://cdn.tailwindcss.com"></script>

<style>
.header-hidden { transform: translateY(-100%); transition: transform 0.3s ease; }
.header-visible { transform: translateY(0); transition: transform 0.3s ease; }

body {
    background: linear-gradient(135deg, rgba(26,150,114,0.35), rgba(10,120,180,0.35)),
                url('/testa/views/image6.jpg');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
}

#title {
    opacity: 0;
    transform: translateY(20px) scale(0.95);
    transition: all 1s ease;
}

.input-chic {
    border: 1px solid #bfdbfe;
    border-radius: 12px;
    padding: 0.75rem 1rem;
    background-color: rgba(255,255,255,0.85);
    transition: all 0.3s ease;
}
.input-chic:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 4px 8px rgba(37,99,235,0.3);
}

.btn-search {
    background-color: #2563eb;
    color: white;
    padding: 0.75rem 1.5rem;
    border-radius: 12px;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-search:hover { background-color: #16a34a; }

.hotel-card {
    background-color: rgba(255,255,255,0.9);
    border-radius: 16px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.hotel-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.15);
}

.btn-reserver {
    background-color: #2563eb;
    color: white;
    padding: 0.6rem 1.2rem;
    border-radius: 12px;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-reserver:hover { background-color: #16a34a; }
</style>
</head>

<body class="min-h-screen flex flex-col">

<header id="mainHeader"
        class="fixed top-0 left-0 w-full bg-gray-900/80 backdrop-blur text-white p-4 shadow z-50 header-visible">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
        <h1 class="text-xl font-bold">
            <a href="index.php?page=acceuil" class="hover:underline">CorseVoyage</a>
        </h1>
        <nav class="space-x-4 flex items-center">
            <a href="index.php?page=vols" class="hover:underline text-white">Vols</a>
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

<main class="flex-grow px-6">

<h2 id="title" class="text-4xl md:text-5xl font-bold text-black text-center mb-10">
    Trouver l'hôtel idéal
</h2>

<form method="POST"
      class="max-w-7xl mx-auto bg-white/90 backdrop-blur rounded-xl shadow p-6
             grid grid-cols-1 md:grid-cols-5 gap-4 items-end">

    <div>
        <label class="font-semibold mb-1 block">Nom</label>
        <input type="text" name="nom" placeholder="Saisir nom" class="input-chic w-full">
    </div>

    <div>
        <label class="font-semibold mb-1 block">Ville</label>
        <input type="text" name="ville" placeholder="Saisir ville" class="input-chic w-full">
    </div>

    <div>
        <label class="font-semibold mb-1 block">Date d’arrivée</label>
        <input type="date" name="date_arrivee" class="input-chic w-full">
    </div>

    <div>
        <label class="font-semibold mb-1 block">Date de départ</label>
        <input type="date" name="date_depart" class="input-chic w-full">
    </div>

    <div>
        <button type="submit" class="btn-search w-full h-[48px]">
            Rechercher
        </button>
    </div>
</form>

<?php if (!empty($hotels)): ?>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto mt-10">
<?php foreach ($hotels as $hotel): ?>
    <div class="hotel-card p-5">
        <h3 class="text-xl font-bold mb-2"><?= htmlspecialchars($hotel['nom']) ?></h3>
        <p><strong>Ville :</strong> <?= htmlspecialchars($hotel['ville']) ?></p>
        <p><strong>Adresse :</strong> <?= htmlspecialchars($hotel['adresse']) ?></p>
        <p><strong>Chambre :</strong> <?= htmlspecialchars($hotel['type_chambre']) ?></p>
        <p><strong>Note :</strong> ⭐ <?= htmlspecialchars($hotel['note']) ?>/5</p>
        <p class="text-green-700 font-bold mt-2 mb-4">
            <?= htmlspecialchars($hotel['prix_moyen']) ?> € / nuit
        </p>

        <!-- 🔵 BOUTON RÉSERVER -->
        <a href="index.php?page=reservation&type=hotel&hotel_id=<?= $hotel['id'] ?>&nom=<?= urlencode($hotel['nom']) ?>&ville=<?= urlencode($hotel['ville']) ?>&checkin=<?= urlencode($_POST['date_arrivee'] ?? '') ?>&checkout=<?= urlencode($_POST['date_depart'] ?? '') ?>&prix=<?= $hotel['prix_moyen'] ?>" class="btn-reserver block text-center">
            Réserver
        </a>
    </div>
<?php endforeach; ?>
</div>

<?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
<p class="text-white text-center mt-8 font-semibold">Aucun hôtel trouvé.</p>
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

<!-- JS -->
<script>
/* animation titre */
window.addEventListener("load", () => {
    const title = document.getElementById("title");
    title.style.opacity = 1;
    title.style.transform = "translateY(0) scale(1)";
});

/* header scroll */
let lastScroll = 0;
const header = document.getElementById("mainHeader");
window.addEventListener("scroll", () => {
    const y = window.scrollY;
    header.classList.toggle("header-hidden", y > lastScroll);
    header.classList.toggle("header-visible", y <= lastScroll);
    lastScroll = y;
});
</script>

</body>
</html>
