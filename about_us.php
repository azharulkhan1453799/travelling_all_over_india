<?php
// about.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <script defer src="app.js"></script>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }


      .logo {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 700;
            color: #d4af37;
            text-decoration: none;
        }

        .logo span {
            color: #fff;
        }
  </style>
</head>

<body class="bg-gray-100">


<nav class="absolute top-0 left-0 w-full z-30 ">
  <div class="max-w-7xl mx-auto px-8 py-4 flex justify-between items-center">

    <!-- Logo -->
        <a href="index.php" class="logo">Luxury<span>Escapes</span></a>


    <!-- Desktop Menu -->
    <ul class="hidden md:flex space-x-8 text-white font-medium">
      <li>
        <a href="index.php" class="relative hover:text-yellow-400 transition">
          Home
          <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-yellow-400 transition-all group-hover:w-full"></span>
        </a>
      </li>
      <li>
        <a href="destinations.php" class="hover:text-yellow-400 transition">Destinations</a>
      </li>
       <li>
        <a href="packages.php" class="hover:text-yellow-400 transition">Packages</a>
      </li>
       <li>
        <a href="festival.php" class="hover:text-yellow-400 transition">Festival Tours</a>
      </li>
       <li>
        <a href="about_us.php" class="hover:text-yellow-400 transition">About</a>
      </li>
      <li>
        <a href="contact_us.php" class="hover:text-yellow-400 transition">Contact</a>
      </li>
      <li>
        <a href="#" class="px-4 py-1 rounded-full border border-yellow-400 hover:bg-yellow-400 hover:text-black transition">Login</a>
      </li>
      <li>
        <a href="#" class="px-4 py-1 rounded-full bg-yellow-400 text-black hover:bg-yellow-300 transition">Sign Up</a>
      </li>
    </ul>

    <!-- Mobile Menu Button -->
    <button id="menu-btn" class="md:hidden text-white text-2xl focus:outline-none">
      ☰
    </button>
  </div>

  <!-- Mobile Menu -->
  <div id="mobile-menu" class="hidden md:hidden bg-black/90 text-white px-8 py-4 space-y-4">
    <a href="index.php" class="block hover:text-yellow-400">Home</a>
    <a href="about_us.php" class="block hover:text-yellow-400">About</a>
    <a href="destinations.php" class="block hover:text-yellow-400">Destinations</a>
    <a href="contact_us.php" class="block hover:text-yellow-400">Contact</a>
    <a href="#" class="block hover:text-yellow-400">Login</a>
    <a href="#" class="block hover:text-yellow-400">Sign Up</a>
  </div>
</nav>

<script>
  // Mobile menu toggle
  const menuBtn = document.getElementById("menu-btn");
  const mobileMenu = document.getElementById("mobile-menu");

  menuBtn.addEventListener("click", () => {
    mobileMenu.classList.toggle("hidden");
  });
</script>


<!-- Hero Section -->
<section id="about" class="relative h-[85vh] flex items-center justify-center bg-cover bg-center transition-all duration-1000" 
  style="background-image: url('images/Taj-Mahal.webp');">

  <!-- Gradient + Dark Overlay -->
  <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/50 to-black/70"></div>

  <!-- Content -->
  <div class="relative text-center text-white px-6 max-w-3xl">
    <h1 class="text-5xl md:text-7xl font-extrabold mb-6 drop-shadow-lg">
      About Us
    </h1>
    <p class="text-lg md:text-2xl font-light mb-6">
     We believe every journey tells a story.  
      Our mission is to craft unforgettable travel experiences across India—blending culture, heritage, and adventure.
    </p>

    <!-- Call-to-Action -->
    <a href="index.php" 
       class="bg-yellow-500 hover:bg-yellow-600 text-black font-bold px-6 py-3 rounded-full shadow-lg transition duration-300">
       Learn More
    </a>
  </div>
</section>


