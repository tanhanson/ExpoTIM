<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&display=swap" rel="stylesheet">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<div class="menu-overlay"></div>

<header>
    
    <div class="barre-entete">
        <div class="bouton" id="boutonBurger">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <a href="<?= home_url()?>" class="menu-logo">
            <?php   
                $icone_site = get_site_icon_url(64);
                if($icone_site) : 
            ?>
                <img src="<?= esc_url($icone_site); ?>" alt="Accueil">
            <?php else : ?>
                <span>TIM ENSEMBE</span>
            <?php endif; ?>
        </a>

        <div class="bouton-recherche">
            <div class="search-form-wrapper">
                <form role="search" method="get" class="search-form" action="<?php echo home_url( '/' ); ?>">
                    <input type="hidden" name="post_type" value="projet" />
                    <input type="search" class="search-field" 
                           placeholder="Rechercher..." 
                           value="<?php echo get_search_query(); ?>" name="s" />
                </form>
            </div>
            <div class="search-trigger" id="searchTrigger">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            </div>
        </div>
    </div>
    <div class="menu-descendant" id="menuPrincipal">
       <nav>
           <?php 
               wp_nav_menu(array(
                   'theme_location' => 'header-menu',
                   'container' => false,
               ));
           ?>    
       </nav>
    </div>
        
        
    
</header>



