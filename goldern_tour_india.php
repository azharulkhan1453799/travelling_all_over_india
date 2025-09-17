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
      Golden Triangle Tour Package
    </h1>

    <h2 class="text-2xl font-bold mt-6">Golden Triangle Tour in India Highlight</h2>

    <p class="text-gray-700">
      <span class="font-semibold">Destination:</span> Delhi – Jaipur – Agra
    </p>
    <p class="text-gray-700">
      <span class="font-semibold">Duration:</span> 06 Days and 05 Nights
    </p>
    <p class="text-gray-700">
      <span class="font-semibold">Best Time to Visit:</span> September – April
    </p>

    <a href="inquiry.html" 
   class="bg-rose-600 text-white px-6 py-2 rounded-lg hover:bg-rose-700 transition inline-block">
  Enquiry Now
</a>

    <!-- Overview Section with Sidebar -->
<section class="max-w-5xl mx-auto px-4 py-8 grid grid-cols-1 md:grid-cols-3 gap-8">
  
  <!-- Overview Text (Left / Main) -->
  <div class="md:col-span-2 space-y-4">
    <h2 class="text-2xl font-bold text-rose-600">Overview</h2>
    <p class="text-gray-700 leading-relaxed">
      The purity, the shine, the glory and the royal power that has been long associated with gold reflects in the Golden Triangle tour of India. 
      The Golden Triangle tour is a potpourri of the three historic cities of India. The harmonious blend of the capital of the country with its historic splendor, 
      the soft romanticism that is seen at the amazing Taj Mahal in Agra and the fierce magnificence of the Rajasthan desert presents India at its enchanting best.
    </p>
  </div>

  <!-- Sidebar Image Slider (Right) -->
  <aside class="md:col-span-1 flex flex-col items-center">
    <div class="relative w-full h-64 overflow-hidden rounded-lg shadow-lg">
      <!-- Slider Images -->
      <div id="overview-slider" class="w-full h-full">
        <img src="images/Goldern Triangle Tour with Goa.png" alt="Golden Triangle 1" class="w-full h-full object-cover hidden">
        <img src="images/Goldern Triangle Tour with Amritsar.png" alt="Golden Triangle 2" class="w-full h-full object-cover hidden">
        <img src="images/Goldern Triangle Tour with Varanasi.png" alt="Golden Triangle 3" class="w-full h-full object-cover hidden">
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

    <!-- Dots Indicator -->
    <div class="flex space-x-2 mt-3" id="overview-dots"></div>
  </aside>
</section>

    <h2 class="text-2xl font-bold text-rose-600 mt-6">Itinerary</h2>

    <div class="space-y-4">

      <div>
        <h3 class="font-semibold">Day 01: Arrive Delhi</h3>
        <p class="text-gray-700 leading-relaxed">
          Our representative will receive you at the International airport and escort you to your hotel. Overnight in Delhi. Meals: None
        </p>
      </div>

      <div>
        <h3 class="font-semibold">Day 02: Delhi</h3>
        <p class="text-gray-700 leading-relaxed">
          Full-day city tour of Old and New Delhi. Rickshaw ride in Chandni Chowk, visit Red Fort, Raj Ghat, India Gate, President House, Parliament Building, and Humayun's Tomb. Evening at leisure. Meals: Breakfast
        </p>
      </div>

      <div>
        <h3 class="font-semibold">Day 03: Delhi – Jaipur</h3>
        <p class="text-gray-700 leading-relaxed">
          Drive to Jaipur, check-in at hotel, afternoon free at leisure. Meals: Breakfast
        </p>
      </div>

      <div>
        <h3 class="font-semibold">Day 04: Jaipur</h3>
        <p class="text-gray-700 leading-relaxed">
          Visit Amber Fort, City Palace, Jantar Mantar, Hawa Mahal. Evening at leisure. Meals: Breakfast
        </p>
      </div>

      <div>
        <h3 class="font-semibold">Day 05: Jaipur – Agra via Fatehpur Sikri</h3>
        <p class="text-gray-700 leading-relaxed">
          Visit Fatehpur Sikri en route, then continue to Agra. Check-in at hotel, evening at leisure. Meals: Breakfast
        </p>
      </div>

      <div>
        <h3 class="font-semibold">Day 06: Agra – Delhi Departure</h3>
        <p class="text-gray-700 leading-relaxed">
          Visit Taj Mahal and Agra Fort, then transfer to Delhi International Airport. Meals: Breakfast
        </p>
      </div>

    </div>

<!-- Grid of Packages -->

  </main>

  <!-- Footer -->
  <?php include 'footer.php'; ?>

  <!-- JavaScript for Overview Slider -->
<!-- JavaScript for Overview Slider -->
<!-- JavaScript for Overview Slider -->
<script>
  const overviewSlides = document.querySelectorAll("#overview-slider img");
  const overviewDotsContainer = document.getElementById("overview-dots");
  let overviewIndex = 0;

  // Create dots dynamically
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
    // Show/hide slides
    overviewSlides.forEach((slide, i) => {
      slide.classList.add("hidden");
      if (i === index) slide.classList.remove("hidden");
    });

    // Update dot colors
    overviewDots.forEach((dot, i) => {
      dot.style.backgroundColor = "#f43f5e"; // Default to heading color (text-rose-600)
      if (i !== index) dot.style.backgroundColor = "#9ca3af"; // gray-400 for inactive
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

  // Show first slide initially
  showOverviewSlide(overviewIndex);
</script>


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
