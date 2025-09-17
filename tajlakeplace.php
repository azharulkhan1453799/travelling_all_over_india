<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="style.css">
  <script defer src="app.js"></script>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white">

  <!-- Navbar -->
  <?php
include 'header1.php';
  ?>

  <!-- Main Content + Sidebar -->
  <div class="max-w-7xl mx-auto px-4 py-10 grid grid-cols-1 md:grid-cols-3 gap-8">

    <!-- Left Content -->
    <main class="md:col-span-2 space-y-6">
      <h1 class="text-3xl font-bold text-yellow-700 text-center">Taj Lake Palace — A Floating Dream in White Marble</h1>

      <p class="text-lg">
        Set like a shimmering jewel in the heart of Lake Pichola, the Taj Lake Palace is one of India’s most iconic heritage hotels. Built in 1746 by Maharana Jagat Singh II as a summer palace, this 18th-century marble marvel now welcomes guests into a world of regal elegance, romance, and serene luxury.
      </p>

      <p class="text-lg">
        Floating gracefully against the backdrop of Udaipur’s hills and palaces, the hotel features 66 opulent rooms and suites adorned with traditional Rajasthani décor and modern comforts. Every room offers panoramic views of the lake or the city’s architectural wonders.
      </p>

      <p class="text-lg">
        From fine dining at Neel Kamal to evening cocktails at the Amrit Sagar Bar, every culinary experience is a celebration. Unwind at the tranquil Jiva Spa, explore the Blue City’s vibrant heritage, or enjoy cultural performances under the stars.
      </p>

      <p class="text-lg">
        Ideal for royal weddings, romantic getaways, or cultural escapes, the Taj Lake Palace promises timeless luxury, impeccable service, and memories that linger.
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
      <img src="images/taj_lake1.png" alt="Taj Lake Palace 1" class="w-full h-full object-cover hidden">
      <img src="images/taj_lake2.png" alt="Taj Lake Palace 2" class="w-full h-full object-cover hidden">
      <img src="images/taj_lake3.png" alt="Taj Lake Palace 3" class="w-full h-full object-cover hidden">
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

   <!-- ✅ Full Centered Booking Info Section (Grid ke bahar, full width me center) -->
  <div class="w-full flex justify-center mt-12 px-4 mb-12">
    <div class="max-w-3xl text-center">
      <p class="font-semibold text-gray-700 text-lg md:text-xl">
        Taj Lake Palace, Udaipur, Rajasthan Booking (1)
      </p>

      <h2 class="text-3xl md:text-4xl font-bold text-yellow-700 mt-8">
        Why Stay at Taj Lake Palace, Udaipur
      </h2>

      <section class="space-y-8 mt-8">
        <div>
          <h3 class="text-2xl font-semibold text-gray-800">Live Like a Maharaja</h3>
          <p class="text-lg text-gray-700">
            Stay in suites that blend authentic royal décor with modern comfort.
          </p>
        </div>

        <div>
          <h3 class="text-2xl font-semibold text-gray-800">Private Boat Rides</h3>
          <p class="text-lg text-gray-700">
            Arrive and depart in style with a ceremonial boat ride across the lake.
          </p>
        </div>

        <div>
          <h3 class="text-2xl font-semibold text-gray-800">Royal Dining</h3>
          <p class="text-lg text-gray-700">
            Savor Indian and international cuisine at romantic lake-facing restaurants.
          </p>
        </div>

        <div>
          <h3 class="text-2xl font-semibold text-gray-800">Jiva Spa on Water</h3>
          <p class="text-lg text-gray-700">
            Rejuvenate with signature treatments on a floating spa boat.
          </p>
        </div>

        <div>
          <h3 class="text-2xl font-semibold text-gray-800">Cultural Evenings</h3>
          <p class="text-lg text-gray-700">
            Enjoy folk performances, music, and storytelling under the stars.
          </p>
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
