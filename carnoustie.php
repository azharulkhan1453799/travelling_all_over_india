<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white">
 <?php 
  include'header1.php';
  ?>
  <div class="max-w-7xl mx-auto p-6 grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Content Section -->
    <div class="lg:col-span-2 space-y-10">
      <section>
        <h1 class="text-4xl font-bold text-red-600 mb-4">Carnoustie Ayurveda & Wellness</h1>
        <p>
          A serene 5-star eco-luxury retreat set on the tranquil shores of Marari Beach, Carnoustie blends modern Balinese-inspired design with Kerala’s healing traditions.
          Stay in one of 40 sustainable villas or unique backwater suites, unwind at the award-winning Ayurveda spa, or enjoy a scenic sail on a private houseboat.
        </p>

        <p>
          Crafted using eco-friendly materials like bamboo, jute, and recycled wood, the resort is as kind to nature as it is indulgent.
          From yoga at sunrise to backwater cruises, cultural performances, cycling through villages, and Ayurvedic therapies—
          Carnoustie offers a soulful blend of wellness, luxury, and Kerala’s vibrant heritage.
        </p>

        <div class="text-center mt-6">
          <a href="book-now.html" class="inline-block bg-yellow-700  text-white px-6 py-3 rounded-md hover:bg-green-700 transition">Book Now</a>
        </div>
      </section>

      <hr class="border-gray-300" />

      <section>
        <h2 class="text-2xl font-bold text-red-600 mb-4">Why Stay at Carnoustie Ayurveda & Wellness Resort, Kerala</h2>
        <div class="space-y-6">

          <div>
            <h3 class="text-xl font-bold text-red-600">Authentic Ayurvedic Healing</h3>
            <p>Experience time-tested therapies guided by experienced Ayurvedic doctors for detox, rejuvenation, and overall wellness.</p>
          </div>

          <div>
            <h3 class="text-xl font-bold text-red-600">Eco-Luxury Villas</h3>
            <p>Stay in beautifully crafted villas that blend traditional Keralite design with modern elegance—some with private pools and garden views.</p>
          </div>

          <div>
            <h3 class="text-xl font-bold text-red-600">Personalized Wellness Programs</h3>
            <p>Tailored Ayurveda, yoga, and naturopathy plans based on your body type and health goals.</p>
          </div>

          <div>
            <h3 class="text-xl font-bold text-red-600">Beachfront Bliss</h3>
            <p>Just steps away from the Arabian Sea—enjoy peaceful walks, calming sea breezes, and golden sunsets.</p>
          </div>

          <div>
            <h3 class="text-xl font-bold text-red-600">Holistic Cuisine</h3>
            <p>Savor organic, plant-based meals crafted to balance your doshas and complement your wellness journey.</p>
          </div>

          <div>
            <h3 class="text-xl font-bold text-red-600">Serenity & Seclusion</h3>
            <p>Nestled in lush greenery, it’s an oasis of calm far from crowds—perfect for introspection and healing.</p>
          </div>

          <div>
            <h3 class="text-xl font-bold text-red-600">World-Class Spa</h3>
            <p>Rejuvenate at the award-winning Aryavaidyasala Spa with traditional Kerala massages, herbal treatments, and hydrotherapy.</p>
          </div>

          <div>
            <h3 class="text-xl font-bold text-red-600">Sustainable Living</h3>
            <p>From eco-friendly architecture to organic farming, the resort promotes mindful luxury and conscious travel.</p>
          </div>

        </div>
      </section>
    </div>

    <!-- Sidebar Image Slider -->
    <aside class="lg:col-span-1 h-full">
      <div class="space-y-4 overflow-y-auto h-[90vh] pr-2 custom-scrollbar">
        <img src="images/Carnoustie1.png" alt="Carnoustie View 1" class="rounded-lg shadow-md w-full">
        <img src="images/kerala12.png" alt="Carnoustie View 2" class="rounded-lg shadow-md w-full">
        <img src="images/kerala123.png" alt="Carnoustie View 3" class="rounded-lg shadow-md w-full">
      </div>
    </aside>

  </div>

  <style>
    /* Optional scrollbar styling */
    .custom-scrollbar::-webkit-scrollbar {
      width: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
      background-color: #c53030;
      border-radius: 6px;
    }
  </style>

  <?php
include'footer.php';
  ?>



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
