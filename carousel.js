document.addEventListener('DOMContentLoaded', function () {
    const wrappers = document.querySelectorAll('.carousel-wrapper');

    wrappers.forEach((wrapper) => {
        const track = wrapper.querySelector('.carousel-track');
        const container = wrapper.querySelector('.carousel-container');
        if (!track || !container) return;

        let slides = Array.from(track.querySelectorAll('.carousel-slide'));
        if (slides.length === 0) return;

       
        let position = 0;
        const speed = parseFloat(track.dataset.speed) || 0.5; 
        const direction = track.dataset.direction === '-1' ? -1 : 1;
        
        let isPaused = false; 
        let resumeTimeout; 

        const originalSlides = slides.slice();
        originalSlides.forEach((slide) => {
            const clone = slide.cloneNode(true);
            clone.classList.add('carousel-clone');
            track.appendChild(clone);
        });
        slides = Array.from(track.querySelectorAll('.carousel-slide'));

        let loopWidth = 0;
        let slideWidth = 0;

        function computeDimensions() {
            if (originalSlides.length === 0) return;

            
            const style = window.getComputedStyle(track);
            const gap = parseFloat(style.gap || style.columnGap) || 0;

          
            slideWidth = slides[0].offsetWidth + gap;

         
            const first = originalSlides[0];
            const last = originalSlides[originalSlides.length - 1];
            const firstLeft = first.offsetLeft;
            const lastRight = last.offsetLeft + last.offsetWidth;
            
            loopWidth = (lastRight - firstLeft) + gap;
        }

        
        function normalizePosition() {
            if (!loopWidth) return;
            if (position <= -loopWidth) {
                position += loopWidth;
            } else if (position > 0) {
                position -= loopWidth;
            }
        }

       
        function animate() {
            if (!isPaused) {
                position += speed * direction;
                normalizePosition();
                track.style.transform = `translateX(${position}px)`;
            }
            requestAnimationFrame(animate);
        }

      
        const btnLeft = wrapper.querySelector('.carousel-btn.left');
        const btnRight = wrapper.querySelector('.carousel-btn.right');
        const jumpCount = 3; 

        function handleJump(dirMultiplier) {
       
            isPaused = true;
            clearTimeout(resumeTimeout);

            const moveAmount = slideWidth * jumpCount * dirMultiplier;
            const targetPos = position - moveAmount;

           
            let needsSnap = false;

          
            if (targetPos > 0) {
                position -= loopWidth;
                needsSnap = true;
            } 
          
           
            else if (targetPos < -loopWidth) {
                position += loopWidth; 
                needsSnap = true;
            }

            if (needsSnap) {
                track.style.transition = 'none';
                track.style.transform = `translateX(${position}px)`;
               
                track.offsetHeight; 
            }

            position -= moveAmount;

            track.style.transition = 'transform 0.6s cubic-bezier(0.25, 1, 0.5, 1)';
            track.style.transform = `translateX(${position}px)`;

           
            resumeTimeout = setTimeout(() => {
                track.style.transition = 'none';
                normalizePosition(); 
                track.style.transform = `translateX(${position}px)`;
                isPaused = false;
            }, 2000);
        }

        btnLeft?.addEventListener('click', () => handleJump(-1));
        btnRight?.addEventListener('click', () => handleJump(1));

        window.addEventListener('resize', () => {
            computeDimensions();
            track.style.transition = 'none';
            normalizePosition(); 
            track.style.transform = `translateX(${position}px)`;
        });

        computeDimensions(); 
        requestAnimationFrame(animate);
    });
});