<?php 
/*
Template Name: Choix Galeries
*/
get_header();

$filtre = array(
    'post_type' => 'page',
    'meta_key' => '_wp_page_template',
    'meta_value' => 'galerie.php',
    'orderby' => 'menu_order',
    'order' => 'ASC'
);

$requete = new WP_Query($filtre);
?>

<main class="choix-galeries">
    <div class="titre-choix-gal"><?php the_title();?></div>
    <nav class="conteneur-bouton">
         <?php if($requete->have_posts()) :
            while($requete->have_posts()) :
                $requete->the_post();
    ?>
        <a href="<?php the_permalink();?>" class="bouton-gal">
            <img src="<?= get_template_directory_uri()?>/images/<?=         get_field('projets_presentes')?>.png" alt="">
            <span class="<?= get_field('projets_presentes')?>" ><?= get_field('titre_affiche') ?></span>
        </a>
    <?php 
        endwhile;
        endif;
    ?>
    </nav>
   
</main>

<?php get_footer();?>