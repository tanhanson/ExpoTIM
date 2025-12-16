<?php
/**
 * Template Name: À Propos
*/

get_header(); 

$image_dir = get_template_directory_uri() . '/images/';

// Images pour la page À Propos
$image_1 = $image_dir . 'propos1.jpg';
$image_2 = $image_dir . 'propos2.jpg';
$image_3 = $image_dir . 'propos3.jpg';
$default_image = $image_dir . 'tim.png';

// Définitions des icônes et descriptions
$logiciels = [
    'Photoshop' => [
        'icon' => 'Photoshop.svg',
        'desc' => 'Logiciel de retouche photo et création graphique'
    ],
    'Illustrator' => [
        'icon' => 'Illustrator.svg',
        'desc' => 'Logiciel de création vectorielle pour l\'illustration'
    ],
    'Premiere Pro' => [
        'icon' => 'PremierePro.svg',
        'desc' => 'Logiciel de montage vidéo professionnel'
    ],
    'Audition' => [
        'icon' => 'Audition.svg',
        'desc' => 'Logiciel de traitement audio et montage sonore'
    ],
    'HTML/CSS' => [
        'icon' => 'htmlcss.svg',
        'desc' => 'Langages de base pour le développement web'
    ],
    'JavaScript' => [
        'icon' => 'javascript.svg',
        'desc' => 'Langage de programmation pour le web interactif'
    ],
    'Maya' => [
        'icon' => 'Maya.svg',
        'desc' => 'Logiciel de modélisation et animation 3D avancée'
    ],
    'Figma' => [
        'icon' => 'Figma.svg',
        'desc' => 'Outil de design d\'interface et prototypage collaboratif'
    ],
    'Wordpress' => [
        'icon' => 'WordPress.svg',
        'desc' => 'Système de gestion de contenu (CMS) populaire'
    ],
    'Unity' => [
        'icon' => 'Unity.svg',
        'desc' => 'Moteur de jeu pour le développement 3D et 2D'
    ],
    'After Effects' => [
        'icon' => 'AfterEffects.svg',
        'desc' => 'Logiciel d\'animation et d\'effets visuels'
    ],
    'React' => [
        'icon' => 'React-icon.svg',
        'desc' => 'Bibliothèque JavaScript pour interfaces utilisateur'
    ],

    'Unreal Engine' => [
        'icon' => 'UnrealEngine.svg',
        'desc' => 'Moteur de jeu pour expériences immersives réalistes'
    ],
    'Da Vinci Resolve' => [
        'icon' => 'DaVinciResolve.svg',
        'desc' => 'Suite complète pour montage, colorimétrie et audio'
    ],
    'Blender' => [
        'icon' => 'Blender.svg',
        'desc' => 'Logiciel gratuit de modélisation et animation 3D'
    ],
    'Three.js' => [
        'icon' => 'Three.js.svg',
        'desc' => 'Bibliothèque JavaScript pour graphiques 3D web'
    ]

];

function get_logo_url($icon_name) {
    return get_template_directory_uri() . '/images/' . $icon_name;
}

?>
<div class="octo1">
            <div class="sub-octo1"></div>
        </div>
