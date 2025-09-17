<?php
// contact.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script defer src="app.js"></script>
  <link rel="stylesheet" href="style.css">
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


<!-- Contact Hero Section -->
<section id="hero" class="relative h-[85vh] flex items-center justify-center bg-cover bg-center transition-all duration-1000"
  style="background-image: url('images/Taj-Mahal.webp');">

  <!-- Gradient + Dark Overlay -->
  <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/50 to-black/70"></div>

  <!-- Content -->
  <div class="relative text-center text-white px-6 max-w-2xl">
    <h1 class="text-5xl md:text-7xl font-extrabold mb-6 drop-shadow-lg">
      Contact Us
    </h1>
    <p class="text-lg md:text-2xl font-light mb-6">
      We’re here to help you plan your perfect journey across India
    </p>

    <!-- Call-to-Action -->
    <a href="#contact-form" 
       class="bg-yellow-500 hover:bg-yellow-600 text-black font-bold px-6 py-3 rounded-full shadow-lg transition duration-300">
       Get In Touch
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


  <!-- Contact Section -->
  <section class="container mx-auto px-6 py-20 grid md:grid-cols-2 gap-12">
    
    <!-- Contact Form -->
    <div class="bg-white rounded-xl shadow-lg p-8">
      <h2 class="text-3xl font-bold mb-6 text-gray-800">Get in Touch</h2>
      <form action="contact-process.php" method="POST" class="space-y-4">
        <div>
          <label for="name" class="block text-gray-700 font-semibold mb-2">Name</label>
          <input type="text" name="name" id="name" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-400">
        </div>
        <div>
          <label for="email" class="block text-gray-700 font-semibold mb-2">Email</label>
          <input type="email" name="email" id="email" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-400">
        </div>
        <div>
          <label for="subject" class="block text-gray-700 font-semibold mb-2">Subject</label>
          <input type="text" name="subject" id="subject" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-400">
        </div>
        <div>
          <label for="message" class="block text-gray-700 font-semibold mb-2">Message</label>
          <textarea name="message" id="message" rows="5" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-400"></textarea>
        </div>
        <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-black font-semibold px-6 py-3 rounded-full transition">Send Message</button>
      </form>
    </div>

    <!-- Contact Info -->
    <div class="space-y-8">
      <div class="bg-gradient-to-br from-yellow-50 to-white shadow-xl rounded-2xl p-8 border border-gray-200">
  <h2 class="text-4xl font-extrabold mb-6 text-gray-900 text-center">Contact Information</h2>
  <p class="text-gray-600 mb-6 text-center text-lg">
    We’d love to hear from you! Reach out to us through any of the following ways:
  </p>
  
  <ul class="space-y-6">
    <li class="flex items-center bg-white rounded-xl shadow-sm p-4 hover:shadow-md transition duration-300">
      <svg class="w-8 h-8 text-yellow-500 mr-4" fill="none" stroke="currentColor" stroke-width="2" 
        viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" 
          d="M3 5h2l3.6 7.59a1 1 0 00.8.41H17a1 1 0 010 2H9a1 1 0 01-.8-.41L5 7H3"></path>
      </svg>
      <span class="text-gray-800 font-medium text-lg">Phone: <span class="font-semibold">+91 98765 43210</span></span>
    </li>

    <li class="flex items-center bg-white rounded-xl shadow-sm p-4 hover:shadow-md transition duration-300">
      <svg class="w-8 h-8 text-yellow-500 mr-4" fill="none" stroke="currentColor" stroke-width="2" 
        viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" 
          d="M16 12H8m0 0l4-4m-4 4l4 4m8-4a9 9 0 11-18 0 9 9 0 0118 0z"></path>
      </svg>
      <span class="text-gray-800 font-medium text-lg">Email: <span class="font-semibold">hello@incredibleindia.com</span></span>
    </li>

    <li class="flex items-center bg-white rounded-xl shadow-sm p-4 hover:shadow-md transition duration-300">
      <svg class="w-8 h-8 text-yellow-500 mr-4" fill="none" stroke="currentColor" stroke-width="2" 
        viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" 
          d="M17.657 16.657L13.414 12.414a4 4 0 10-5.657 5.657l4.243 4.243a8 8 0 1111.314-11.314l-4.243 4.243z"></path>
      </svg>
      <span class="text-gray-800 font-medium text-lg">Address: <span class="font-semibold">123 Travel Lane, New Delhi, India</span></span>
    </li>
  </ul>
