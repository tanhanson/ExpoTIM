<?php get_header(); 


$decription = get_field('projet_description');
$image = get_field('projet_image');
$image_2 = get_field('projet_deuxieme_image');
$equipe = get_field('projet_owner');
$lien = get_field('projet_lien');

$type ='';

if(has_term('terre', 'projet_type')){
    $type ='terre';
}
else if(has_term('arcade', 'projet_type')){
    $type ='arcade';
}
else if(has_term('finissant', 'projet_type')){
    $type ='finissant';
}

$video_url_brute = get_field('projet_video');
$video_id = '';

if (!empty($video_url_brute)) {
    preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $video_url_brute, $matches);
    $video_id = isset($matches[1]) ? $matches[1] : '';
}

$embed_url = "https://www.youtube.com/embed/" . $video_id . "?autoplay=0&mute=1&loop=1&playlist=" . $video_id . "&controls=1&rel=0&modestbranding=1&showinfo=0&iv_load_policy=3&playsinline=1&fs=1";
?>
    <svg width="0" height="0" aria-hidden="true" style="position:absolute; top:0; left:0; visibility:hidden; pointer-events:none;">
      <filter id="shadow"
              x="-1" y="-1" width="3" height="3"
              color-interpolation-filters="sRGB"
              primitiveUnits="objectBoundingBox">        
        <feGaussianBlur in="SourceGraphic" stdDeviation="0.02" result="blurredImage"></feGaussianBlur>        
        <feOffset in="blurredImage" dx="0.03" dy="0.03" result="offsetShadow"></feOffset>        
        <feTurbulence type="fractalNoise" baseFrequency=".01" result="noiseMap"></feTurbulence>        
        <feDisplacementMap in="offsetShadow" in2="noiseMap" scale="0.01" yChannelSelector="R" result="distortedShadow"></feDisplacementMap>        
        <feComponentTransfer in="distortedShadow" result="finalShadow">
          <feFuncA type="linear" slope="0.9"></feFuncA>
        </feComponentTransfer>
        <feBlend in="SourceGraphic" in2="finalShadow" mode="normal"></feBlend>
      </filter>
    </svg>
    <main class="single <?= $type; ?>">
        
        <div class="titre"><?php the_title(); ?></div>
        <div class="entete">
            <div class="octogone_out un">
                    <div class="octogone_in"></div>
            </div>
            <div class="octogone_out deux">
                    <div class="octogone_in"></div>
            </div>
            <div class="octogone_out trois">
                    <div class="octogone_in"></div>
            </div>
            
            <div class="section-affiche">
                <?php if(!empty($image_2)) : ?>
                    <div class="conteneur-affiche interactif" onclick="this.classList.toggle('swapped')">
                        <img src="<?= $image;?>" alt="" class="img-pile img-1">
                        <img src="<?= $image_2;?>" alt="" class="img-pile img-2">
                    </div>
                <?php else: ?>
                    <div class="conteneur-affiche">
                    <img src="<?= $image;?>" alt="">
                </div>
                <?php endif; ?>
                
                <div class="equipe"><?= $equipe; ?></div>

                <?php if (!empty($lien)) : ?>
                    <a href="<?= $lien ?>" class="lien_projet">Lien du projet</a>
                <?php endif; ?>
            </div>
            <div class="section-desc">
                <div class="titre-desc"><?php the_title(); ?>
                </div>
                 
                <div class="texte-desc"> <?= $decription;?></div>
            </div>
        </div>
        <?php if($video_id): ?>
    <div class="section-video full-width">
        <div class="video-container">
            <iframe 
                src="<?= $embed_url; ?>" 
                frameborder="0" 
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                allowfullscreen>
            </iframe>
            </div>

        <div class="octogone_out cinq">
            <div class="octogone_in"></div>
        </div>
    </div>
    <?php endif; ?>
    </main>
<?php get_footer(); ?>