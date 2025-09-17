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
      Magical Rajasthan Tour Package
    </h1>

    <h2 class="text-2xl font-bold mt-6">Magical Rajasthan Tour Highlight</h2>

    <p class="text-gray-700">
      <span class="font-semibold">Destination:</span> Delhi – Nawalgarh – Bikaner – Jaisalmer – Jodhpur – Ranakpur – Udaipur – Pushkar – Jaipur – Karauli – Agra
    </p>
    <p class="text-gray-700">
      <span class="font-semibold">Duration:</span> 17 Days and 16 Nights
    </p>
    <p class="text-gray-700">
      <span class="font-semibold">Best Time to Visit Magical Rajasthan:</span> October – March
    </p>
<a href="inquiry.html" 
   class="bg-rose-600 text-white px-6 py-2 rounded-lg hover:bg-rose-700 transition inline-block">
  Enquiry Now
</a>

    <!-- Overview Section with Sidebar -->
<section class="max-w-5xl mx-auto px-4 py-8 grid grid-cols-1 md:grid-cols-3 gap-8">
  
  <!-- Overview Text (Left / Main) -->
  <div class="md:col-span-2 space-y-4">
    <h2 class="text-2xl font-bold text-rose-600">Magical Rajasthan Tour Overview</h2>
    <p class="text-gray-700 leading-relaxed">
      Rajasthan is one of the 26 states that, along with seven union territories, forms the republic of India. Located in the north-west, it shares its borders with Punjab, Haryana, Uttar Pradesh, Madhya Pradesh, and Gujarat, and an international border with Pakistan. The 3,42,274 sq km of its topography comprises 22 former princely states that merged at the time of Indian independence. Temperatures here can be sub-zero in the winters, though at 12°C as average, and with days filled with sunshine, this is the best time for visitors to travel within the state. Summers are hot and dry, though luh winds have now decreased due to large-scale plantation.
    </p>

    <h2 class="text-xl font-bold text-rose-600 mt-4">Key Destinations & Highlights</h2>
    <ul class="list-disc list-inside text-gray-700 space-y-1">
      <li><strong>Delhi:</strong> Old City Chandni Chowk, Jama Masjid, President House, Qutab Minar, Humanyun’s Tomb</li>
      <li><strong>Nawalgarh:</strong> Old Havelis, Shikhawati Region</li>
      <li><strong>Bikaner:</strong> Junagarh Fort, Bhandasar Jain Temple</li>
      <li><strong>Jaisalmer:</strong> Jaisalmer Fort, Patwaon ki Haveli</li>
      <li><strong>Jodhpur:</strong> Mehrangarh Fort, Jaswant Thade</li>
      <li><strong>Ranakpur:</strong> Chaumuk Temple</li>
      <li><strong>Udaipur:</strong> Eklingji Temple, Jagdish Temple, Pichola Lake, Saheliyon Ki Bari</li>
      <li><strong>Pushkar:</strong> Brahma Temple, Pushkar Lake</li>
      <li><strong>Jaipur:</strong> Amber Fort, City Palace, Hawa Mahal, Jantar Mantar</li>
      <li><strong>Karauli:</strong> Krishna Temple, Aarti Ceremony</li>
      <li><strong>Agra:</strong> Taj Mahal, Agra Fort, Fatehpur Sikri</li>
    </ul>
  </div>

  <!-- Sidebar Image Slider (Right) -->
  <aside class="md:col-span-1 flex flex-col items-center">
    <div class="relative w-full h-64 overflow-hidden rounded-lg shadow-lg">
      <!-- Slider Images -->
      <div id="overview-slider" class="w-full h-full">
        <img src="images/rajasthan1.png" alt="Golden Triangle 1" class="w-full h-full object-cover hidden">
        <img src="images/rajasthan2.png" alt="Golden Triangle 2" class="w-full h-full object-cover hidden">
        <img src="images/rajasthan3.png" alt="Golden Triangle 3" class="w-full h-full object-cover hidden">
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

<h2 class="text-2xl font-bold text-rose-600 mt-6">Magical Rajasthan Tour Itinerary</h2>

