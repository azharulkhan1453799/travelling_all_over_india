<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Umaid Bhawan Palace</title>

  <!-- ✅ Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white">

   <?php 
  include'header1.php';
  ?>
  <!-- Main Content -->
  <main class="max-w-4xl mx-auto px-4 py-10 space-y-6">

    <p class="text-lg">
      Built between 1928 and 1943, Umaid Bhawan Palace is a masterpiece of Art Deco architecture and one of the world’s largest private residences. Perched atop Chittar Hill, it offers breathtaking views of the Blue City, golden dunes, and the majestic Mehrangarh Fort.
    </p>

    <p class="text-lg">
      Once the royal home of Jodhpur’s Maharaja, the palace now welcomes guests as a luxurious Taj heritage hotel, featuring 70 opulent rooms and suites set amidst 26 acres of lush gardens with peacocks and the iconic Zodiac Pool. Crafted from the same palm court marble as the Taj Mahal, the interiors glow with gilded furnishings, murals by Polish artist Stefan Norblin, and timeless elegance.
    </p>

    <p class="text-lg">
      Walk through royal history, indulge in palace-style luxury, and create memories in a setting fit for kings, queens — and your own fairy tale moments.
    </p>

   <div class="text-center"> 
  <a href="book-now.html" 
     class="bg-yellow-600 hover:bg-yellow-700 text-white font-semibold px-6 py-3 rounded-lg shadow-md transition inline-block">
    Book Now
  </a>
</div>


    <p class="font-semibold text-center text-gray-700">
      Umaid Bhawan palace Hotel in Jodhpur Booking Rooms and Stay (3)
    </p>

    <h2 class="text-2xl font-bold text-yellow-700 mt-10">Why Stay at Umaid Bhawan Palace, Jodhpur</h2>

    <section class="space-y-6 mt-6">
      <div>
        <h3 class="text-xl font-semibold text-gray-800">Stay in a Working Royal Residence</h3>
        <p class="text-gray-700">
          One wing of the palace is still occupied by the royal family, while the rest welcomes guests into regal suites with antique furnishings and garden views.
        </p>
      </div>

      <div>
        <h3 class="text-xl font-semibold text-gray-800">Dine Like Royalty</h3>
        <p class="text-gray-700">
          Enjoy exquisite Rajasthani and global cuisine in grand halls and al fresco courtyards, with live folk music and palace-style hospitality.
        </p>
      </div>

      <div>
        <h3 class="text-xl font-semibold text-gray-800">Relax in Regal Style</h3>
        <p class="text-gray-700">
          Rejuvenate at the Jiva Grande Spa, stroll through lush gardens, or swim in the zodiac pool beneath marble domes.
        </p>
      </div>

      <div>
        <h3 class="text-xl font-semibold text-gray-800">Discover History</h3>
        <p class="text-gray-700">
          Visit the in-house museum showcasing royal artifacts, vintage cars, and rare photographs of princely India.
        </p>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <?php
  include 'footer.php';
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
