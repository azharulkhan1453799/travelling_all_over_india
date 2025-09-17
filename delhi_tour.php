<!DOCTYPE html> 
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <link rel="stylesheet" href="style.css">
  <script defer src="app.js"></script>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<?php include 'header1.php'; ?>
<body class="bg-white">

  <!-- Main Content -->
  <main class="max-w-5xl mx-auto px-4 py-12 space-y-6">

    <h1 class="text-4xl font-extrabold text-center text-rose-600">
      Delhi City Tour Package
    </h1>

    <h2 class="text-2xl font-bold mt-6">Delhi Tour Highlights</h2>

    <p class="text-gray-700">
      <span class="font-semibold">Destination:</span> Old Delhi – New Delhi – Cultural & Heritage Sites
    </p>
    <p class="text-gray-700">
      <span class="font-semibold">Duration:</span> 4 Days and 3 Nights
    </p>
    <p class="text-gray-700">
      <span class="font-semibold">Best Time to Visit Delhi:</span> October – March
    </p>

   <a href="inquiry.html" 
   class="bg-rose-600 text-white px-6 py-2 rounded-lg hover:bg-rose-700 transition inline-block">
  Enquiry Now
</a>

    <!-- Overview Section with Sidebar -->
<section class="max-w-5xl mx-auto px-4 py-8 grid grid-cols-1 md:grid-cols-3 gap-8">
  
  <!-- Overview Text -->
  <div class="md:col-span-2 space-y-4">
    <h2 class="text-2xl font-bold text-rose-600">Delhi Tour Overview</h2>
    <p class="text-gray-700 leading-relaxed">
      Delhi, the capital of India, is a perfect blend of history, culture, and modern lifestyle. 
      From Mughal-era monuments to bustling markets and modern architecture, Delhi offers 
      an unforgettable travel experience. This tour takes you across both Old and New Delhi, 
      exploring its heritage, spirituality, and culinary delights.
    </p>

    <h2 class="text-xl font-bold text-rose-600 mt-4">Key Destinations & Highlights</h2>
    <ul class="list-disc list-inside text-gray-700 space-y-1">
      <li><strong>Old Delhi:</strong> Jama Masjid, Chandni Chowk, Red Fort, Rickshaw Ride</li>
      <li><strong>New Delhi:</strong> India Gate, President House, Parliament, Rajpath</li>
      <li><strong>Heritage:</strong> Humayun’s Tomb, Qutub Minar</li>
      <li><strong>Spiritual:</strong> Lotus Temple, Akshardham Temple, Bangla Sahib Gurudwara</li>
      <li><strong>Shopping:</strong> Connaught Place, Dilli Haat</li>
    </ul>
  </div>

  <!-- Sidebar Image Slider -->
  <aside class="md:col-span-1 flex flex-col items-center">
    <div class="relative w-full h-64 overflow-hidden rounded-lg shadow-lg">
      <div id="overview-slider" class="w-full h-full">
        <img src="images/delhi1.jpg" alt="Delhi Tour 1" class="w-full h-full object-cover hidden">
        <img src="images/delhi2.jpg" alt="Delhi Tour 2" class="w-full h-full object-cover hidden">
        <img src="images/delhi3.jpg" alt="Delhi Tour 3" class="w-full h-full object-cover hidden">
      </div>

      <!-- Prev Button -->
      <button onclick="prevOverviewSlide()" 
        class="absolute top-1/2 left-2 -translate-y-1/2 bg-black/60 text-white px-3 py-2 rounded-full hover:bg-black transition">
        ‹
      </button>

      <!-- Next Button -->
      <button onclick="nextOverviewSlide()" 
        class="absolute top-1/2 right-2 -translate-y-1/2 bg-black/60 text-white px-3 py-2 rounded-full hover:bg-black transition">
        ›
      </button>
    </div>

    <div class="flex space-x-2 mt-3" id="overview-dots"></div>
  </aside>
</section>

<h2 class="text-2xl font-bold text-rose-600 mt-6">Delhi Tour Itinerary</h2>

<div class="space-y-4 text-gray-700 leading-relaxed">
  <div>
    <h3 class="font-semibold">Day 01 : Arrival at Delhi</h3>
    <p>Arrive at Delhi International Airport. Meet our representative and transfer to hotel. Evening free at leisure. Overnight stay in Delhi.</p>
  </div>

  <div>
    <h3 class="font-semibold">Day 02 : Old Delhi Sightseeing</h3>
    <p>Visit Jama Masjid, Red Fort, and Chandni Chowk with a rickshaw ride. Later explore Raj Ghat. Overnight stay in Delhi.</p>
  </div>

  <div>
    <h3 class="font-semibold">Day 03 : New Delhi Tour</h3>
    <p>Visit India Gate, Rashtrapati Bhavan, Parliament, Qutub Minar, Humayun’s Tomb, and Lotus Temple. Evening shopping at Connaught Place. Overnight stay in Delhi.</p>
  </div>

  <div>
    <h3 class="font-semibold">Day 04 : Departure</h3>
    <p>After breakfast, visit Akshardham Temple or Bangla Sahib Gurudwara. Later transfer to airport/railway station for onward journey.</p>
  </div>
</div>

  </main>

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

  <!-- JS for Slider -->
<script>
  const overviewSlides = document.querySelectorAll("#overview-slider img");
  const overviewDotsContainer = document.getElementById("overview-dots");
  let overviewIndex = 0;

  overviewSlides.forEach((_, i) => {
    const dot = document.createElement("button");
    dot.classList.add("w-3", "h-3", "rounded-full", "bg-gray-400", "focus:outline-none");
    dot.addEventListener("click", () => {
      overviewIndex = i;
      showOverviewSlide(overviewIndex);
    });
    overviewDotsContainer.appendChild(dot);
  });

  const overviewDots = overviewDotsContainer.querySelectorAll("button");

  function showOverviewSlide(index) {
    overviewSlides.forEach((slide, i) => {
      slide.classList.add("hidden");
      if (i === index) slide.classList.remove("hidden");
    });

    overviewDots.forEach((dot, i) => {
      dot.style.backgroundColor = (i === index) ? "#f43f5e" : "#9ca3af";
    });
  }

  function nextOverviewSlide() {
    overviewIndex = (overviewIndex + 1) % overviewSlides.length;
    showOverviewSlide(overviewIndex);
  }

  function prevOverviewSlide() {
    overviewIndex = (overviewIndex - 1 + overviewSlides.length) % overviewSlides.length;
    showOverviewSlide(overviewIndex);
  }

  showOverviewSlide(overviewIndex);
</script>

</body>
</html>
