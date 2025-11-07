<?php
get_header();
?>

    <main id="primary" class="site-main">
        <section class="banner">
            <div class="logo-wrapper">
                <img src="<?php echo get_template_directory_uri() . '/assets/images/logo.png'; ?> " alt="logo Fleurs d'oranger & chats errants">
            </div>
            <video src="<?= get_stylesheet_directory_uri() . '/videos/video.mp4' ?>" autoplay loop muted playsinline></video>
        </section>

        <section id="story" class="story">
            <h2><span class="title">L'histoire</span></h2>
            <article id="" class="story__article">
                <p><?php echo get_theme_mod('story'); ?></p>
            </article>
          
            <article id="characters">
                <h3><span class="title">Les personnages</span></h3>
                <?php require('template-parts/characters.php'); ?>    
            </article>

            <article id="place">
                <div>
                    <h3><span class="title">Le Lieu</span></h3>
                    <p><?php echo get_theme_mod('place'); ?></p>
                </div>
            </article>
        </section>

        <section id="studio">
            <h2><span class="title">Studio Koukaki</span></h2>
            <div>
                <p>Acteur majeur de l’animation, Koukaki est un studio intégré fondé en 2012 qui créé, produit et distribue des programmes originaux dans plus de 190 pays pour les enfants et les adultes. Nous avons deux sections en activité : le long métrage et le court métrage. Nous développons des films fantastiques, principalement autour de la culture de notre pays natal, le Japon.</p>
                <p>Avec une créativité et une capacité d’innovation mondialement reconnues, une expertise éditoriale et commerciale à la pointe de son industrie, le Studio Koukaki se positionne comme un acteur incontournable dans un marché en forte croissance. Koukaki construit chaque année de véritables succès et capitalise sur de puissantes marques historiques. Cette année, il vous présente “Fleurs d’oranger et chats errants”.</p>
            </div>
        </section>

        <?php require('template-parts/festival.php'); ?>
    </main><!-- #main -->

<?php
get_footer();