
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ahmed Zaroual | Portfolio</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h2>Ahmed<span>.Zaroual</span></h2>

    <nav class="navbar">
        <a href="#home">Home</a>
        <a href="#about">A propos</a>
        <a href="#projets">Projet</a>
        <a href="#skills">Skills</a>
    </nav>

    <a class="lien" href="#contact">Me contacter</a>
</header>

<main>

    <section class="hero" id="home">

        <div class="contenu1">

            <span>Hello, I'm</span>

            <h2>Ahmed Zaroual</h2>

            <span class="sp1">Web Developer</span>

            <p>
                Passionate about creating modern and responsive websites.
                I enjoy turning ideas into real projects using clean code
                and great design.
            </p>

            <button onclick="location.href='#projets'">
                View my projects
            </button>

            <button onclick="location.href='#contact'">
                Contact me ↗
            </button>

        </div>

        <div class="image1">
            <img src="images/image1.png" alt="Ahmed Zaroual">
        </div>

    </section>

    <section class="contenu2" id="about">

        <div class="contenu3">

            <h2>About Me</h2>

            <p>
                Je suis Ahmed Zaroual, un développeur web débutant
                passionné par la technologie et le design.
                J'aime apprendre de nouvelles choses et relever des défis.
                Mon objectif est de devenir un développeur full-stack
                et de créer des projets utiles.
            </p>

            <p>Maroc</p>
            <p>ahmedzaroual@example.com</p>
            <p>Disponible dès maintenant</p>

        </div>

        <div class="contenu4" id="skills">

            <h2>My Skills</h2>

            <p>Technologies I use and learn every day.</p>

            <img src="images/photo (2).png" alt="Mes compétences">

        </div>

    </section>

    <section class="cont" id="projets">

        <div class="contenu5">

            <div class="contenu6">

                <h2>My Projects</h2>

                <p>
                    Some projects I created during my Solicode training
                </p>

            </div>

            <div class="contenu7">
                <span>View all projects ↗</span>
            </div>

        </div>

        <div class="card">

            <?php foreach ($projets as $index => $projet): ?>

                <div class="card<?= $index + 1 ?>">

                    <img
                        src="<?= htmlspecialchars($projet['image']) ?>"
                        alt="<?= htmlspecialchars($projet['titre']) ?>"
                    >

                    <h3>
                        <?= htmlspecialchars($projet['titre']) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($projet['description']) ?>
                    </p>

                    <?php foreach ($projet['technologies'] as $tech): ?>

                        <span>
                            <?= htmlspecialchars($tech) ?>
                        </span>

                    <?php endforeach; ?>

                </div>

            <?php endforeach; ?>

        </div>

    </section>

</main>

<footer id="contact">

    <div class="footer">

        <div class="footer-box">
            <h3>A Z . Ahmed Zaroual</h3>
            <p>-- Web Developer</p>
        </div>

        <div class="footer-box">
            <h3>Liens rapides</h3>
            <p><a href="#home">Accueil</a></p>
            <p><a href="#about">A propos</a></p>
            <p><a href="#projets">Projects</a></p>
            <p><a href="#skills">Skills</a></p>
        </div>

        <div class="footer-box">
            <h3>Me contacter</h3>
            <p>ahmedzaroual@email.com</p>
            <p>Maroc</p>
            <p>+212 0723715915</p>
        </div>

        <div class="footer-box">
            <h3>Suivez-moi</h3>
            <p>GitHub</p>
            <p>LinkedIn</p>
            <p>Instagram</p>
        </div>

    </div>

</footer>

</body>
</html>
