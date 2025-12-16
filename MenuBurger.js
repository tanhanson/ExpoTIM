let menuDescendant = document.querySelector('.menu-descendant')
let boutonBurger = document.getElementById('boutonBurger');
let body = document.body;
let overlay = document.querySelector('.menu-overlay');


function gererMenu(){
    menuDescendant.classList.toggle('ouvert');
    boutonBurger.classList.toggle('ouvert');
    body.classList.toggle('ouvert');
    document.documentElement.classList.toggle('ouvert');
}


boutonBurger.addEventListener('click', gererMenu);
overlay.addEventListener('click',gererMenu);

// Function to handle Search Bar Animation
function initSearchAnimation() {
    const searchTrigger = document.getElementById('searchTrigger');
    // Select the parent container that needs the .active class
    const searchContainer = document.querySelector('.bouton-recherche'); 
    const searchInput = document.querySelector('.search-field');

    if (searchTrigger && searchContainer) {
        searchTrigger.addEventListener('click', function(e) {
            e.preventDefault(); // Stop any default link behavior
            
            // Toggle the 'active' class to trigger CSS transition
            searchContainer.classList.toggle('active');
            
            // If opening, focus the input automatically
            if (searchContainer.classList.contains('active') && searchInput) {
                setTimeout(() => {
                    searchInput.focus();
                }, 100); 
            }
        });

        // Optional: Close search if clicking outside of it
        document.addEventListener('click', function(event) {
            const isClickInside = searchContainer.contains(event.target);
            if (!isClickInside && searchContainer.classList.contains('active')) {
                searchContainer.classList.remove('active');
            }
        });
    }
}

// Run the function when DOM is ready
document.addEventListener('DOMContentLoaded', initSearchAnimation);