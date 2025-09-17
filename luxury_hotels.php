<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<link rel="stylesheet" href="style.css">
  <script defer src="app.js"></script>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white">

  <!-- Header/Navbar -->
  <?php
include 'header1.php';
?>

  <!-- Main Content -->
  <section class="max-w-7xl mx-auto px-6 py-16 flex flex-col lg:flex-row items-start gap-10">
    
    <!-- Text Content -->
    <div class="lg:w-1/2">
  <h2 class="text-4xl font-extrabold text-rose-600 mb-2">Luxury & Heritage Hotels<br>in India</h2>
  <p class="italic font-semibold text-lg mb-6">— Where Comfort Meets Culture, and Every Stay is a Story</p>

  <p class="text-gray-700 text-base leading-relaxed mb-4">
    Step into a world where timeless heritage blends seamlessly with modern indulgence.
    Our handpicked collection of India’s finest luxury hotels invites you to experience the extraordinary —
    from royal palaces turned opulent retreats to eco-conscious wellness resorts and mountain sanctuaries.
  </p>
  <p class="text-gray-700 text-base leading-relaxed mb-6">
    Whether you seek the calming embrace of Kerala’s backwaters, the regal charm of Rajasthan’s forts,
    the serenity of the Himalayas, or the mystique of the Thar Desert, these destinations offer more than accommodation —
    they offer a journey. Each hotel is a living tapestry of tradition, design, and warmth, curated for travelers who
    value elegance, authenticity, and rich cultural experiences.
  </p>

  <!-- Book Now Button -->
  <a href="book-now.html" class="inline-block bg-rose-600 text-white font-semibold px-6 py-3 rounded-lg shadow hover:bg-rose-700 transition duration-300">
    Book Now
  </a>
</div>

    <!-- Image Cards -->
    <div class="lg:w-1/2 grid grid-cols-1 md:grid-cols-2 gap-6">
      
      <!-- Card 1 -->
      <a href="ubaidbhavan.php" class="block rounded-2xl overflow-hidden shadow-lg transition-transform transform hover:scale-105">
        <img src="images/umaid.png" alt="Umaid Bhawan Palace" class="w-full h-60 object-cover">
        <div class="bg-black bg-opacity-50 text-white text-center py-3 text-lg font-semibold -mt-12">
          Umaid Bhawan Palace
        </div>
      </a>

      <!-- Card 2 -->
      <a href="tajlakeplace.php" class="block rounded-2xl overflow-hidden shadow-lg transition-transform transform hover:scale-105">
        <img src="images/taj_lake.png" alt="Taj Lake Palace" class="w-full h-60 object-cover">
        <div class="bg-black bg-opacity-50 text-white text-center py-3 text-lg font-semibold -mt-12">
          Taj Lake Palace
        </div>
      </a>

    </div>
  </section>


    <div class="max-w-7xl mx-auto px-4 py-12">
  <h2 class="text-3xl font-extrabold text-center mb-10 text-rose-600">More Luxury & Wellness Retreats</h2>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    
    <!-- Hotel 1 -->
    <a href="carnoustie.php" class="block rounded-2xl overflow-hidden shadow-lg transition-transform transform hover:scale-105">
      <div class="relative">
        <img src="images/Carnoustie Ayurveda & Wellness Resort.png" alt="Carnoustie Ayurveda & Wellness Resort" class="w-full h-72 object-cover">
        <div class="absolute bottom-0 left-0 w-full bg-black bg-opacity-60 text-white text-center py-3 text-lg font-semibold">
          Carnoustie Ayurveda & Wellness Resort
        </div>
      </div>
    </a>

    <!-- Hotel 2 -->
    <a href="stok_palace.php" class="block rounded-2xl overflow-hidden shadow-lg transition-transform transform hover:scale-105">
      <div class="relative">
        <img src="images/Stok Palace Heritage Hotel.png" alt="Stok Palace Heritage Hotel" class="w-full h-72 object-cover">
        <div class="absolute bottom-0 left-0 w-full bg-black bg-opacity-60 text-white text-center py-3 text-lg font-semibold">
          Stok Palace Heritage Hotel
        </div>
      </div>
    </a>

    <!-- Hotel 3 -->
   <a href="khyber.php" class="block rounded-2xl overflow-hidden shadow-lg transition-transform transform hover:scale-105">
      <div class="relative">
        <img src="images/The Khyber Himalayan Resort & Spa.png" alt="SUJÁN The Serai" class="w-full h-72 object-cover">
        <div class="absolute bottom-0 left-0 w-full bg-black bg-opacity-60 text-white text-center py-3 text-lg font-semibold">
       The Khyber Himalayan Resort & Spa
        </div>
      </div>
    </a>

    <!-- Hotel 4 -->
    <a href="sujan_serai.php" class="block rounded-2xl overflow-hidden shadow-lg transition-transform transform hover:scale-105">
      <div class="relative">
        <img src="images/SUJÁN The Serai1.png" alt="SUJÁN The Serai" class="w-full h-72 object-cover">
        <div class="absolute bottom-0 left-0 w-full bg-black bg-opacity-60 text-white text-center py-3 text-lg font-semibold">
          SUJÁN The Serai
        </div>
      </div>
    </a>

  </div>
</div>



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
