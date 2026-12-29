<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/config.php';

if (isset($_SESSION['id'])) {
    ?>
    <!DOCTYPE html>
    <html lang="fr-FR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="/res/css/index.css" type="text/css" />
        <link rel="stylesheet" href="/res/css/user-dashboard.css" type="text/css" />
        <script src="/res/js/account.js" defer></script>
        <script src="/res/js/api.js" defer></script>
        <script src="/res/js/updateUserData.js" defer></script>
        <?php if ($_SESSION['is_admin']) { ?> <script src="/res/js/migrations.js" defer></script> <?php }?>
        <title>Compte - LostMe</title>
    </head>
    <body>
        <?php include $_SERVER['DOCUMENT_ROOT'] . "/res/php/nav.php"; ?>
        <header>
            <h1>Mon compte</h1>
            
        </header>
        <main>
            <div class="nav">
                <ul id="section">
                    <li onclick="setContent('personal-info')" tabindex="0">Mes information personelles</li>
                    <li onclick="setContent('security')" tabindex="0">Sécurité</li>
                    <li onclick="setContent('api')" tabindex="0">Clé API</li>
                    <?php if ($_SESSION['is_admin']) {
                        ?>
                       <li onclick="setContent('migrations')" tabindex="0">Migrations</li>
                       <li onclick="setContent('send-message')" tabindex="0">Envoyer un message</li>
                        <?php
                    }
                    ?>
                </ul>
                <div class="sep"></div>
                <ul>
                    <a href="/logout/" id="logout"><li tabindex="0">Me deconnecter</li></a>
                </ul>
            </div>
            <div id="content">
                <select id="phoneNav">
                    <option value="personal-info">Mes informations personelles</option>
                    <option value="security">Sécurité</option>
                    <option value="api">Clé API</option>
                    <?php if ($_SESSION['is_admin']) {
                        ?>
                        <option value="migrations">Migrations</option>
                        <option value="send-message">Envoyer un message</option>
                        <?php
                    }
                    ?>
                    <option disabled>──────────────</option>
                    <option value="logout">Me deconnecter</option>
                </select>
                <div id="personal-info" style="display:none;">
                    <h2>Mes informations personelles</h2>
                    Nom d'utilisateur :
                    <br>
                    <input type="text" name="username" id="username" value="<?= $_SESSION['username'] ?>">
                    
                    Mail :
                    <br>
                    <input type="email" name="mail" id="mail" value="<?= $_SESSION['mail'] ?>">
                    
                    Méthode : <?= $_SESSION['method'] ?>
                    <span>
                        <input type="checkbox" name="umami_consent" id="umami_consent" <?= $_SESSION['umami_consent'] ? "checked" : "" ?>><label for="umami_consent"> J'accepte que les statistiques d'utilisations soit lié à mon compte</label>
                    </span>
                    <h2>RGPD</h2>
                    <span class="undev">
                        <a href="" class="button">Télécharger mes données</a>
                        <a href="" class="button">Suprimer mes données</a>
                    </span>
                </div>
                <div id="security" style="display:none;">
                    <h2>Sécurité</h2>
                    <p>Un jour tu pourras peut être changer ton mot de passe ici... M'enfin comme tous le monde utilise discord c'est pas ma priorité</p>
                </div>
                <div id="api" style="display:none;">
                    <h2>Clé API</h2>
                    Cette clé d'api te permet d'envoyer des message au autres looser.
                    <br>
                    Tu ne pourras pas la revoir après l'avoir généré, alors enregistre la bien ou tu devras la regenerer.
                    <br>
                    <div class="apiDoc">
                        <a href="/api-publique/api_spec.yaml" class="button" download="api_spec.yaml">Télécharger OpenAPI Documentation</a>
                        <a href="/api-publique/online-docs/" class="button">Ouvrir la doc en ligne (généré par Bruno)</a>
                    </div>
                    <hr>
                    <a class="button" id="new-api-key-button">Generer une nouvelle clé API</a>
                    <code id="api-key" style="display:none;"></code>
                </div>
                <?php if ($_SESSION['is_admin']) {
                    ?>
                    <div id="migrations">
                        <h2>Migrations</h2>
                        <input type="button" value="Lancer les migrations" id="migrations-button" onclick="migrate()">
                        <code id="code-migrations"></code>
                    </div>
                    <div id="send-message">
                        <h2>Envoyer un message</h2>
                        <form action="/account/send-message.php" method="post">
                            <textarea name="message" id=""></textarea>
                            <input type="submit" value="Envoyer">
                        </form>
                    </div>
                    <?php
                }
                ?>
            </div>
        </main>
        <div id="notifs"></div>
    </body>
    </html>
    <?php
} else {
    header("Location: /login/");
    exit;
}

?>