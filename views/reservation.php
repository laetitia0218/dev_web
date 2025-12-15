<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation - CorseVoyage</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: linear-gradient(135deg, rgba(26,150,114,0.2), rgba(10,120,180,0.2)), url('/testa/views/image5.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        .card-header {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
        }
        .input-style {
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }
        .input-style:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        .btn-confirm {
            background: linear-gradient(135deg, #16a34a, #15803d);
            transition: all 0.3s ease;
        }
        .btn-confirm:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(22, 163, 74, 0.3);
        }
    </style>
</head>

<body class="min-h-screen flex flex-col py-8 px-4">

    <div class="max-w-4xl mx-auto w-full mb-6">
        <div class="bg-gray-900 text-white p-4 rounded-t-lg flex justify-between items-center">
            <h2 class="text-lg font-bold">CorseVoyage</h2>
            <div class="flex items-center space-x-4">
                <?php if (isset($_SESSION['user'])): 
                    $nom = $_SESSION['user']['prenom'] ?? '';
                    $email = $_SESSION['user']['email'] ?? '';
                    if (empty($nom)) {
                        $nom = ucfirst(strtolower(explode('@', $email)[0]));
                    }
                ?>
                    <span class="text-green-400 font-bold text-lg">Bienvenue, <?= htmlspecialchars($nom) ?></span>
                    <a href="index.php?page=logout" class="text-red-400 hover:text-red-300 font-semibold">Déconnexion</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto w-full">
        <div class="card-header text-white rounded-t-xl p-8 text-center">
            <h1 class="text-4xl font-bold">Complétez votre réservation</h1>
            <p class="mt-2 text-blue-100">Finalisez les détails de votre réservation</p>
        </div>

       
        <div class="bg-white rounded-b-xl shadow-2xl p-8 md:p-12">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
                <div>
                    <h2 class="text-2xl font-bold mb-6 text-gray-800">Détails de votre réservation</h2>
                    
                    <div class="space-y-4">
                        <?php if (isset($_GET['type']) && $_GET['type'] === 'restaurant'): ?>
                            <div class="border-l-4 border-blue-600 pl-4">
                                <p class="text-gray-600 text-sm">Restaurant</p>
                                <p class="text-xl font-bold text-gray-900"><?= htmlspecialchars($_GET['nom'] ?? 'N/A') ?></p>
                            </div>
                            <div class="border-l-4 border-blue-600 pl-4">
                                <p class="text-gray-600 text-sm">Ville</p>
                                <p class="text-xl font-bold text-gray-900"><?= htmlspecialchars($_GET['ville'] ?? 'N/A') ?></p>
                            </div>
                            <div class="border-l-4 border-blue-600 pl-4">
                                <p class="text-gray-600 text-sm">Date de réservation</p>
                                <p class="text-xl font-bold text-gray-900"><?= htmlspecialchars($_GET['date'] ?? 'N/A') ?></p>
                            </div>
                        <?php elseif (isset($_GET['type']) && $_GET['type'] === 'hotel'): ?>
                            <div class="border-l-4 border-blue-600 pl-4">
                                <p class="text-gray-600 text-sm">Hôtel</p>
                                <p class="text-xl font-bold text-gray-900"><?= htmlspecialchars($_GET['nom'] ?? 'N/A') ?></p>
                            </div>
                            <div class="border-l-4 border-blue-600 pl-4">
                                <p class="text-gray-600 text-sm">Ville</p>
                                <p class="text-xl font-bold text-gray-900"><?= htmlspecialchars($_GET['ville'] ?? 'N/A') ?></p>
                            </div>
                            <div class="border-l-4 border-blue-600 pl-4">
                                <p class="text-gray-600 text-sm">Check-in</p>
                                <p class="text-xl font-bold text-gray-900"><?= htmlspecialchars($_GET['checkin'] ?? 'N/A') ?></p>
                            </div>
                            <div class="border-l-4 border-blue-600 pl-4">
                                <p class="text-gray-600 text-sm">Check-out</p>
                                <p class="text-xl font-bold text-gray-900"><?= htmlspecialchars($_GET['checkout'] ?? 'N/A') ?></p>
                            </div>
                            <div class="border-l-4 border-green-600 pl-4 bg-green-50 p-4 rounded">
                                <p class="text-gray-600 text-sm">Prix par nuit</p>
                                <p class="text-2xl font-bold text-green-700"><?= htmlspecialchars($_GET['prix'] ?? '0') ?> €</p>
                            </div>
                        <?php else: ?>
                            <div class="border-l-4 border-blue-600 pl-4">
                                <p class="text-gray-600 text-sm">Trajet</p>
                                <p class="text-xl font-bold text-gray-900"><?= htmlspecialchars($_GET['source'] ?? $reservation['source'] ?? 'N/A') ?> → <?= htmlspecialchars($_GET['destination'] ?? $reservation['destination'] ?? 'N/A') ?></p>
                            </div>
                            <div class="border-l-4 border-blue-600 pl-4">
                                <p class="text-gray-600 text-sm">Date</p>
                                <p class="text-xl font-bold text-gray-900"><?= htmlspecialchars($_GET['date'] ?? $reservation['date'] ?? 'N/A') ?></p>
                            </div>
                            <div class="border-l-4 border-blue-600 pl-4">
                                <p class="text-gray-600 text-sm">Voyageurs</p>
                                <p class="text-xl font-bold text-gray-900"><?= htmlspecialchars($_GET['voyageurs'] ?? $reservation['voyageurs'] ?? 'N/A') ?></p>
                            </div>
                            <div class="border-l-4 border-green-600 pl-4 bg-green-50 p-4 rounded">
                                <p class="text-gray-600 text-sm">Prix total</p>
                                <p class="text-2xl font-bold text-green-700"><?= htmlspecialchars($_GET['prix'] ?? $reservation['prix'] ?? '0') ?> €</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                
                <div>
                    <h2 class="text-2xl font-bold mb-6 text-gray-800">Vos informations</h2>
                    
                    <form method="POST" action="index.php?page=reservation_save" class="space-y-4">
                        <?php if (isset($_GET['type']) && $_GET['type'] === 'restaurant'): ?>
                            <input type="hidden" name="type" value="restaurant">
                            <input type="hidden" name="nom" value="<?= htmlspecialchars($_GET['nom'] ?? '') ?>">
                            <input type="hidden" name="ville" value="<?= htmlspecialchars($_GET['ville'] ?? '') ?>">
                            <input type="hidden" name="date" value="<?= htmlspecialchars($_GET['date'] ?? '') ?>">
                        <?php elseif (isset($_GET['type']) && $_GET['type'] === 'hotel'): ?>
                            <input type="hidden" name="type" value="hotel">
                            <input type="hidden" name="hotel_id" value="<?= htmlspecialchars($_GET['hotel_id'] ?? '') ?>">
                            <input type="hidden" name="nom" value="<?= htmlspecialchars($_GET['nom'] ?? '') ?>">
                            <input type="hidden" name="ville" value="<?= htmlspecialchars($_GET['ville'] ?? '') ?>">
                            <input type="hidden" name="checkin" value="<?= htmlspecialchars($_GET['checkin'] ?? '') ?>">
                            <input type="hidden" name="checkout" value="<?= htmlspecialchars($_GET['checkout'] ?? '') ?>">
                            <input type="hidden" name="prix" value="<?= htmlspecialchars($_GET['prix'] ?? '') ?>">
                        <?php else: ?>
                            <input type="hidden" name="vol_id" value="<?= htmlspecialchars($_GET['vol_id'] ?? $reservation['vol_id'] ?? '') ?>">
                            <input type="hidden" name="source" value="<?= htmlspecialchars($_GET['source'] ?? $reservation['source'] ?? '') ?>">
                            <input type="hidden" name="destination" value="<?= htmlspecialchars($_GET['destination'] ?? $reservation['destination'] ?? '') ?>">
                            <input type="hidden" name="date" value="<?= htmlspecialchars($_GET['date'] ?? $reservation['date'] ?? '') ?>">
                            <input type="hidden" name="voyageurs" value="<?= htmlspecialchars($_GET['voyageurs'] ?? $reservation['voyageurs'] ?? '') ?>">
                            <input type="hidden" name="prix" value="<?= htmlspecialchars($_GET['prix'] ?? $reservation['prix'] ?? '') ?>">
                        <?php endif; ?>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nom complet *</label>
                            <input type="text" name="nom_client" class="input-style w-full" placeholder="Ex: laetitia mezair" required>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Email *</label>
                            <input type="email" name="email" class="input-style w-full" placeholder="Ex: laetitiamezair@gmail.com" required>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Téléphone *</label>
                            <input type="tel" name="telephone" class="input-style w-full" placeholder="Ex: 06 12 34 56 78" required>
                        </div>

                        <?php if (isset($_GET['type']) && $_GET['type'] === 'restaurant'): ?>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Nombre de personnes *</label>
                                <input type="number" name="personnes" class="input-style w-full" min="1" value="1" required>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Heure de réservation *</label>
                                <input type="time" name="heure" class="input-style w-full" required>
                            </div>
                        <?php elseif (isset($_GET['type']) && $_GET['type'] === 'hotel'): ?>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Nombre de chambres *</label>
                                <input type="number" name="chambres" class="input-style w-full" min="1" value="1" required>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Nombre d'adultes *</label>
                                <input type="number" name="adultes" class="input-style w-full" min="1" value="1" required>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Nombre d'enfants</label>
                                <input type="number" name="enfants" class="input-style w-full" min="0" value="0">
                            </div>
                        <?php endif; ?>

                       
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Demandes spéciales (optionnel)</label>
                            <textarea name="observations" class="input-style w-full" rows="3" placeholder="Ex: Allergie, etc."></textarea>
                        </div>

                        <button type="submit" class="btn-confirm w-full bg-green-600 text-white py-3 rounded-lg font-semibold text-lg mt-6">
                            ✓ Confirmer la réservation
                        </button>
                    </form>
                </div>
            </div>

           
            <div class="border-t pt-6">
                <label class="flex items-start space-x-3">
                    <input type="checkbox" class="mt-1" required>
                    <span class="text-sm text-gray-700">
                        J'accepte les <a href="#" class="text-blue-600 hover:underline">conditions générales</a> et la <a href="#" class="text-blue-600 hover:underline">politique de confidentialité</a>
                    </span>
                </label>
            </div>

        </div>

    </div>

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

</body>
</html>
