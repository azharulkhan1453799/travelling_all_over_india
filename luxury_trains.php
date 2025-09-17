<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Luxury & Heritage Hotels</title>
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
  <h2 class="text-4xl font-extrabold text-rose-600 mb-2">Experience India Like Royalty <br> in India</h2>
  <p class="italic font-semibold text-lg mb-6">— Aboard Its Most Iconic Luxury Trains</p>

  <p class="text-gray-700 text-base leading-relaxed mb-4">
   India’s luxury trains offer a once-in-a-lifetime journey through history, heritage, and royal hospitality. With a legacy dating back to 1982, when the iconic Palace on Wheels was first introduced, these trains now span the length and breadth of the country.
  </p>
  <p class="text-gray-700 text-base leading-relaxed mb-6">
  Step aboard for a world of elegant interiors, fine dining, top-notch security, and unmatched comfort — as you explore India’s most stunning destinations in true Maharaja style.
  </p>

  <!-- Book Now Button -->
  <a href="book-now.html" class="inline-block bg-rose-600 text-white font-semibold px-6 py-3 rounded-lg shadow hover:bg-rose-700 transition duration-300">
    Book Now
  </a>
</div>

    <!-- Image Cards -->
    <div class="lg:w-1/2 grid grid-cols-1 md:grid-cols-2 gap-6">
      
      <!-- Card 1 -->
      <a href="#" class="block rounded-2xl overflow-hidden shadow-lg transition-transform transform hover:scale-105">
        <img src="images/maharaja.jpg" alt="Umaid Bhawan Palace" class="w-full h-60 object-cover">
        <div class="bg-black bg-opacity-50 text-white text-center py-3 text-lg font-semibold -mt-12">
            Maharah's Express
        </div>
      </a>

      <!-- Card 2 -->
      <a href="taj-lake-palace.html" class="block rounded-2xl overflow-hidden shadow-lg transition-transform transform hover:scale-105">
        <img src="images/Decaan Odyssey.png" alt="Taj Lake Palace" class="w-full h-60 object-cover">
        <div class="bg-black bg-opacity-50 text-white text-center py-3 text-lg font-semibold -mt-12">
          Decaan Odyssey
        </div>
      </a>

    </div>
  </section>


    <div class="max-w-7xl mx-auto px-4 py-12">
  <h2 class="text-3xl font-extrabold text-center mb-10 text-rose-600">More Luxury & Wellness Retreats</h2>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    
    <!-- Hotel 1 -->
    <a href="" class="block rounded-2xl overflow-hidden shadow-lg transition-transform transform hover:scale-105">
      <div class="relative">
        <img src="images/palce.png" alt="Carnoustie Ayurveda & Wellness Resort" class="w-full h-72 object-cover">
        <div class="absolute bottom-0 left-0 w-full bg-black bg-opacity-60 text-white text-center py-3 text-lg font-semibold">
          Place On Wheels
        </div>
      </div>
    </a>

    <!-- Hotel 2 -->
    <a href="stok-palace.html" class="block rounded-2xl overflow-hidden shadow-lg transition-transform transform hover:scale-105">
      <div class="relative">
        <img src="images/golden-chariot.png" alt="Stok Palace Heritage Hotel" class="w-full h-72 object-cover">
        <div class="absolute bottom-0 left-0 w-full bg-black bg-opacity-60 text-white text-center py-3 text-lg font-semibold">
                The Golden Chariot
        </div>
      </div>
    </a>

    <!-- Hotel 3 -->
   <a href="sujan-serai.html" class="block rounded-2xl overflow-hidden shadow-lg transition-transform transform hover:scale-105">
      <div class="relative">
        <img src="images/budhist.png" alt="SUJÁN The Serai" class="w-full h-72 object-cover">
        <div class="absolute bottom-0 left-0 w-full bg-black bg-opacity-60 text-white text-center py-3 text-lg font-semibold">
       The Buddhist Circuit
        </div>
      </div>
    </a>

  

  </div>
  
</div>

<body class="bg-white flex items-center justify-center min-h-screen p-6">

  <div class="w-full overflow-x-auto">
    <table class="w-full border-collapse rounded-2xl overflow-hidden shadow-md">
      <!-- Header -->
      <thead>
        <tr class="bg-pink-600 text-yellow-400 text-left">
          <th class="p-4 text-white font-bold">Comparison</th>
          <th class="p-4 font-bold">Maharaja's Express</th>
          <th class="p-4 font-bold">Deccan Odyssey</th>
          <th class="p-4 font-bold">Palace on Wheels</th>
          <th class="p-4 font-bold">The Golden Chariot</th>
          <th class="p-4 font-bold">Buddhist Circuit</th>
        </tr>
      </thead>

      <!-- Body -->
      <tbody class="text-gray-800">
        <tr class="border">
          <td class="p-4 font-semibold">Experiences</td>
          <td class="p-4">Royal suites, gourmet dining, curated excursions</td>
          <td class="p-4">Elegant cabins, onboard spa, heritage & wine tours</td>
          <td class="p-4">Vintage décor, Rajasthani cuisine, palace & fort visits</td>
          <td class="p-4">South Indian décor, Ayurveda spa, UNESCO heritage tours</td>
          <td class="p-4">Sacred sites, spiritual journey, meditation & cultural insights</td>
        </tr>

        <tr class="border">
          <td class="p-4 font-semibold">Price</td>
          <td class="p-4">7k – 25k USD</td>
          <td class="p-4">8k – 20k USD</td>
          <td class="p-4">800 – 4k USD</td>
          <td class="p-4">2.5k – 5k USD</td>
          <td class="p-4">1400 – 1600 USD</td>
        </tr>

        <tr class="border">
          <td class="p-4 font-semibold">Route</td>
          <td class="p-4">Delhi – Agra – Ranthambore – Jaipur – Bikaner – Jodhpur – Udaipur – Mumbai</td>
          <td class="p-4">Delhi – Sawai Madhopur – Ranthambore National Park – Agra – Jaipur – Udaipur – Vadodara – Aurangabad – Ellora Caves – Mumbai</td>
          <td class="p-4">New Delhi – Jaipur – Sawai Madhopur – Chittorgarh – Udaipur – Jaisalmer – Jodhpur – Bharatpur – Agra – New Delhi</td>
          <td class="p-4">Bengaluru – Nanjangud – Mysore – Halebidu – Chikamagluru – Hospet – Goa – Bengaluru</td>
          <td class="p-4">Delhi – Bodh Gaya – Rajgir & Nalanda – Varanasi – Lumbini – Kushinagar – Sravasti – Agra</td>
        </tr>

        <tr class="border">
          <td class="p-4 font-semibold">Duration</td>
          <td class="p-4">7 Days & 6 Nights</td>
          <td class="p-4">8 Days & 7 Nights</td>
          <td class="p-4">8 Days & 7 Nights</td>
          <td class="p-4">6 Days & 5 Nights</td>
          <td class="p-4">8 Days & 7 Nights</td>
        </tr>
      </tbody>
    </table>

    <!-- Note -->
    <p class="text-sm text-gray-600 mt-3 italic">
      Note: Prices are subject to change. For detailed itineraries, current pricing, and booking assistance, please contact us via WhatsApp or email.
    </p>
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
