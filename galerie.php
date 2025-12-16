<?php 
/*
Template Name: Galerie
*/
get_header();

$parent_slug = 'annee'; 
$parent_terme = get_term_by('slug', $parent_slug, 'category');
$liste_annees = array();

if ($parent_terme) {

    $liste_annees = get_categories(array(
        'taxonomy'   => 'category',
        'parent'     => $parent_terme->term_id,
        'hide_empty' => false,
        'orderby'    => 'name',
        'order'      => 'ASC', 
    ));
}

$annee_actuelle = isset($_GET['annee']) ? sanitize_text_field($_GET['annee']) : '';

$filtre = array(
    'post_type'      => 'projet',
    'posts_per_page' => -1,
    'tax_query'      => array(
        'relation' => 'AND',
        array(
            'taxonomy' => 'projet_type',
            'field'    => 'slug',
            'terms'    => get_field('projets_presentes'),
        ),
    ),
);

if ($annee_actuelle) {
    $filtre['tax_query'][] = array(
        'taxonomy' => 'category',
        'field'    => 'slug',
        'terms'    => $annee_actuelle,
    );
}

$requete = new WP_Query($filtre);
?>

<main class="gal1 <?= get_field('projets_presentes')?>">
    <div class="entete">    
        <div class="sectiontitre">
            <h1 class="big-title"><?php the_title(); ?></h1>
        </div>
    </div>

    <section class="desc">
        <div>
            <h1>Description réalisation</h1>
            <p> <?= get_field('gal_description') ?> </p>
        </div>
        <div class="octo1">
            <div class="sub-octo1"></div>
        </div>
    </section>

    <section class="filtre">
        <div class="octo2">
            <div class="sub-octo2"></div>
        </div>
        <div>
            <h2 class="titre-filtre">Années</h2>
            
            <select id="annee" name="annee-filtre" onchange="if(this.value) window.location.href='?annee='+this.value; else window.location.href='?';">
                
                <option value="">Toutes les années</option>
                
                <?php 
                foreach($liste_annees as $cat_annee) : 
                    $selected = ($annee_actuelle == $cat_annee->slug) ? 'selected' : '';
                ?>
                    <option value="<?= $cat_annee->slug ?>" <?= $selected ?>>
                        <?= $cat_annee->name ?>
                    </option>
                <?php endforeach; ?>
                
            </select>
        </div>
    </section>
    
    <section class="galerie">
        <?php  
            if($requete->have_posts()) :
                while($requete->have_posts()) :
                  $requete->the_post(); 
        ?>
        
            <?php get_template_part('template-parts/carte-projet'); ?>
         
        <?php 
                endwhile;
                wp_reset_postdata();
            else : 
        ?>
            <p>Aucun projet trouvé pour cette année.</p> 
            <?php endif; ?>
    </section>
</main>
<?php get_footer(); ?>