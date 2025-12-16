<?php 
$termes = get_the_terms( get_the_ID(), 'projet_type' ); 

$chaine_slugs = '';

if ( $termes && ! is_wp_error( $termes ) ) {
    $tableau_slugs = wp_list_pluck( $termes, 'slug' );
    $chaine_slugs = join( ' ', $tableau_slugs );
}
?>

<article class="carte-projet <?= $chaine_slugs ?>">
    <a href="<?php the_permalink() ?>">
        <h2><?php the_title() ?></h2>
        <img src="<?= get_field('projet_image') ?>" alt="<?php the_title() ?>">
    </a>
</article>