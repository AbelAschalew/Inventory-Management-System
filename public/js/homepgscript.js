 document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.slide');
            const indicators = document.querySelectorAll('.indicator');
            let currentSlide = 0;
            let slideInterval = setInterval(nextSlide, 5000);

            function nextSlide() {
                goToSlide((currentSlide + 1) % slides.length);
            }

            function goToSlide(n) {
                slides[currentSlide].classList.remove('active');
                indicators[currentSlide].classList.remove('active');
                currentSlide = n;
                slides[currentSlide].classList.add('active');
                indicators[currentSlide].classList.add('active');
            }

            indicators.forEach(indicator => {
                indicator.addEventListener('click', function() {
                    clearInterval(slideInterval);
                    goToSlide(parseInt(this.getAttribute('data-slide')));
                    slideInterval = setInterval(nextSlide, 5000);
                });
            });

            // Pause slideshow on hover
            const slideshow = document.querySelector('.slideshow');
            slideshow.addEventListener('mouseenter', () => {
                clearInterval(slideInterval);
            });

            slideshow.addEventListener('mouseleave', () => {
                slideInterval = setInterval(nextSlide, 5000);
            });
        });