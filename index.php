<?php get_header(); 

$projet_query = new WP_Query([
    'post_type'      => 'projet',
    'posts_per_page' => -1,
    'orderby'        => 'date',
    'order'          => 'DESC',
]);

$projet_query_reverse = new WP_Query([
    'post_type'      => 'projet',
    'posts_per_page' => -1,
    'orderby'        => 'date',
    'order'          => 'ASC',
]);

$page_query = new WP_Query([
    'post_type' => 'page',
    'meta_key' => '_wp_page_template',
    'meta_value' => 'galerie.php',
    'orderby' => 'menu_order',
    'order' => 'ASC'
]);

$galerie_page = get_posts(array(
    'post_type' => 'page',
    'meta_key' => '_wp_page_template',
    'meta_value' => 'choixGalerie.php',
));
?>

<main class="accueil">
<div class="hero">
    <div class="hero-video">
        <div class="video-overlay">
            <!-- Remplacer l'iframe YouTube par ceci -->
            <video autoplay muted loop playsinline>
                <source src="<?php echo get_stylesheet_directory_uri(); ?>/images/Accueil.mp4" type="video/mp4">
                <!-- Fallback pour les navigateurs qui ne supportent pas la vidéo -->
                Votre navigateur ne supporte pas la lecture de vidéos.
            </video>
        </div>
    </div>

    <div class="hero-content">
        <div class="main-octagon"></div>
    </div>
        
    <div class="octagon-svg octagon-1">
        <img src="<?= get_stylesheet_directory_uri(); ?>/images/octogon.svg" alt="" style="width: 100%; height: auto;">
    </div>

    <div class="octagon-svg octagon-2">
        <img src="<?= get_stylesheet_directory_uri(); ?>/images/octogon.svg" alt="" style="width: 100%; height: auto;">
    </div>

    <div class="octagon-text">
        <p>Plongez dans l'univers créatif<br>des étudiants en TIM !</p>
        <a href="<?= get_permalink($galerie_page[0]->ID); ?>">COMMENCER</a>
    </div>
</div>


<div class="descriptions-section">
    <div class="octagon-svg octagon-3">
        <img src="<?= get_stylesheet_directory_uri(); ?>/images/octogon.svg" alt="" style="width: 100%; height: auto;">
    </div>

    <div class="octagon-svg octagon-4">
        <img src="<?= get_stylesheet_directory_uri(); ?>/images/octogon.svg" alt="" style="width: 100%; height: auto;">
    </div>
    <div class="descriptions-grid">
        <div class="desc-block">
            <h2>Description TIM</h2>
            
        </div>
        <div class="desc-block">
            <p>L’intégration multimédia, c’est l’art de fusionner texte, images, sons et vidéos pour créer une expérience captivante et interactive qui engage pleinement l’utilisateur!</p>
        </div>
        <div class="desc-block">
            <p>TIMEnsemble est une vitrine annuelle qui met en lumière la créativité, la diversité et la qualité des projets réalisés par les étudiants en Techniques d’intégration multimédia. </p>
        </div>
        <div class="desc-block">
            <h2>Description TIMEnsemble</h2>
           
        </div>
    </div>
</div>


<!-- ========================= -->
<!--     CARROUSEL 1 (DESC)    -->
<!-- ========================= -->
<div class="carousel-wrapper">
    <button class="carousel-btn left">&#10094;</button>

    <div class="carousel-container">
        <div class="carousel-track" data-direction="1">
            <?php 
            if ($projet_query->have_posts()) :
                
                    
                    while ($projet_query->have_posts()) :
                        $projet_query->the_post(); ?>
                        <a href="<?php the_permalink(); ?>" class="carousel-slide">
                            <img src="<?php echo get_field('projet_image'); ?>" alt="<?php the_title() ?>" class="carousel-image">
                        </a>
                    <?php endwhile;
               
            endif;
            ?>
        </div>
    </div>

    <button class="carousel-btn right">&#10095;</button>
