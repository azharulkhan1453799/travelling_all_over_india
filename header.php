<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="style.css">

</head>
<body>
  <header class="site-header">
  <!-- Top Navigation -->
<nav class="absolute top-0 left-0 w-full z-30 bg-black/50 backdrop-blur-md">
  <div class="max-w-7xl mx-auto px-8 py-4 flex justify-between items-center">

    <!-- Logo -->
    <a href="index.php" class="text-2xl font-bold text-yellow-400 tracking-wide">
      ✈️ TravelX
    </a>

    <!-- Desktop Menu -->
    <ul class="hidden md:flex space-x-8 text-white font-medium">
      <li>
        <a href="index.php" class="relative hover:text-yellow-400 transition">
          Home
          <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-yellow-400 transition-all group-hover:w-full"></span>
        </a>
      </li>
      <li>
        <a href="packages.php" class="hover:text-yellow-400 transition">Packages</a>
      </li>
      <li>
        <a href="destination.php" class="hover:text-yellow-400 transition">Destinations</a>
      </li>
      <li>
        <a href="festival.php" class="hover:text-yellow-400 transition">Festival Tour</a>
      </li>
       <li>
        <a href="blogs.php" class="hover:text-yellow-400 transition">Blogs</a>
      </li>
      <li>
        <a href="luxury_hotels.php" class="px-4 py-1 rounded-full border border-yellow-400 hover:bg-yellow-400 hover:text-black transition">Lusury Hotels</a>
      </li>
      
      <li>
        <a href="luxury_trains.php" class="px-4 py-1 rounded-full bg-yellow-400 text-black hover:bg-yellow-300 transition">Luxury Trains</a>
      </li>
    </ul>

    <!-- Mobile Menu Button -->
    <button id="menu-btn" class="md:hidden text-white text-2xl focus:outline-none">
      ☰
    </button>
  </div>

  <!-- Mobile Menu -->
  <div id="mobile-menu" class="hidden md:hidden bg-black/90 text-white px-8 py-4 space-y-4">
    <a href="#" class="block hover:text-yellow-400">Home</a>
    <a href="#" class="block hover:text-yellow-400">Packages</a>
    <a href="#" class="block hover:text-yellow-400">Destinations</a>
    <a href="#" class="block hover:text-yellow-400">Festival Tour</a>
    <a href="#" class="block hover:text-yellow-400">Blog</a>
    <a href="#" class="block hover:text-yellow-400"> Luxury Trains</a>
    <a href="#" class="block hover:text-yellow-400"> Luxury Hotels</a>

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


  <!-- Banner / Slider -->
  <div class="banner-slider">

  <div class="slides fade">
      <img src="images/Taj-Mahal.webp" alt="Heritage">
      <div class="caption">Discover Culture & Heritage</div>
    </div>
    <div class="slides fade">
      <img src="images/Delhi_fort.jpg" alt="Incredible India">
      <div class="caption">Explore Incredible India</div>
    </div>

    <div class="slides fade">
      <img src="images/Camp-Aquaterra-Rishikesh-20.jpg" alt="Himalayas">
      <div class="caption">Adventure in the Himalayas</div>
    </div>
    
  </div>
</header>

</body>
</html>