<div class="space-y-4 text-gray-700 leading-relaxed">
  <!-- Day 01 -->
  <div>
    <h3 class="font-semibold">Day 01 : Arrive Delhi</h3>
    <p>Our representative will receive you at the International airport and welcome you and escort you to your hotel. Overnight Hotel- Delhi. Meals: None</p>
  </div>

  <!-- Day 02 -->
  <div>
    <h3 class="font-semibold">Day 02 : Delhi</h3>
    <p>Post breakfast enjoy full day city tour of Old and New Delhi. Private guided tour of Chandni Chowk, Jama Masjid, Red Fort, Raj Ghat, President House, India Gate, Parliament Building, and Humayun Tomb. Evening at leisure. Overnight Hotel- Delhi. Meals: Breakfast</p>
  </div>

  <!-- Day 03 -->
  <div>
    <h3 class="font-semibold">Day 03 : Delhi – Nawalgarh</h3>
    <p>Drive to Nawalgarh in the desert fringe Shekhavati. Check in at the hotel. Afternoon tour in Nawalgarh. Evening free at leisure. Overnight stay at Nawalgarh. Meal: Breakfast</p>
  </div>

  <!-- Day 04 -->
  <div>
    <h3 class="font-semibold">Day 04 : Nawalgarh – Bikaner</h3>
    <p>Drive to Bikaner. Visit Karni Mata Temple (Rat Temple) en route. Check in at hotel and visit Junagarh Fort. Overnight stay at Bikaner. Meal: Breakfast</p>
  </div>

  <!-- Day 05 -->
  <div>
    <h3 class="font-semibold">Day 05 : Bikaner – Jaisalmer</h3>
    <p>Drive to Jaisalmer. Visit traditional villages of Rabari and Rewaris. Arrival at Jaisalmer, the “Golden City”. Overnight stay at Jaisalmer. Meal: Breakfast</p>
  </div>

  <!-- Day 06 -->
  <div>
    <h3 class="font-semibold">Day 06 : Jaisalmer</h3>
    <p>Visit Patwon ki Haveli. Afternoon desert camel ride and stay overnight at desert camp. Meal: Breakfast</p>
  </div>

  <!-- Day 07 -->
  <div>
    <h3 class="font-semibold">Day 07 : Jaisalmer – Jodhpur</h3>
    <p>Drive to Jodhpur. Visit Mehrangarh Fort, Jaswant Thada, and local bazaar. Overnight at Jodhpur. Meal: Breakfast</p>
  </div>

  <!-- Day 08 -->
  <div>
    <h3 class="font-semibold">Day 08 : Jodhpur – Ranakpur</h3>
    <p>Drive to Ranakpur. Visit Chaumuk Jain Temple. Overnight stay at Ranakpur. Meal: Breakfast</p>
  </div>

  <!-- Day 09 -->
  <div>
    <h3 class="font-semibold">Day 09 : Ranakpur – Kumbalgarh – Udaipur</h3>
    <p>En route visit Kumbalgarh Fort. Arrival in Udaipur, the “Venice of the East”. Overnight at Udaipur. Meal: Breakfast</p>
  </div>

  <!-- Day 10 -->
  <div>
    <h3 class="font-semibold">Day 10 : Udaipur</h3>
    <p>Sightseeing of City Palace, Saheliyon Ki Bari, Fateh Sagar Lake. Overnight stay at Udaipur. Meal: Breakfast</p>
  </div>

  <!-- Day 11 -->
  <div>
    <h3 class="font-semibold">Day 11 : Udaipur – Pushkar</h3>
    <p>Drive to Pushkar. City tour including Brahma Temple and Pushkar Lake. Overnight at Pushkar. Meal: Breakfast</p>
  </div>

  <!-- Day 12 -->
  <div>
    <h3 class="font-semibold">Day 12 : Pushkar – Jaipur</h3>
    <p>Drive to Jaipur. Afternoon optional rickshaw ride and local bazaar visit. Overnight at Jaipur. Meal: Breakfast</p>
  </div>

  <!-- Day 13 -->
  <div>
    <h3 class="font-semibold">Day 13 : Jaipur</h3>
    <p>Visit Amber Fort, City Palace, Jantar Mantar, and photo stop at Hawa Mahal. Overnight at Jaipur. Meal: Breakfast</p>
  </div>

  <!-- Day 14 -->
  <div>
    <h3 class="font-semibold">Day 14 : Jaipur – Karauli</h3>
    <p>Drive to Karauli. Visit Krishna Temple and attend Aarti Ceremony. Overnight at Karauli. Meal: Breakfast</p>
  </div>

  <!-- Day 15 -->
  <div>
    <h3 class="font-semibold">Day 15 : Karauli – Agra via Fatehpur Sikri</h3>
    <p>Drive to Agra with en route visit to Fatehpur Sikri. Visit Agra Fort. Overnight at Agra. Meal: Breakfast</p>
  </div>

  <!-- Day 16 -->
  <div>
    <h3 class="font-semibold">Day 16 : Agra – Delhi</h3>
    <p>Visit Taj Mahal and Red Fort. Drive back to Delhi. Overnight at Delhi. Meal: Breakfast</p>
  </div>

  <!-- Day 17 -->
  <div>
    <h3 class="font-semibold">Day 17 : Departure</h3>
    <p>Morning transfer to airport for onward flight. Meals: Breakfast</p>
  </div>
</div>

  </main>

  <!-- Footer -->
  <?php include 'footer.php'; ?>

  <!-- JavaScript for Overview Slider -->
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