</div>



  

    <div class="year-tabs">
       <?php if($page_query->have_posts()) :
                while($page_query->have_posts()) :
                    $page_query->the_post();
        ?>
            <a href="<?php the_permalink()?>" class="tab"><?= get_field('titre_affiche');?></a>
        <?php
             endwhile;
            endif;
        ?>
    </div>


    <!-- ========================= -->
    <!--     CARROUSEL 2 (ASC)     -->
    <!-- ========================= -->
    <div class="carousel-wrapper">
        <button class="carousel-btn left">&#10094;</button>

        <div class="carousel-container">
            <div class="carousel-track" data-direction="-1">
                <?php 
                if ($projet_query_reverse->have_posts()) :
                    
                        while ($projet_query_reverse->have_posts()) :
                            $projet_query_reverse->the_post(); ?>
                            <a href=" <?php the_permalink(); ?>" class="carousel-slide">
                                <img src="<?php echo get_field('projet_image'); ?>" alt="<?php the_title() ?>" class="carousel-image">
                            </a>
                        <?php endwhile;
                  
                endif;
                ?>
            </div>
        </div>

        <button class="carousel-btn right">&#10095;</button>
    </div>

    <div class="credits-section">
    <h2 class="credits-title">Crédits</h2>
    
    <div class="credits-container">
        <div class="credits-track">
            <!-- Crédit 1 -->
            <div class="credit-item">
                <div class="credit-image">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Constantin.jpg" alt="Personne 1">
                </div>
                <div class="credit-info">
                    <h3>Constantin Schmouker</h3>
                    <p class="credit-role">Chargé de projet</p>
                    <p class="credit-desc">Coordination des équipes techniques et créatives, planification des sprints, suivi des délais, et assurance de la cohérence globale du projet.</p>
                    <div class="credit-links">
                        <a href="https://www.behance.net/constanschmouk1" class="social-link">Behance</a>
                        <a href="https://www.linkedin.com/in/constantin-schmouker-04b678324/" class="social-link">LinkedIn</a>
                    </div>
                </div>
            </div>
                <div class="octagon-svg octagon-1">
        <img src="<?= get_stylesheet_directory_uri(); ?>/images/octogon.svg" alt="" style="width: 100%; height: auto;">
    </div>

    <div class="octagon-svg octagon-2">
        <img src="<?= get_stylesheet_directory_uri(); ?>/images/octogon.svg" alt="" style="width: 100%; height: auto;">
    </div>
            <!-- Crédit 2 -->
            <div class="credit-item reverse">
                <div class="credit-image">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Leyna.jpg" alt="Personne 2">
                </div>
                <div class="credit-info">
                    <h3>Leyna Feknous</h3>
                    <p class="credit-role">Programmeuse back-end </p>
                    <p class="credit-desc">Configuration et développement sur WordPress, gestion ACF, requêtes personnalisées et optimisation des performances.</p>
                    <div class="credit-links">
                        <a href="https://www.behance.net/Leyna_Feknous" class="social-link">Behance</a>
                        <a href="https://www.linkedin.com/in/leyna-feknous-664351297/" class="social-link">LinkedIn</a>
                    </div>
                </div>
            </div>
                

    <div class="octagon-svg octagon-2">
        <img src="<?= get_stylesheet_directory_uri(); ?>/images/octogon.svg" alt="" style="width: 100%; height: auto;">
    </div>
            <!-- Crédit 3 -->
            <div class="credit-item">
                <div class="credit-image">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Hanson.jpg" alt="Personne 3">
                </div>
                <div class="credit-info">
                    <h3>Hanson Tan</h3>
                    <p class="credit-role">Programmeur front-end</p>
                    <p class="credit-desc">Conception et développement d'animations CSS/JS avancées, effets de scroll, micro-interactions et expériences utilisateur fluides et immersives.</p>
                    <div class="credit-links">
                        <a href="https://www.behance.net/hansontan4" class="social-link">Behance</a>
                        <a href="https://www.linkedin.com/in/tanhanson/" class="social-link">LinkedIn</a>
                    </div>
                </div>
            </div>

            <!-- Crédit 4 -->
            <div class="credit-item reverse">
                <div class="credit-image">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Guillaume.jpg" alt="Personne 4">
                </div>
                <div class="credit-info">
                    <h3>Guillaume Nagy</h3>
                    <p class="credit-role">Programmeur front-end</p>
                    <p class="credit-desc">Développement de la structure HTML/CSS, responsive design, composants réutilisables et intégration pixel-perfect des maquettes.</p>
                    <div class="credit-links">
                        <a href="https://www.behance.net/guillaumenagy" class="social-link">Behance</a>
                        <a href="https://www.linkedin.com/in/guillaume-nagy-435062361/" class="social-link">LinkedIn</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>              
</main>

<?php get_footer(); ?>
