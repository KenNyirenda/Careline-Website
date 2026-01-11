<!-- Scroll to Top Button -->
<button 
  id="scrollToTopBtn" 
  class="fixed bottom-12 right-8 bg-carelineBlue hover:bg-carelineGreen text-white p-4 rounded-full shadow-lg transition-all duration-300 opacity-0 pointer-events-none z-50 flex items-center justify-center group"
  aria-label="Scroll to top"
  onclick="scrollToTop()"
>
  <svg class="w-6 h-6 transform group-hover:-translate-y-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
  </svg>
</button>

<?php
// Ensure BASE_PATH is defined
if (!defined('BASE_PATH')) {
    if (file_exists(__DIR__ . '/../config/paths.php')) {
        require_once __DIR__ . '/../config/paths.php';
    } else {
        define('BASE_PATH', '');
    }
}
$basePath = defined('BASE_PATH_404') ? BASE_PATH_404 : (defined('BASE_PATH') ? BASE_PATH : '');
?>
<script src="<?php echo $basePath; ?>js/script.js" defer></script>
<script>
  // Scroll to Top Button Functionality
  const scrollToTopBtn = document.getElementById('scrollToTopBtn');
  const sections = document.querySelectorAll('section');
  
  function scrollToTop() {
    window.scrollTo({
      top: 0,
      behavior: 'smooth'
    });
  }
  
  function toggleScrollButton() {
    if (sections.length >= 3) {
      // Get the third section (index 2)
      const thirdSection = sections[2];
      if (thirdSection) {
        const thirdSectionTop = thirdSection.offsetTop;
        const scrollPosition = window.pageYOffset || document.documentElement.scrollTop;
        
        // Show button when scrolled past the second section (entering third section)
        if (scrollPosition > thirdSectionTop - 100) {
          scrollToTopBtn.classList.remove('opacity-0', 'pointer-events-none');
          scrollToTopBtn.classList.add('opacity-100');
        } else {
          scrollToTopBtn.classList.add('opacity-0', 'pointer-events-none');
          scrollToTopBtn.classList.remove('opacity-100');
        }
      }
    } else {
      // Fallback: show after scrolling 500px if less than 3 sections
      const scrollPosition = window.pageYOffset || document.documentElement.scrollTop;
      if (scrollPosition > 500) {
        scrollToTopBtn.classList.remove('opacity-0', 'pointer-events-none');
        scrollToTopBtn.classList.add('opacity-100');
      } else {
        scrollToTopBtn.classList.add('opacity-0', 'pointer-events-none');
        scrollToTopBtn.classList.remove('opacity-100');
      }
    }
  }
  
  // Check on scroll
  window.addEventListener('scroll', toggleScrollButton);
  
  // Check on page load
  toggleScrollButton();

  // Navbar Shadow on Scroll
  const navbar = document.getElementById('navbar');
  function toggleNavbarShadow() {
    const scrollPosition = window.pageYOffset || document.documentElement.scrollTop;
    if (navbar) {
      if (scrollPosition > 50) {
        navbar.classList.add('shadow-md');
      } else {
        navbar.classList.remove('shadow-md');
      }
    }
  }
  
  // Check on scroll
  window.addEventListener('scroll', toggleNavbarShadow);
  
  // Check on page load
  toggleNavbarShadow();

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

