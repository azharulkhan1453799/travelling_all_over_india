<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Festival Tour of India</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      scroll-behavior: smooth;
    }
    .festival-card {
      transition: all 0.3s ease;
      border-radius: 16px;
      overflow: hidden;
    }
    .festival-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    .festival-image {
      position: relative;
      overflow: hidden;
      height: 280px;
    }
    .festival-image img {
      transition: transform 0.5s ease;
      height: 100%;
      width: 100%;
      object-fit: cover;
    }
    .festival-card:hover .festival-image img {
      transform: scale(1.05);
    }
    .overlay {
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
      color: white;
      padding: 20px;
      text-align: center;
    }
    .section-title {
      position: relative;
      display: inline-block;
      margin-bottom: 40px;
    }
    .section-title:after {
      content: '';
      position: absolute;
      width: 60%;
      height: 4px;
      background: linear-gradient(to right, #f59e0b, #ef4444);
      bottom: -15px;
      left: 20%;
      border-radius: 2px;
    }
    .hero-section {
      background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1524492412937-b28074a5d7da?ixlib=rb-4.0.1&auto=format&fit=crop&w=1171&q=80');
      background-size: cover;
      background-position: center;
      height: 500px;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: white;
    }
    .cta-button {
      background: linear-gradient(to right, #f59e0b, #ef4444);
      transition: all 0.3s ease;
    }
    .cta-button:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 15px -3px rgba(245, 158, 11, 0.4);
    }
    .testimonial-card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      transition: all 0.3s ease;
    }
    .testimonial-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }
  </style>
</head>
<body class="bg-gray-50">

  <!-- Header/Navbar -->
  <?php include 'header1.php'; ?>

  <!-- Hero Section -->
 

  <!-- Festival Tour Section -->
  <section id="festivals" class="w-full bg-white py-16 px-6 md:px-16">
    <div class="max-w-6xl mx-auto">
      <!-- Heading -->
      <div class="flex justify-center">
  <h2 class="text-3xl md:text-4xl font-bold text-yellow-600 mb-4 section-title">
    Festival Tour of India
  </h2>
