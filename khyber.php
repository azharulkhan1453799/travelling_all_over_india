<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <script defer src="app.js"></script>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans leading-relaxed">
<?php
include 'header1.php';
?>

  <!-- Main Content + Sidebar -->
  <div class="max-w-7xl mx-auto px-4 py-10 grid grid-cols-1 md:grid-cols-3 gap-8">

    <!-- Left Content -->
    <main class="md:col-span-2 space-y-6">
      <h1 class="text-3xl font-bold text-yellow-700 text-center">
        The Khyber Himalayan Resort & Spa — India's only boutique luxury ski-resort
      </h1>

      <p class="text-lg">
        Nestled in the heart of a lush coniferous forest across 7 acres, The Khyber Himalayan Resort & Spa is a luxurious mountain retreat that offers a perfect blend of elegance, adventure, and natural beauty. With 85 beautifully appointed rooms, rich interiors, gourmet dining, and the award-winning Khyber Spa by L’Occitane, every moment here is designed to indulge the senses.
      </p>

      <p class="text-lg">
        Just a short stroll from the famed Gulmarg Gondola—the world’s highest ski lift—the resort opens doors to year-round adventures. In winter, ski down Asia’s finest powdery slopes. In spring and summer, explore meadows in full bloom, picnic in pine-scented woods, or play golf at the world’s highest course. Whether you’re chasing snow or serenity, The Khyber promises an unforgettable Himalayan escape.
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
          <img src="images/khyber1.png" alt="Khyber Resort 1" class="w-full h-full object-cover hidden">
          <img src="images/khyber2.png" alt="Khyber Resort 2" class="w-full h-full object-cover hidden">
          <img src="images/khyber3.png" alt="Khyber Resort 3" class="w-full h-full object-cover hidden">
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
      Khyber Hotel, Gulmarg Kashmir Booking (5)
    </p>

    <h2 class="text-3xl md:text-4xl font-bold text-yellow-700 mt-8">
      The Khyber Himalayan Resort & Spa, Gulmarg
    </h2>

    <section class="space-y-6 mt-8">
      <div>
        <h3 class="text-xl font-semibold text-gray-800">Nestled in the heart of Gulmarg’s pine forest</h3>
      </div>
      <div>
        <h3 class="text-xl font-semibold text-gray-800">Spectacular views of the snow-covered Himalayas</h3>
      </div>
      <div>
        <h3 class="text-xl font-semibold text-gray-800">Luxurious rooms and private cottages</h3>
      </div>
      <div>
        <h3 class="text-xl font-semibold text-gray-800">Khyber Spa by L’Occitane for deep relaxation</h3>
      </div>
      <div>
        <h3 class="text-xl font-semibold text-gray-800">Walkable access to the Gulmarg Gondola</h3>
      </div>
      <div>
        <h3 class="text-xl font-semibold text-gray-800">Skiing, trekking & high-altitude golf experiences</h3>
      </div>
      <div>
        <h3 class="text-xl font-semibold text-gray-800">Authentic Kashmiri dining and cozy mountain vibes</h3>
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
