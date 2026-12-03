<?php
    $pageTitle = "Azimute | Jornada Escoteira";
    include "includes/header.php";
?>

<main id="inicio" class="home-page">
    <section class="hero-section">
        <div class="hero-copy">
            <p class="hero-eyebrow">Sua jornada escoteira, com rumo</p>
            <h1>Sua jornada <span>escoteira</span><br>em um só <strong>lugar.</strong></h1>
            <p>
                Registre progressões, especialidades, conquistas e acompanhe
                sua evolução dentro do Movimento Escoteiro.
            </p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="cadastro.php">Comece sua jornada</a>
                <a class="btn btn-outline" href="login.php">Já tenho conta</a>
            </div>
        </div>

        <figure class="hero-preview" id="interface" aria-labelledby="preview-caption">
            <img src="assets/img/dashboard_Preview.png" alt="Prévia do painel Azimute com progresso, especialidades e conquistas">
            <figcaption id="preview-caption">
                <span class="preview-caption-mark" aria-hidden="true">✓</span>
                Uma visão clara de cada conquista
            </figcaption>
        </figure>
    </section>

    <section class="how-section" aria-labelledby="como-funciona">
        <div class="section-heading">
            <p class="section-kicker">Sua evolução, no seu ritmo</p>
            <h2 id="como-funciona">Uma jornada, <span>três passos.</span></h2>
        </div>

        <div class="feature-grid">
            <article class="feature-card">
                <img src="assets/img/foto1.webp" alt="Escoteiros reunidos em atividade de integração">
                <div class="feature-content">
                    <span class="feature-step">01 · REGISTRE</span>
                    <h3>Suas etapas e especialidades</h3>
                    <p>Marque progressões, especialidades e conquistas.</p>
                </div>
            </article>

            <article class="feature-card">
                <img src="assets/img/foto2.webp" alt="Grupo escoteiro reunido ao ar livre">
                <div class="feature-content">
                    <span class="feature-step">02 · ACOMPANHE</span>
                    <h3>Seu progresso de perto</h3>
                    <p>Visualize sua evolução em tempo real.</p>
                </div>
            </article>

            <article class="feature-card">
                <img src="assets/img/foto3.webp" alt="Escoteiros em acampamento">
                <div class="feature-content">
                    <span class="feature-step">03 · CONQUISTE</span>
                    <h3>Uma história para guardar</h3>
                    <p>Construa sua trajetória escoteira e registre seu legado.</p>
                </div>
            </article>
        </div>
    </section>

    <section class="mission-section" aria-labelledby="missao-azimute">
        <div class="mission-copy">
            <p class="section-kicker">Feito para a vida escoteira</p>
            <h2 id="missao-azimute">Mais tempo vivendo a jornada. <span>Mais fácil acompanhar cada passo.</span></h2>
            <p>
                O Azimute ajuda jovens e escotistas a registrarem a trajetória escoteira
                de forma simples, organizada e acessível.
            </p>
        </div>
        <div class="mission-details">
            <ul class="check-list">
                <li>Etapas e objetivos das progressões.</li>
                <li>Especialidades e itens concluídos.</li>
                <li>Histórico das suas conquistas.</li>
            </ul>
            <a class="btn btn-primary btn-wide" href="cadastro.php">Comece sua jornada</a>
        </div>
    </section>

    <section class="about-section" id="sobre" aria-labelledby="sobre-azimute">
        <h2 id="sobre-azimute">Sobre</h2>

        <div class="about-grid">
            <article class="about-card about-card-green">
                <img class="about-icon" src="assets/icons/target-arrow 1.svg" alt="">
                <h3>Nosso Objetivo</h3>
                <p>
                    O Azimute nasceu com a missão de facilitar o acompanhamento da vida
                    escoteira, oferecendo uma plataforma simples, intuitiva e gratuita
                    para jovens e escotistas.
                </p>
            </article>

            <article class="about-card about-card-blue">
                <img class="about-icon" src="assets/icons/laptop-alt-2 1.svg" alt="">
                <h3>Quem Desenvolveu?</h3>
                <p>
                    O Azimute foi idealizado e desenvolvido por Lorenzo Pradal Malosso
                    como parte de um projeto acadêmico. Atualmente integrante do Ramo
                    Sênior, buscou criar uma ferramenta para auxiliar jovens.
                </p>
            </article>

            <article class="about-card about-card-green">
                <img class="about-icon" src="assets/icons/book-bookmark-minimalistic 1.svg" alt="">
                <h3>Motivações</h3>
                <p>
                    A inspiração para o Azimute surgiu da própria vivência no escotismo.
                    Participando do Movimento desde 2015, percebemos a importância de
                    preservar a história, as conquistas e a evolução de cada jovem.
                </p>
            </article>
        </div>
    </section>
</main>

<?php include "includes/footer.php"; ?>
