<?php 
    get_header();
?>

<main class="recherche">
    <div class="recherche-entete">
        <h1 class="recherche-titre">
            <?= $wp_query->found_posts; ?> résultat<?php if ($wp_query->found_posts > 1) echo 's';?> trouvé  pour : <span class="terme"><?= get_search_query(); ?></span>
        </h1>
    </div>
    <span class="separateur"></span>
    <div class="recherche-resultat">
        <?php   if (have_posts()) :
                    while (have_posts()) : the_post(); 
        ?>
            <?php
                get_template_part('template-parts/carte-projet');
            ?>
        <?php       endwhile;
                endif; 
        ?>
        
    </div>


</main>



<?php get_footer(); ?>