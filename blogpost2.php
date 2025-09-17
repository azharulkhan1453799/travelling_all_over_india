<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">

  <!-- Hero Section -->
 <?php 
  include'header1.php';
  ?>


  <main class="max-w-6xl mx-auto p-6 space-y-10">

    <!-- Introduction -->
    <section class="space-y-4">
      <p>If you are planning an unforgettable journey to India from Dubai, the Golden Triangle Tour is the perfect starting point. Known as the crown jewel of Indian tourism, the Golden Triangle covers Delhi, Agra, and Jaipur—three cities that showcase India’s culture, history, architecture, and royal heritage.</p>

      <p>With seamless flight connections, visa-on-arrival options for UAE residents, and curated itineraries, this tour is increasingly popular among Dubai-based families, honeymooners, solo explorers, and corporate travelers looking to explore India’s heritage in a short span of time.</p>
    </section>

    <!-- Why Choose Section -->
    <section class="space-y-4">
      <h2 class="text-2xl font-semibold border-l-4 border-yellow-500 pl-4">Why Choose Golden Triangle Tour Packages from Dubai?</h2>
      <ul class="list-disc list-inside space-y-1">
        <li>Proximity & Easy Flights: Direct flights from Dubai to Delhi or Jaipur make the journey smooth.</li>
        <li>Perfect for First-Time Visitors: Explore India’s forts, palaces, and world-famous monuments like the Taj Mahal.</li>
        <li>Short & Flexible Duration: Packages range from 4–7 days.</li>
        <li>Cultural & Culinary Experience: Enjoy Mughlai delicacies in Delhi and Rajasthani feasts in Jaipur.</li>
        <li>Affordable Luxury: World-class hotels, transport, and guides at a fraction of European/US costs.</li>
      </ul>
    </section>

    <!-- Popular Itineraries -->
    <section class="space-y-4">
      <h2 class="text-2xl font-semibold border-l-4 border-yellow-500 pl-4">Popular Itineraries</h2>
      <div class="bg-white shadow-md rounded-lg p-6 space-y-2">
        <h3 class="text-xl font-bold">Golden Triangle Tour Itinerary</h3>
        <ul class="list-disc list-inside space-y-1">
          <li>Day 1: Dubai → Delhi (arrival, sightseeing Red Fort, Qutub Minar, India Gate)</li>
          <li>Day 2: Delhi → Agra (Taj Mahal, Agra Fort, Mehtab Bagh)</li>
          <li>Day 3: Agra → Jaipur (enroute Fatehpur Sikri, later City Palace, Jantar Mantar)</li>
          <li>Day 4: Jaipur → Delhi → Dubai</li>
        </ul>
      </div>

      <div class="bg-white shadow-md rounded-lg p-6 space-y-2">
        <h3 class="text-xl font-bold">Add-On Tours</h3>
        <ul class="list-disc list-inside space-y-1">
          <li>Golden Triangle Tour with Kerala</li>
          <li>Golden Triangle Tour with Amritsar</li>
          <li>Golden Triangle Tour with Goa</li>
          <li>Golden Triangle Tour with Varanasi and many more</li>
        </ul>
      </div>
    </section>

    <!-- Best Time to Book -->
    <section class="space-y-4">
      <h2 class="text-2xl font-semibold border-l-4 border-yellow-500 pl-4">Best Time to Book</h2>
      <ul class="list-disc list-inside space-y-1">
        <li>October to March – Pleasant weather, ideal for sightseeing.</li>
        <li>April to June – Hot summers, packages are cheaper.</li>
        <li>July to September – Monsoon magic, lush greenery, fewer crowds.</li>
      </ul>
    </section>

    <!-- Cost & Inclusions -->
    <section class="space-y-4">
      <h2 class="text-2xl font-semibold border-l-4 border-yellow-500 pl-4">Cost & Inclusions</h2>
      <ul class="list-disc list-inside space-y-1">
        <li>Flights from Dubai to India</li>
        <li>Accommodation with breakfast</li>
        <li>AC private car transfers</li>
        <li>English-speaking guide</li>
        <li>Entry tickets to monuments</li>
      </ul>
    </section>

    <!-- Travel Tips -->
    <section class="space-y-4">
      <h2 class="text-2xl font-semibold border-l-4 border-yellow-500 pl-4">Tips for Dubai Travelers</h2>
      <ul class="list-disc list-inside space-y-1">
        <li>Visa: Indian e-Visa available for UAE residents.</li>
        <li>Currency: Exchange AED to INR at Dubai or Delhi airport.</li>
        <li>Language: English widely spoken; guides included in packages.</li>
        <li>Food: Request mild spice levels if not used to Indian curries.</li>
        <li>Shopping: Jaipur for jewelry & handicrafts, Delhi for street markets.</li>
      </ul>
    </section>

    <!-- FAQ Section -->
    <section class="space-y-4">
      <h2 class="text-2xl font-semibold border-l-4 border-yellow-500 pl-4">Frequently Asked Questions</h2>
      <div class="space-y-2">
        <p><strong>Q1:</strong> How many days are enough for Golden Triangle Tour from Dubai?<br> A minimum of 4 days, 6–7 days for relaxed trip.</p>
        <p><strong>Q2:</strong> Best time to travel?<br> October to March.</p>
        <p><strong>Q3:</strong> Do packages include flights?<br> Most include round-trip flights, land-only options also available.</p>
        <p><strong>Q4:</strong> Is it safe for UAE travelers?<br> Yes, follow guided tours and licensed operators.</p>
        <p><strong>Q5:</strong> Can the tour be customized?<br> Yes, add Ranthambore, Udaipur, Varanasi, Rajasthan desert experiences.</p>
        <p><strong>Q6:</strong> Luxury tour cost?<br> AED 3,500 – AED 6,000 per person for 6–7 days with 5-star stays.</p>
      </div>
    </section>

    <!-- Conclusion -->
    <section class="space-y-4">
      <h2 class="text-2xl font-semibold border-l-4 border-yellow-500 pl-4">Conclusion</h2>
      <p>The Golden Triangle Tour Packages from Dubai offer the perfect gateway into India’s history, architecture, and vibrant culture. Whether for family holidays, romantic honeymoons, or cultural getaways, these packages deliver unforgettable experiences with easy flights, customized itineraries, and affordable luxury.</p>
    </section>

  </main>

  <!-- Footer -->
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
