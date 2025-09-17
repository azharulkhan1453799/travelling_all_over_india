<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="style.css">
  <script defer src="app.js"></script>
  <!-- ✅ Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans leading-relaxed">

  <!-- Navbar -->
<?php
include 'header1.php';
?>
  <!-- Main Content + Sidebar -->
  <div class="max-w-7xl mx-auto px-4 py-10 grid grid-cols-1 md:grid-cols-3 gap-8">

    <!-- Left Content -->
    <main class="md:col-span-2 space-y-6">
      <h1 class="text-3xl font-bold text-yellow-700 text-center">Stok Palace Heritage — Live the Legacy of Ladakh</h1>

      <p class="text-lg">
        Step into 200 years of regal heritage at Stok Palace, once the royal residence of the Namgyal dynasty and still home to scion Jigmed Namgyal. Set against the dramatic backdrop of the Ladakhi mountains, this restored palace invites you to experience Ladakh’s soul with a royal touch.
      </p>

      <p class="text-lg">
        Wander through elegant courtyards and stone passageways that lead to six thoughtfully restored suites — each echoing the charm of a bygone era. From the opulent Queen’s Chambers to intimate, cozy rooms with modern comforts like hot running water and backup power, every corner tells a story.
      </p>

      <p class="text-lg">
        Dine under the stars on the terrace overlooking the mountains or indoors in charming heritage dining halls. When the weather turns cool, visit the in-house royal museum or join the resident monk for spiritual prayers.
      </p>

      <p class="text-lg">
        Extend your stay at Chulli Bagh, a cluster of eco-friendly mud-and-wood cottages nestled among apricot, walnut, and willow trees near the palace. Open year-round, Chulli Bagh offers warm, rustic comfort — especially magical during Ladakh’s cherry blossom season in April.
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
          <img src="images/stok_place1.png" alt="Stok Palace 1" class="w-full h-full object-cover hidden">
          <img src="images/stok_place2.png" alt="Stok Palace 2" class="w-full h-full object-cover hidden">
          <img src="images/stok_place3.png" alt="Stok Palace 3" class="w-full h-full object-cover hidden">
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
      Stok Palace hotel in Ladakh (4)
    </p>

    <h2 class="text-3xl md:text-4xl font-bold text-yellow-700 mt-8">
      Why Stay at Stok Palace Heritage
    </h2>

    <section class="space-y-6 mt-8">
      <div>
        <h3 class="text-xl font-semibold text-gray-800">Stay in a 200-year-old royal palace</h3>
      </div>
      <div>
        <h3 class="text-xl font-semibold text-gray-800">Authentic Ladakhi heritage & decor</h3>
      </div>
      <div>
        <h3 class="text-xl font-semibold text-gray-800">Panoramic views of Indus Valley & Stok Kangri</h3>
      </div>
      <div>
        <h3 class="text-xl font-semibold text-gray-800">Intimate heritage suites with curated antiques</h3>
      </div>
      <div>
        <h3 class="text-xl font-semibold text-gray-800">Access to private monastery & museum</h3>
      </div>
      <div>
        <h3 class="text-xl font-semibold text-gray-800">Serene, offbeat cultural escape in Ladakh</h3>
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