<script>
  // Images array (apne hisaab se badal sakte ho)
  const images = [
    "images/Taj-Mahal.webp",
    "images/kerala-backwaters.jpg",
    "images/himalayas.jpg",
    "images/goa-beach.jpg"
  ];

  let currentIndex = 0;
  const heroSection = document.getElementById("hero");

  setInterval(() => {
    currentIndex = (currentIndex + 1) % images.length;
    heroSection.style.backgroundImage = `url('${images[currentIndex]}')`;
  }, 3000); // 3 sec change
</script>


  <!-- About Section -->
  <section class="container mx-auto px-6 py-20">
    <div class="text-center max-w-3xl mx-auto mb-16">
      <h2 class="text-4xl font-bold text-gray-800 mb-6">About Us</h2>
      <p class="text-gray-600 text-lg">
        At Incredible India Travels, we are passionate about creating unforgettable journeys across the diverse and vibrant landscapes of India. From the majestic Himalayas to the serene backwaters of Kerala, we connect travelers to authentic experiences, cultural insights, and hidden treasures that make every trip unique.
      </p>
    </div>

    <div class="grid md:grid-cols-2 gap-12 items-center">
      <img src="images/premium_photo-1663090859753-5526d0e6a080.avif" alt="Travel Team" class="rounded-xl shadow-lg w-full">
      <div>
        <h3 class="text-3xl font-semibold text-gray-800 mb-4">Our Mission</h3>
        <p class="text-gray-600 mb-6">
          Our mission is to make travel accessible, enjoyable, and immersive. We curate personalized itineraries, support local communities, and ensure sustainable tourism practices that preserve India’s beauty for generations to come.
        </p>
        <h3 class="text-3xl font-semibold text-gray-800 mb-4">Our Vision</h3>
        <p class="text-gray-600">
          We envision a world where every traveler experiences India beyond the postcards, diving into authentic stories, rich traditions, and unforgettable adventures.
        </p>
      </div>
    </div>
  </section>

  <!-- Team / Experience Section -->
  <section class="bg-white py-20">
    <div class="container mx-auto px-6">
      <div class="text-center mb-16">
        <h2 class="text-4xl font-bold text-gray-800">Meet Our Team</h2>
        <p class="text-gray-600 mt-4">A passionate group of travelers, guides, and explorers</p>
      </div>
      <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-8">
        <!-- Team Member -->
        <div class="text-center">
          <img src="images/download.jfif" alt="Team Member" class="rounded-full mx-auto mb-4 w-40 h-40 object-cover shadow-lg">
          <h4 class="text-xl font-semibold text-gray-800">Azhar Khan</h4>
          <p class="text-gray-500">Founder & Travel Expert</p>
        </div>
        <div class="text-center">
          <img src="images/download (1).jfif" alt="Team Member" class="rounded-full mx-auto mb-4 w-40 h-40 object-cover shadow-lg">
          <h4 class="text-xl font-semibold text-gray-800">Priya Singh</h4>
          <p class="text-gray-500">Tour Coordinator</p>
        </div>
        <div class="text-center">
          <img src="images/review2.jpg" alt="Team Member" class="rounded-full mx-auto mb-4 w-40 h-40 object-cover shadow-lg">
          <h4 class="text-xl font-semibold text-gray-800">Rohit Sharma</h4>
          <p class="text-gray-500">Adventure Guide</p>
        </div>
        <div class="text-center">
          <img src="images/review1.jpg" alt="Team Member" class="rounded-full mx-auto mb-4 w-40 h-40 object-cover shadow-lg">
          <h4 class="text-xl font-semibold text-gray-800">Sneha Gupta</h4>
          <p class="text-gray-500">Cultural Expert</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Call to Action -->
  <section class="relative bg-cover bg-center py-20" style="background-image: url('images/travel-cta.jpg');">
    <div class="absolute inset-0 bg-black bg-opacity-60"></div>
    <div class="relative text-center text-white px-6">
      <h2 class="text-4xl md:text-5xl font-bold mb-4">Ready for Your Next Adventure?</h2>
      <p class="text-lg md:text-2xl mb-6">Join us and explore the unexplored corners of India</p>
      <a href="contact_us.php" class="inline-block bg-yellow-500 hover:bg-yellow-600 text-black font-semibold px-8 py-3 rounded-full transition">Contact Us</a>
    </div>
  </section>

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