</div>


      <div>
        <h2 class="text-3xl font-bold mb-4 text-gray-800">Follow Us</h2>
        <div class="flex space-x-4">
          <a href="#" class="bg-blue-600 hover:bg-blue-700 text-white p-3 rounded-full transition">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987H7.898v-2.891h2.54V9.797c0-2.507 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562v1.875h2.773l-.443 2.891h-2.33v6.987C18.343 21.128 22 16.991 22 12z"/></svg>
          </a>
          <a href="#" class="bg-pink-500 hover:bg-pink-600 text-white p-3 rounded-full transition">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 1.17.056 1.96.24 2.418.402a4.92 4.92 0 011.697 1.004 4.92 4.92 0 011.004 1.697c.162.458.346 1.248.402 2.418.058 1.266.07 1.646.07 4.85s-.012 3.584-.07 4.85c-.056 1.17-.24 1.96-.402 2.418a4.92 4.92 0 01-1.004 1.697 4.92 4.92 0 01-1.697 1.004c-.458.162-1.248.346-2.418.402-1.266.058-1.646.07-4.85.07s-3.584-.012-4.85-.07c-1.17-.056-1.96-.24-2.418-.402a4.92 4.92 0 01-1.697-1.004 4.92 4.92 0 01-1.004-1.697c-.162-.458-.346-1.248-.402-2.418C2.175 15.747 2.163 15.367 2.163 12s.012-3.584.07-4.85c.056-1.17.24-1.96.402-2.418a4.92 4.92 0 011.004-1.697 4.92 4.92 0 011.697-1.004c.458-.162 1.248-.346 2.418-.402C8.416 2.175 8.796 2.163 12 2.163zm0-2.163C8.736 0 8.332.012 7.052.07 5.775.127 4.843.308 4.043.618a7.072 7.072 0 00-2.55 1.636 7.072 7.072 0 00-1.636 2.55c-.31.8-.491 1.732-.548 3.01C-.012 8.332 0 8.736 0 12s-.012 3.668.07 4.948c.056 1.278.238 2.21.548 3.01a7.072 7.072 0 001.636 2.55 7.072 7.072 0 002.55 1.636c.8.31 1.732.491 3.01.548 1.28.058 1.684.07 4.948.07s3.668-.012 4.948-.07c1.278-.056 2.21-.238 3.01-.548a7.072 7.072 0 002.55-1.636 7.072 7.072 0 001.636-2.55c.31-.8.491-1.732.548-3.01.058-1.28.07-1.684.07-4.948s-.012-3.668-.07-4.948c-.056-1.278-.238-2.21-.548-3.01a7.072 7.072 0 00-1.636-2.55 7.072 7.072 0 00-2.55-1.636c-.8-.31-1.732-.491-3.01-.548C15.668.012 15.264 0 12 0z"/></svg>
          </a>

          <a href="#" class="bg-gray-900 hover:bg-black text-white p-3 rounded-full transition">
      <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
        <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24h-6.648l-5.206-6.798-5.963 6.798H2.002l7.73-8.798L1.5 2.25h6.78l4.713 6.233 5.251-6.233z"/>
      </svg>
    </a>

    <a href="#" class="bg-red-600 hover:bg-red-700 text-white p-3 rounded-full transition">
      <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
        <path d="M23.498 6.186a2.993 2.993 0 00-2.107-2.12C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.391.566a2.993 2.993 0 00-2.107 2.12A31.53 31.53 0 000 12a31.53 31.53 0 00.502 5.814 2.993 2.993 0 002.107 2.12C4.5 20.5 12 20.5 12 20.5s7.5 0 9.391-.566a2.993 2.993 0 002.107-2.12A31.53 31.53 0 0024 12a31.53 31.53 0 00-.502-5.814zM9.75 15.02v-6.04L15.5 12l-5.75 3.02z"/>
      </svg>
    </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Map Section -->
  <section class="container mx-auto px-6 mb-20">
    <h2 class="text-3xl font-bold mb-6 text-gray-800 text-center">Find Us Here</h2>
    <div class="w-full h-96 rounded-xl overflow-hidden shadow-lg">
      <iframe class="w-full h-full" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d224345.83965796188!2d77.06889909109116!3d28.5277355723137!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d01d9e7f12345%3A0xabcdef1234567890!2sNew%20Delhi%2C%20India!5e0!3m2!1sen!2sus!4v1693932158730!5m2!1sen!2sus" allowfullscreen="" loading="lazy"></iframe>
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