<main class="page-a-propos">
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">À PROPOS</h1>
            <p class="page-subtitle">Découvrez le parcours académique des étudiants en Techniques d'intégration multimédia</p>
        </div>

        <div class="timeline-grid">
            <!-- 1ère Année -->
            <div class="content-card odd">
                <h2 id = "un" class="year-title ">1ère Année</h2>
                <p class="year-description">Acquisition des bases du design graphique, de la programmation et de la création vidéo</p>

                
                <div class="skills-section">
                    <h3 class="skills-title">Logiciels Maîtrisés</h3>
                    <div class="skills-grid">
                        <?php 
                        $skills_year1 = ['Photoshop', 'Illustrator', 'Premiere Pro', 'Audition', 'HTML/CSS', 'JavaScript'];
                        foreach ($skills_year1 as $skill): 
                            $data = $logiciels[$skill] ?? ['icon' => 'octogon.svg', 'desc' => 'Description non disponible'];
                        ?>
                        <div class="skill-item" data-desc="<?php echo esc_attr($data['desc']); ?>">
                            <div class="skill-content">
                                <span class="skill-name"><?php echo $skill; ?></span>
                                <div class="skill-desc-dropdown">
                                    <p><?php echo $data['desc']; ?></p>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div id = "octagon1" class="octagon-svg octagon-2">
                    <img src="<?= get_stylesheet_directory_uri(); ?>/images/octogon.svg" alt="" style="width: 100%; height: auto;">
    </div>

   
            </div>

            <!-- Image 1 -->
            <div class="image-card even">
                <img src="<?php echo file_exists(get_template_directory() . '/images/propos1.jpg') ? $image_1 : $default_image; ?>" 
                     alt="Design Graphique" class="styled-image">
            </div>

            <!-- Image 2 -->
            <div class="image-card odd">
                <img src="<?php echo file_exists(get_template_directory() . '/images/propos2.jpg') ? $image_2 : $default_image; ?>" 
                     alt="Projet TIM" class="styled-image">
            </div>

            <!-- 2ème Année -->
            <div class="content-card even">
                <h2 id = "deux" class="year-title">2ème Année</h2>
                <p class="year-description">Acquisition de la 3D et développement web avancé</p>
                
                <div class="skills-section">
                    <h3 class="skills-title">Nouvelles Expertises</h3>
                    <div class="skills-grid">
                        <?php 
                        $skills_year2 = ['Maya', 'Figma', 'Wordpress', 'Unity', 'After Effects', 'React'];
                        foreach ($skills_year2 as $skill): 
                            $data = $logiciels[$skill] ?? ['icon' => 'octogon.svg', 'desc' => 'Description non disponible'];
                        ?>
                        <div class="skill-item" data-desc="<?php echo esc_attr($data['desc']); ?>">
                            <div class="skill-content">
                                <span class="skill-name"><?php echo $skill; ?></span>
                                <div class="skill-desc-dropdown">
                                    <p><?php echo $data['desc']; ?></p>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="skills-section second">
                    <h3 class="skills-title">Compétences Avancées</h3>
                    <div class="skills-grid">
                        <?php 
                        $skills_year2_advanced = ['Interfaces Web Réactives', 'Animation 3D', 'Prototypage UX/UI', 'Développement Frontend'];
                        foreach ($skills_year2_advanced as $skill): 
                            $data = $logiciels[$skill] ?? ['icon' => 'octogon.svg', 'desc' => 'Description non disponible'];
                        ?>
                        <div class="skill-item" data-desc="<?php echo esc_attr($data['desc']); ?>">
                            <div class="skill-content">
                                <span class="skill-name"><?php echo $skill; ?></span>
                                <div class="skill-desc-dropdown">
                                    <p><?php echo $data['desc']; ?></p>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div id = "octagon2" class="octagon-svg octagon-1">
                 <img src="<?= get_stylesheet_directory_uri(); ?>/images/octogon.svg" alt="" style="width: 100%; height: auto;">
            </div>
            </div>

            <!-- Section Finissants -->
            <div class="content-card odd">
                <h2 id = "trois" class="year-title">Finissants</h2>
                <p class="year-description">Spécialisation avancée avec des outils professionnels de l'industrie</p>
                
                <div class="skills-section">
                    <h3 class="skills-title">Spécialisations au Choix</h3>
                    <div class="skills-grid">
                        <?php 
                        $skills_final = ['Unreal Engine', 'Da Vinci Resolve', 'Blender', 'Three.js'];
                        foreach ($skills_final as $skill): 
                            $data = $logiciels[$skill] ?? ['icon' => 'octogon.svg', 'desc' => 'Description non disponible'];
                        ?>
                        <div class="skill-item" data-desc="<?php echo esc_attr($data['desc']); ?>">
                            <div class="skill-content">
                                <span class="skill-name"><?php echo $skill; ?></span>
                                <div class="skill-desc-dropdown">
                                    <p><?php echo $data['desc']; ?></p>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Image 3 -->
            <div class="image-card even">
                <img src="<?php echo file_exists(get_template_directory() . '/images/propos3.jpg') ? $image_3 : $default_image; ?>" 
                     alt="Projets Avancés" class="styled-image">
            </div>
        </div>

        <div id = "octagon3" class="octagon-svg octagon-2">
            <img src="<?= get_stylesheet_directory_uri(); ?>/images/octogon.svg" alt="" style="width: 100%; height: auto;">
    </div>
    </div>
</main>

<?php get_footer(); ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Ajouter les icônes dynamiquement en fonction du nom de la compétence
    const skillsMap = <?php echo json_encode($logiciels); ?>;
    
    document.querySelectorAll('.skill-item').forEach(item => {
        const skillName = item.querySelector('.skill-name').textContent.trim();
        const skillData = skillsMap[skillName];
        
        if (skillData && skillData.icon) {
            const iconUrl = '<?php echo get_template_directory_uri(); ?>/images/' + skillData.icon;
            
            // Créer l'élément d'icône
            const iconElement = document.createElement('div');
            iconElement.className = 'skill-icon';
            iconElement.style.backgroundImage = `url('${iconUrl}')`;
            
            // Insérer l'icône au début du skill-content
            const skillContent = item.querySelector('.skill-content');
            skillContent.style.paddingLeft = '50px';
            skillContent.style.position = 'relative';
            
            iconElement.style.position = 'absolute';
            iconElement.style.left = '15px';
            iconElement.style.top = '50%';
            iconElement.style.transform = 'translateY(-50%)';
            iconElement.style.width = '24px';
            iconElement.style.height = '24px';
            iconElement.style.backgroundSize = 'contain';
            iconElement.style.backgroundRepeat = 'no-repeat';
            iconElement.style.backgroundPosition = 'center';
            
            skillContent.insertBefore(iconElement, skillContent.firstChild);
        }
        
        // Gestion du dropdown au clic
        item.addEventListener('click', function(e) {
            // Fermer tous les autres dropdowns
            document.querySelectorAll('.skill-item.active').forEach(activeItem => {
                if (activeItem !== this) {
                    activeItem.classList.remove('active');
                }
            });
            
            // Ouvrir/fermer le dropdown actuel
            this.classList.toggle('active');
            
            // Empêcher la propagation pour ne pas fermer immédiatement
            e.stopPropagation();
        });
    });
    
    // Fermer les dropdowns en cliquant ailleurs
    document.addEventListener('click', function() {
        document.querySelectorAll('.skill-item.active').forEach(item => {
            item.classList.remove('active');
        });
    });
});
</script>