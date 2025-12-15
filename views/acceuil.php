<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Accueil - CorseVoyage</title>
<script src="https://cdn.tailwindcss.com"></script>

<style>
.bg-slider {
    position: fixed;
    inset: 0;
    background-image: url('/testa/views/jubail-island-kayaking--1-1-1-1.webp');
    background-size: 110%;
    background-position: center;
    background-repeat: no-repeat;
    z-index: -2;
    transition: background-size 6s ease, filter 2s ease;
}

.overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.4);
    z-index: -1;
}

.header-hidden {
    transform: translateY(-100%);
    transition: transform 0.3s ease;
}

.header-visible {
    transform: translateY(0);
    transition: transform 0.3s ease;
}

#title, #mainHeader h1 {
    opacity: 0;
    transform: translateY(20px) scale(0.95);
    transition: all 1s ease;
}

nav a {
    position: relative;
    color: white;
    text-decoration: none;
    padding-bottom: 2px;
}

nav a::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    width: 0%;
    height: 2px;
    background-color: white;
    transition: width 0.3s ease;
}

nav a:hover::after {
    width: 100%;
}

.destination-menu a {
    flex: 1;
    text-align: center;
    padding: 1rem;
    border-radius: 0.75rem;
    background: rgba(255,255,255,0.2);
    backdrop-blur: 5px;
    color: white;
    font-weight: 600;
    transition: all 0.3s ease;
    text-decoration: none;
}

.destination-menu a:hover {
    background: rgba(255,255,255,0.4);
    transform: translateY(-4px);
    box-shadow: 0 10px 15px rgba(0,0,0,0.3);
}
</style>
</head>

<body class="min-h-screen flex flex-col">
<div id="bgSlider" class="bg-slider"></div>
<div class="overlay"></div>
<header id="mainHeader"
class="fixed top-0 left-0 w-full bg-gray-900/80 backdrop-blur text-white p-4 shadow z-50 header-visible">

<div class="max-w-7xl mx-auto flex justify-between items-center">
    <h1 class="text-xl font-bold text-white">
        <a href="index.php?page=acceuil" >CorseVoyage</a>
    </h1>

    <nav class="space-x-4 flex items-center">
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
<main class="flex-grow flex flex-col justify-center items-center text-center px-6 pt-20">

<h2 id="title"
class="text-4xl md:text-5xl font-bold text-white mb-8">
Quelle destination ?
</h2>
<div class="destination-menu flex gap-6 mb-8 w-full max-w-2xl">
    <a href="index.php?page=hotels">Hôtels</a>
    <a href="index.php?page=restaurants">Restaurants</a>
    <a href="index.php?page=vols">Vols</a>
</div>
<form class="w-full max-w-2xl bg-white rounded-full shadow-lg flex overflow-hidden">
<input id="searchInput" class="flex-grow px-6 py-4 focus:outline-none"
placeholder="Des endroits à visiter, des activités, des hôtels...">
<button type="submit" class="bg-gray-900 text-white px-8 hover:bg-gray-700 transition">
Recherche
</button>
</form>

</main>
<footer class="bg-gray-900 text-white py-16 mt-20 relative z-20">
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
    const h1 = document.querySelector("#mainHeader h1");

    setTimeout(() => {
        h1.style.opacity = 1;
        h1.style.transform = "translateY(0) scale(1)";
    }, 300);

    setTimeout(() => {
        title.style.opacity = 1;
        title.style.transform = "translateY(0) scale(1)";
    }, 600);
});
let lastScroll = 0;
const header = document.getElementById("mainHeader");
window.addEventListener("scroll", () => {
    let y = window.scrollY;
    header.classList.toggle("header-hidden", y > lastScroll);
    header.classList.toggle("header-visible", y <= lastScroll);
    lastScroll = y;
});
const bg = document.getElementById("bgSlider");
let zoomed = false;
setInterval(() => {
    zoomed = !zoomed;
    bg.style.backgroundSize = zoomed ? "115%" : "110%";
}, 6000);

window.addEventListener("scroll", () => {
    const scroll = window.scrollY;
    bg.style.backgroundPosition = `center ${scroll * 0.15}px`;
});
const form = document.querySelector("form");
const input = document.getElementById("searchInput");

form.addEventListener("submit", (e) => {
    e.preventDefault();
    const query = input.value.toLowerCase().trim();

    if(query.includes("vol")) {
        window.location.href = "index.php?page=vols";
    } else if(query.includes("restaurant")) {
        window.location.href = "index.php?page=restaurants";
    } else if(query.includes("hôtel") || query.includes("hotel")) {
        window.location.href = "index.php?page=hotels";
    } else {
        alert("Aucune page correspondante trouvée pour votre recherche.");
    }
});
</script>

</body>
</html>
