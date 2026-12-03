<?php
$fichierRdv = __DIR__ . '/rendez_vous.json';
$rdvConfirme = null;
$erreur = "";

// Traitement du formulaire quand il est soumis en POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $dateRDV = trim($_POST['dateRDV'] ?? '');
    $heureRDV = trim($_POST['heureRDV'] ?? '');
    $doctor = trim($_POST['selectedDoctor'] ?? '');
    $specialty = trim($_POST['selectedSpecialty'] ?? '');

    if ($nom === '' || $prenom === '' || $email === '' || $telephone === '' || $dateRDV === '' || $heureRDV === '') {
        $erreur = "Veuillez remplir tous les champs obligatoires.";
    } else {
        $listeRdv = file_exists($fichierRdv)
            ? (json_decode(file_get_contents($fichierRdv), true) ?: [])
            : [];

        $rdvConfirme = [
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'telephone' => $telephone,
            'dateRDV' => $dateRDV,
            'heureRDV' => $heureRDV,
            'doctor' => $doctor,
            'specialty' => $specialty,
            'disponible' => 'Disponible'
        ];

        $listeRdv[] = $rdvConfirme;
        file_put_contents($fichierRdv, json_encode($listeRdv, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet"href="style.css">
</head>
<body>
     <header>
        <div class="logo">Hôpital S.A</div>
        <div>Service de Prise de Rendez-vous</div>
    </header>

    <div class="container">
        
        <section class="hero">
            <h1>Prenez rendez-vous en ligne</h1>
            <p>Choisissez un spécialiste et réservez votre consultation en quelques clics.</p>
        </section>

        <?php if ($erreur !== ''): ?>
            <div class="error-box"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <!-- Liste des médecins -->
        <div class="doctors-grid" id="doctorsGrid" <?= $rdvConfirme ? 'style="display:none;"' : '' ?>></div>

        <!-- Formulaire de réservation -->
        <section class="form-section" id="bookingFormSection" <?= (!$rdvConfirme && $erreur !== '') ? 'style="display:block;"' : '' ?>>
            <h2 style="margin-bottom: 1.5rem;" id="formTitle">Formulaire de consultation</h2>
            <form id="bookingForm" method="POST" action="">
                <input type="hidden" id="selectedDoctor" name="selectedDoctor" value="<?= htmlspecialchars($_POST['selectedDoctor'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" id="selectedSpecialty" name="selectedSpecialty" value="<?= htmlspecialchars($_POST['selectedSpecialty'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" required placeholder="Votre nom" value="<?= htmlspecialchars($_POST['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <div class="form-group">
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" required placeholder="Votre prénom" value="<?= htmlspecialchars($_POST['prenom'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <div class="form-group">
                    <label for="email">Adresse Email</label>
                    <input type="email" id="email" name="email" required placeholder="exemple@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <div class="form-group">
                    <label for="telephone">Numéro de Téléphone</label>
                    <input type="tel" id="telephone" name="telephone" required placeholder="+225 00 00 00 00" value="<?= htmlspecialchars($_POST['telephone'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <div class="form-group">
                    <label for="dateRDV">Date du rendez-vous</label>
                    <input type="date" id="dateRDV" name="dateRDV" required value="<?= htmlspecialchars($_POST['dateRDV'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <div class="form-group">
                    <label for="heureRDV">Heure souhaitée</label>
                    <select id="heureRDV" name="heureRDV" required>
                        <option value="">Sélectionnez une heure</option>
                        <?php foreach (["08:30", "10:00", "11:30", "14:00", "15:30", "16:30", "17:00"] as $h): ?>
                            <option value="<?= $h ?>" <?= (($_POST['heureRDV'] ?? '') === $h) ? 'selected' : '' ?>><?= $h ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn">Valider la réservation</button>
            </form>
        </section>

        <!-- Écran de Confirmation / Récapitulatif -->
        <section class="recap-card" id="recapSection" <?= $rdvConfirme ? 'style="display:block;"' : '' ?>>
            <h2>Rendez-vous Confirmé !</h2>
            <p style="margin-bottom: 1.5rem;">Votre rendez-vous a été enregistré. Voici le récapitulatif :</p>
            
            <div class="recap-item"><strong>Patient :</strong> <span id="recapNom"><?= $rdvConfirme ? htmlspecialchars($rdvConfirme['prenom'] . ' ' . strtoupper($rdvConfirme['nom']), ENT_QUOTES, 'UTF-8') : '' ?></span></div>
            <div class="recap-item"><strong>Email :</strong> <span id="recapEmail"><?= $rdvConfirme ? htmlspecialchars($rdvConfirme['email'], ENT_QUOTES, 'UTF-8') : '' ?></span></div>
            <div class="recap-item"><strong>Téléphone :</strong> <span id="recapTel"><?= $rdvConfirme ? htmlspecialchars($rdvConfirme['telephone'], ENT_QUOTES, 'UTF-8') : '' ?></span></div>
            <div class="recap-item"><strong>Spécialité :</strong> <span id="recapSpecialite"><?= $rdvConfirme ? htmlspecialchars($rdvConfirme['specialty'], ENT_QUOTES, 'UTF-8') : '' ?></span></div>
            <div class="recap-item"><strong>Médecin traitant :</strong> <span id="recapMedecin"><?= $rdvConfirme ? htmlspecialchars($rdvConfirme['doctor'], ENT_QUOTES, 'UTF-8') : '' ?></span></div>
            <div class="recap-item"><strong>Date & Heure :</strong> <span id="recapDateTime"><?= $rdvConfirme ? htmlspecialchars($rdvConfirme['dateRDV'] . ' à ' . $rdvConfirme['heureRDV'], ENT_QUOTES, 'UTF-8') : '' ?></span></div>
            <div class="recap-item"><strong>Disponible :</strong> <span id="recapDisponible"><?= $rdvConfirme ? htmlspecialchars($rdvConfirme['disponible'], ENT_QUOTES, 'UTF-8') : '' ?></span></div>

            <button class="btn" onclick="window.location.href = window.location.pathname" style="margin-top: 1.5rem;">Nouveau rendez-vous</button>
        </section>

    </div>

    <script src="javascript.js"></script>
</body>
</html>