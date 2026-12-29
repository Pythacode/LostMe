<?php include $_SERVER['DOCUMENT_ROOT'] . "/config.php"; ?>
<!DOCTYPE html>
<html lang="fr">

    <head>
        <meta charset="utf-8">
        <link rel="stylesheet" href="/res/css/index.css" type="text/css" />
        <style>p,h1,h2{width:80%;}</style>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Application android | Lost me</title>
    </head>
    <body>
        <?php include $_SERVER['DOCUMENT_ROOT'] . "/res/php/nav.php"; ?>
        <h1>Application android</h1>
        <p>
            LostMe est maintenant aussi une application Android. La version actuelle (Beta) permet seulement (et c'est déjà beaucoup) d'envoyer un message
            <br>
            Le code source est disponible <a target="_blank" href="https://github.com/Pythacode/LostmeAndroidApp/">ici</a>
            <br>
            <br>
            N'hesitez pas à l'installer pour que je puisse demander son ajout à F-Droid
        </p>
        <h2>Les fonctionalités que je voudrais ajouter</h2>
        <p>
            J'aimerais ajouter toutes les fonctionalités du sites web et ajouter un widget pour faire perdre avec juste un boutton sur son écran d'acceuil... Si vous avez d'autres idées n'hesitez pas à me les partager
        </p>
        <h2>Télécharger</h2>
        <p>Pour télécharger l'app, téléchargez l'APK avec le boutton ci-dessous, puis ouvrez le sur votre téléphone android</p>
        <a href="/android-app/app-release.apk" class="button" umami-event-name="downloadAPK">Télécharger l'APK</a>
    </body>

</html>

