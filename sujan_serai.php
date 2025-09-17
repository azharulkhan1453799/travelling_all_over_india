<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="style.css">
  <script defer src="app.js"></script>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white">
<?php
include 'header1.php';
?>

  <!-- Main Content + Sidebar -->
  <div class="max-w-7xl mx-auto px-4 py-10 grid grid-cols-1 md:grid-cols-3 gap-8">

    <!-- Left Content -->
    <main class="md:col-span-2 space-y-6">
      <h1 class="text-3xl font-bold text-yellow-700 text-center">Suján The Serai — A Desert Oasis of Luxury</h1>

      <p class="text-lg">
        Set on a 100-acre private estate in the Thar Desert, SUJÁN The Serai is a serene retreat inspired by the grand caravanserais of Rajputana royalty. Crafted by local artisans using golden Jaisalmer sandstone, this luxurious tented camp features majestic architecture, tranquil pools, and refined detailing that reflects the soul of the desert.
      </p>

      <p class="text-lg">
        The camp offers 21 elegant tents, including 6 deluxe tented suites with private gardens and heated plunge pools, and a royal tented suite complete with a private spa, dining pavilion, and pool. It’s the perfect base to explore Jaisalmer’s golden fort while experiencing unmatched privacy, wellness, and authentic Rajasthani charm.
      </p>

      <div class="text-center">
        <a href="book-now.html" class="bg-yellow-600 hover:bg-yellow-700 text-white font-semibold px-6 py-3 rounded-lg shadow-md transition inline-block">
          Book Now
        </a>
      </div>
    </main>

    <!-- Right Sidebar Image Slider -->
    <aside class="md:col-span-1 flex flex-col items-center">
      <div class="relative w-full h-80 overflow-hidden rounded-lg shadow-lg">
        <!-- Slider Images -->
        <div id="slider" class="w-full h-full">
          <img src="images/sujan_serai1.png" alt="The Serai 1" class="w-full h-full object-cover hidden">
          <img src="images/sujan_serai3.png" alt="The Serai 2" class="w-full h-full object-cover hidden">
          <img src="images/sujan_serai2.png" alt="The Serai 3" class="w-full h-full object-cover hidden">
        </div>

        <!-- Prev Button -->
        <button onclick="prevSlide()" 
          class="absolute top-1/2 left-3 -translate-y-1/2 bg-black/60 text-white px-3 py-2 rounded-full hover:bg-black transition">
          ‹
        </button>

        <!-- Next Button -->
        <button onclick="nextSlide()" 
          class="absolute top-1/2 right-3 -translate-y-1/2 bg-black/60 text-white px-3 py-2 rounded-full hover:bg-black transition">
          ›
        </button>
      </div>

      <!-- Dots Indicator -->
      <div class="flex space-x-2 mt-3" id="dots"></div>
    </aside>
  </div>

   <!-- ✅ Full Centered Booking Info Section -->
<div class="w-full flex justify-center mt-12 px-4 mb-12">
  <div class="max-w-3xl text-center">
    <p class="font-semibold text-gray-700 text-lg md:text-xl">
      Suján The Serai Jaisalmer, Hotel (4)
    </p>

    <h2 class="text-3xl md:text-4xl font-bold text-yellow-700 mt-8">
      SUJÁN The Serai, Jaisalmer — Luxury in the Thar Desert
    </h2>

    <section class="space-y-6 mt-8">
      <div>
        <h3 class="text-xl font-semibold text-gray-800">Stay in opulent tented suites inspired by royal caravans, complete with private plunge pools and desert views.</h3>
      </div>
      <div>
        <h3 class="text-xl font-semibold text-gray-800">Authentic & Sustainable — Built with local materials and rooted in Rajasthani traditions, Suján blends luxury with eco-conscious living.</h3>
      </div>
      <div>
        <h3 class="text-xl font-semibold text-gray-800">Curated Experiences — From camel safaris and sunset dunes to stargazing under open skies, every moment here is crafted to inspire.</h3>
      </div>
      <div>
        <h3 class="text-xl font-semibold text-gray-800">Farm-to-Table Dining — Relish seasonal, organic meals prepared using ingredients grown on-site or sourced locally.</h3>
      </div>
      <div>
        <h3 class="text-xl font-semibold text-gray-800">Holistic Wellness — Rejuvenate at the Suján Spa with ancient therapies and natural treatments in a serene desert setting.</h3>
      </div>
      <div>
        <h3 class="text-xl font-semibold text-gray-800">Unparalleled Privacy — Set on 100 acres of private land, it offers complete tranquility, ideal for romantic escapes or soulful retreats.</h3>
      </div>
    </section>
  </div>
</div>

<!-- JavaScript -->
<script>
  const slides = document.querySelectorAll("#slider img");
  const dotsContainer = document.getElementById("dots");
  let currentIndex = 0;

  // Create dots dynamically
  slides.forEach((_, i) => {
    const dot = document.createElement("button");
    dot.classList.add("w-3", "h-3", "rounded-full", "bg-gray-400", "focus:outline-none");
    dot.addEventListener("click", () => {
      currentIndex = i;
      showSlide(currentIndex);
    });
    dotsContainer.appendChild(dot);
  });

  const dots = dotsContainer.querySelectorAll("button");

  function showSlide(index) {
    slides.forEach((slide, i) => {
      slide.classList.add("hidden");
      if (i === index) {
        slide.classList.remove("hidden");
      }
    });
    dots.forEach((dot, i) => {
      dot.classList.remove("bg-yellow-500");
      dot.classList.add("bg-gray-400");
      if (i === index) {
        dot.classList.add("bg-yellow-500");
      }
    });
  }

  function nextSlide() {
    currentIndex = (currentIndex + 1) % slides.length;
    showSlide(currentIndex);
  }

  function prevSlide() {
    currentIndex = (currentIndex - 1 + slides.length) % slides.length;
    showSlide(currentIndex);
  }

  // Show first slide initially
  showSlide(currentIndex);
</script>

  <!-- Footer -->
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
