<script src="js/script.js"></script>
<script>
  const animatedElements = document.querySelectorAll(".animated");

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("is-visible");
        } else {
          entry.target.classList.remove("is-visible");
        }
      });
    },
    {
      threshold: 0.1,
    }
  );

  animatedElements.forEach((element) => observer.observe(element));

  // Update copyright year dynamically
  const currentYearElement = document.getElementById('current-year');
  if (currentYearElement) {
    currentYearElement.textContent = new Date().getFullYear();
  }

  <?php if (isset($includeCarousel) && $includeCarousel): ?>
  // Testimonial Carousel - Dynamic implementation
  let currentTestimonialIndex = 0;
  let carouselInterval;
  const testimonialCarousel = document.getElementById('testimonial-carousel');
  const testimonialCards = document.querySelectorAll('.testimonial-card');
  const carouselDotsContainer = document.getElementById('carousel-dots');
  const totalTestimonials = testimonialCards.length;

  // Generate navigation dots dynamically
  function generateDots() {
    if (!carouselDotsContainer) return;
    carouselDotsContainer.innerHTML = '';
    for (let i = 0; i < totalTestimonials; i++) {
      const dot = document.createElement('button');
      dot.className = 'carousel-dot w-2 h-2 rounded-full bg-carelineGreen opacity-50 transition-opacity duration-300';
      dot.setAttribute('data-index', i);
      dot.addEventListener('click', () => {
        goToSlide(i);
      });
      carouselDotsContainer.appendChild(dot);
    }
  }

  function updateCarousel() {
    if (totalTestimonials === 0 || !testimonialCarousel) return;
    
    const wrapper = document.getElementById('testimonial-carousel-wrapper');
    if (!wrapper) return;
    const wrapperWidth = wrapper.offsetWidth;
    const cardWidth = testimonialCards[0].offsetWidth || 400;
    const gap = 20;
    
    const initialOffset = (wrapperWidth / 2) - (cardWidth / 2);
    const cardOffset = currentTestimonialIndex * (cardWidth + gap);
    const translateX = initialOffset - cardOffset;
    
    testimonialCarousel.style.transform = `translateX(${translateX}px)`;
    
    const carouselDots = document.querySelectorAll('.carousel-dot');
    carouselDots.forEach((dot, index) => {
      if (index === currentTestimonialIndex) {
        dot.classList.remove('opacity-50');
        dot.classList.add('opacity-100');
      } else {
        dot.classList.remove('opacity-100');
        dot.classList.add('opacity-50');
      }
    });
  }

  function nextTestimonial() {
    if (totalTestimonials === 0) return;
    currentTestimonialIndex = (currentTestimonialIndex + 1) % totalTestimonials;
    updateCarousel();
  }

  function goToSlide(index) {
    if (index >= 0 && index < totalTestimonials) {
      currentTestimonialIndex = index;
      updateCarousel();
      clearInterval(carouselInterval);
      startAutoRotate();
    }
  }

  function startAutoRotate() {
    if (totalTestimonials > 1) {
      carouselInterval = setInterval(nextTestimonial, 5000);
    }
  }

  // Initialize carousel
  if (totalTestimonials > 0) {
    generateDots();
    updateCarousel();
    startAutoRotate();
    
    let resizeTimer;
    window.addEventListener('resize', () => {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(() => {
        updateCarousel();
      }, 250);
    });
  }
  <?php endif; ?>
</script>
</body>
</html>