</div>
<br>

      <p class="text-center text-lg text-gray-700 mb-10 max-w-3xl mx-auto">
        Let's Discover Indian Festivals with Our Exclusive Festival Tour Packages
      </p>

      <!-- Content -->
      <div class="max-w-6xl mx-auto space-y-6 text-gray-700 leading-relaxed text-justify mb-12">
        <p>
          Our <span class="font-semibold text-yellow-700">Festival Tour in India</span> package 
          is designed especially for <span class="italic">American, Canadian, European</span> and 
          other international tourists. Every needed detail is presented for you to experience 
          the vibrant spirit of India's festivals.
        </p>

        <p>
          Immerse yourself in the colorful weave of celebrations—from the playful shades of 
          <span class="font-bold text-pink-600">Holi</span> to the magical glow of 
          <span class="font-bold text-yellow-500">Diwali lights</span>. Our curated journeys 
          take you through a fascinating trip of India's most respected and loved festivals.
        </p>

        <p>
          At <span class="font-semibold text-yellow-700">India Travel</span>, we specialize in 
          creating tours that bring you closer to India's lifestyle and traditions. Whether 
          you're seeking the thrill of Holi, the devotion of Diwali, or the charm of cultural 
          fairs—you'll carry memories of joy, warmth, and true Indian hospitality.
        </p>

        <p class="font-medium text-gray-800 text-center mt-8">
          Be part of the celebration of life, love, and unity across the land of 
          incredible festivals.
        </p>
      </div>

      <!-- Festival Grid -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-16">
        <!-- Festival 1 -->
         <div class="festival-card rounded-2xl overflow-hidden shadow-lg">
          <div class="festival-image">
            <img src="images/eid2.png" alt="Eid al-Fitr Festival">
            <div class="overlay">
              <h3 class="text-xl font-bold">Eid al-Fitr</h3>
              <p class="text-sm mt-1">Festival of Breaking the Fast</p>
            </div>
          </div>
          <div class="p-4 bg-white">
            <p class="text-gray-600">Join the celebrations marking the end of Ramadan with feasts and prayers.</p>
            <a href="eid.php" class="block mt-4 text-yellow-600 font-semibold text-center">Explore Tour <i class="fas fa-arrow-right ml-2"></i></a>
          </div>
        </div>

    <div class="festival-card rounded-2xl overflow-hidden shadow-lg">
          <div class="festival-image">
            <img src="images/holi.png" alt="Holi Festival">
            <div class="overlay">
              <h3 class="text-xl font-bold">Holi Festival</h3>
              <p class="text-sm mt-1">The Festival of Colors</p>
            </div>
          </div>
          <div class="p-4 bg-white">
            <p class="text-gray-600">Experience the joy of throwing colored powders and water balloons in this vibrant spring festival.</p>
            <a href="holi.php" class="block mt-4 text-yellow-600 font-semibold text-center">Explore Tour <i class="fas fa-arrow-right ml-2"></i></a>
          </div>
        </div>

        <!-- Festival 2 -->
        <div class="festival-card rounded-2xl overflow-hidden shadow-lg">
          <div class="festival-image">
            <img src="images/hemis.png" alt="Hemis Festival">
            <div class="overlay">
              <h3 class="text-xl font-bold">Hemis Festival</h3>
              <p class="text-sm mt-1">Ladakh's Cultural Extravaganza</p>
            </div>
          </div>
          <div class="p-4 bg-white">
            <p class="text-gray-600">Witness masked dances and ancient rituals in the breathtaking landscapes of Ladakh.</p>
            <a href="hemis.php" class="block mt-4 text-yellow-600 font-semibold text-center">Explore Tour <i class="fas fa-arrow-right ml-2"></i></a>
          </div>
        </div>

        <!-- Festival 3 -->
        <div class="festival-card rounded-2xl overflow-hidden shadow-lg">
          <div class="festival-image">
            <img src="images/aoleang_monyu.png" alt="Aoleang Monyu Festival">
            <div class="overlay">
              <h3 class="text-xl font-bold">Aoleang Monyu</h3>
              <p class="text-sm mt-1">Nagaland's Spring Festival</p>
            </div>
          </div>
          <div class="p-4 bg-white">
            <p class="text-gray-600">Celebrate the new year with the Konyak tribe through traditional dances and feasts.</p>
            <a href="am.php" class="block mt-4 text-yellow-600 font-semibold text-center">Explore Tour <i class="fas fa-arrow-right ml-2"></i></a>
          </div>
        </div>

        <!-- Festival 4 -->
        
      </div>

      <!-- Additional Festivals Section -->
      <h3 class="text-2xl font-bold text-center text-gray-800 mb-8">More Celebrations to Experience</h3>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16">
        <div class="bg-yellow-50 p-6 rounded-lg flex items-start">
          <div class="bg-yellow-100 p-3 rounded-full mr-4">
            <i class="fas fa-fire text-yellow-600 text-xl"></i>
          </div>
          <div>
            <h4 class="font-semibold text-lg mb-2">Diwali</h4>
            <p class="text-gray-600">The spectacular Festival of Lights celebrated across India.</p>
          </div>
        </div>
        
        <div class="bg-green-50 p-6 rounded-lg flex items-start">
          <div class="bg-green-100 p-3 rounded-full mr-4">
            <i class="fas fa-om text-green-600 text-xl"></i>
          </div>
          <div>
            <h4 class="font-semibold text-lg mb-2">Durga Puja</h4>
            <p class="text-gray-600">Grand celebrations in West Bengal honoring Goddess Durga.</p>
          </div>
        </div>
        
        <div class="bg-blue-50 p-6 rounded-lg flex items-start">
          <div class="bg-blue-100 p-3 rounded-full mr-4">
            <i class="fas fa-water text-blue-600 text-xl"></i>
          </div>
          <div>
            <h4 class="font-semibold text-lg mb-2">Onam</h4>
            <p class="text-gray-600">Kerala's harvest festival with flower carpets and boat races.</p>
          </div>
        </div>
      </div>

      <!-- Testimonials Section -->
      

      <!-- Call to Action -->
      <div class="bg-yellow-50 rounded-2xl p-8 text-center mb-8">
        <h3 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4">Ready to Experience India's Festivals?</h3>
        <p class="text-gray-700 mb-6 max-w-2xl mx-auto">Contact us to create your personalized festival tour package tailored to your interests and schedule.</p>
        <a href="contact_us.php" class="cta-button inline-block px-8 py-3 rounded-full text-white font-semibold text-lg">Contact Us Now</a>
      </div>
    </div>
  </section>

  <!-- Script for mobile menu -->
  <script>
    const menuBtn = document.getElementById("menu-btn");
    const mobileMenu = document.getElementById("mobile-menu");

    if (menuBtn && mobileMenu) {
      menuBtn.addEventListener("click", () => {
        mobileMenu.classList.toggle("hidden");
      });
    }

    // Simple animation for festival cards when they come into view
    document.addEventListener('DOMContentLoaded', function() {
      const festivalCards = document.querySelectorAll('.festival-card');
      
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.style.opacity = 1;
            entry.target.style.transform = 'translateY(0)';
          }
        });
      }, { threshold: 0.1 });
      
      festivalCards.forEach(card => {
        card.style.opacity = 0;
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        observer.observe(card);
      });
    });
  </script>

  <?php include 'footer.php'; ?>

  
<button id="backToTop" class="fixed bottom-6 right-6 bg-black text-white p-3 rounded-full shadow-lg hidden"> 
  <i class="fas fa-arrow-up"></i>
</button>

<script>
        // Back to top button
        const backToTopButton = document.getElementById('backToTop');
        
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTopButton.classList.remove('hidden');
            } else {
                backToTopButton.classList.add('hidden');
            }
        });
        
        backToTopButton.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    </script>

</body>
</html>