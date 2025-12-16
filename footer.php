        <?php 
        $reseau_query = new WP_Query([
            'post_type'      => 'reseau',
            'posts_per_page' => -1,
        ]);
        
        ?>
        <footer>
            <!-- <div class="octogone_out oct_f1">
                    <div class="octogone_in"></div>
            </div>
            <div class="octogone_out oct_f2">
                    <div class="octogone_in"></div>
            </div> -->
            <div class="grand titres" id="tim">TIM</div>
            <div class="petit titres" id="ensemble">ENSEMBLE</div>
            <div class="conteneur-footer">
                <div class="menu-footer">
                    <div>Menu</div>
                    <?php 
                        wp_nav_menu(array(
                        'theme_location' => 'footer-menu',
                        'container' => false,
                        ));
                    ?>
                </div>
                <div class="contact-footer">
                    <div class="contact-info">
                        <div>Nous joindre</div>
                        <div>Collège de Maisonneuve</div>
                        <div>3800 Sherbrook Montréal, Québec H1X 2A2</div>
                        <div>514-254-7131</div>
                    </div>
                    <div class="contact-media">
                        <?php if($reseau_query->have_posts()) :
                                while($reseau_query->have_posts()) :
                                    $reseau_query->the_post();
                        ?>
                        
                        <a href="<?= get_field('lien_reseau')?>">
                            <img src="<?= get_field('image_reseau'); ?>" alt="">
                        </a>      
                        <?php
                            endwhile;
                            endif;
                        ?>
                        
                        
                    </div>
                </div>
            </div>
            <div class="conteneur-copyright">
                <div>2025-2026 | Collège de Maisonneuve</div>
                <div>Technique d'intégration multimédia | Tout droits réservés</div>
            </div>
        
        </footer>
    <?php wp_footer(); ?> 
    </body>
</html>