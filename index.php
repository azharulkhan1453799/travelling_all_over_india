
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <script defer src="app.js"></script>
  <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        gold: '#D4AF37',
                        navygold: '#B8860B',
                        royalblue: '#4169E1',
                        indigo: '#4B0082',
                        maroon: '#800000',
                    },
                    fontFamily: {
                        heading: ['Playfair Display', 'serif'],
                        body: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .bg-luxury-pattern {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect fill="%23D4AF37" opacity="0.2" x="0" y="0" width="100" height="100"/><path fill="%23D4AF37" opacity="0.2" d="M0 0L100 100M100 0L0 100" stroke="%23D4AF37" stroke-width="1"/></svg>');
            background-size: cover;
        }
    </style>
</head>
<body>

<?php
include 'header1.php';
?>

<?php
include 'paragraph.php';
?>


<section class="mb-16">
  <h2 class="font-heading text-4xl md:text-5xl font-extrabold text-center mb-12">
  <span class="bg-gradient-to-r from-yellow-400 via-orange-500 to-yellow-600 text-transparent bg-clip-text">
     Exclusive Packages 
  </span>
  <div class="mt-3 h-1 w-24 bg-yellow-500 mx-auto rounded-full"></div>
  <p class="text-gray-600 text-lg mt-2">Luxury trips curated just for you</p>
</h2>


 <!-- Packages Section -->
<section class="py-16 bg-gray-50">
  <div class="max-w-7xl mx-auto px-4">

    <!-- Top View All Button -->
    <div class="flex justify-end mb-8">
      <a href="packages.php" 
         class="bg-gray-900 text-white py-2 px-6 rounded-lg text-sm font-semibold hover:bg-yellow-500 transition duration-300 shadow-md">
        See All Packages
      </a>
    </div>

    <!-- Packages Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8"> 
      
      <!-- Package 1 -->
      <div class="relative rounded-xl shadow-md overflow-hidden border-t-4 border-yellow-500">
        <img src="images/royal-retreat.jpg" alt="Royal Retreat" class="w-full h-48 object-cover">
        <div class="absolute inset-0 bg-black/40"></div>
        <div class="absolute inset-0 flex flex-col justify-center items-center text-white p-6">
          <div class="mb-2 text-yellow-400 text-4xl">
            <i class="fas fa-crown"></i>
          </div>
          <h3 class="font-heading text-xl font-bold mb-1">Royal Retreat</h3>
          <p class="text-sm mb-3">7 Days / 6 Nights</p>
          <a href="royal-retreat.php"
             class="bg-gray-900 text-white py-2 px-4 rounded-lg text-sm hover:bg-yellow-500 transition duration-300">
            View Details
          </a>
        </div>
      </div>

      <!-- Package 2 -->
      <div class="relative rounded-xl shadow-md overflow-hidden border-t-4 border-yellow-500">
        <img src="images/coastal-bliss.jpg" alt="Coastal Bliss" class="w-full h-48 object-cover">
        <div class="absolute inset-0 bg-black/40"></div>
        <div class="absolute inset-0 flex flex-col justify-center items-center text-white p-6">
          <div class="mb-2 text-yellow-400 text-4xl">
            <i class="fas fa-umbrella-beach"></i>
          </div>
          <h3 class="font-heading text-xl font-bold mb-1">Coastal Bliss</h3>
          <p class="text-sm mb-3">5 Days / 4 Nights</p>
          <a href="coastal-bliss.php"
             class="bg-gray-900 text-white py-2 px-4 rounded-lg text-sm hover:bg-yellow-500 transition duration-300">
            View Details
          </a>
        </div>
      </div>

      <!-- Package 3 -->
      <div class="relative rounded-xl shadow-md overflow-hidden border-t-4 border-yellow-500">
        <img src="images/mountain-majesty.jpg" alt="Mountain Majesty" class="w-full h-48 object-cover">
        <div class="absolute inset-0 bg-black/40"></div>
        <div class="absolute inset-0 flex flex-col justify-center items-center text-white p-6">
          <div class="mb-2 text-yellow-400 text-4xl">
            <i class="fas fa-mountain"></i>
          </div>
          <h3 class="font-heading text-xl font-bold mb-1">Mountain Majesty</h3>
          <p class="text-sm mb-3">8 Days / 7 Nights</p>
          <a href="mountain-majesty.php"
             class="bg-gray-900 text-white py-2 px-4 rounded-lg text-sm hover:bg-yellow-500 transition duration-300">
            View Details
          </a>
        </div>
      </div>

      <!-- Package 4 -->
      <div class="relative rounded-xl shadow-md overflow-hidden border-t-4 border-yellow-500">
        <img src="images/romantic-escape.jpg" alt="Romantic Escape" class="w-full h-48 object-cover">
        <div class="absolute inset-0 bg-black/40"></div>
        <div class="absolute inset-0 flex flex-col justify-center items-center text-white p-6">
          <div class="mb-2 text-yellow-400 text-4xl">
            <i class="fas fa-heart"></i>
          </div>
          <h3 class="font-heading text-xl font-bold mb-1">Romantic Escape</h3>
          <p class="text-sm mb-3">6 Days / 5 Nights</p>
          <a href="romantic-escape.php"
             class="bg-gray-900 text-white py-2 px-4 rounded-lg text-sm hover:bg-yellow-500 transition duration-300">
            View Details
          </a>
        </div>
      </div>
    </div>
  </div>
</section>


    
<section class="py-16 bg-gray-50">  
  <div class="max-w-7xl mx-auto px-4">
   <div class="text-center mb-12 bg-white from-yellow-100 via-orange-100 to-yellow-50 p-10 rounded-2xl shadow-lg">
  <div class="text-center mb-12">
  <h2 class="text-4xl md:text-5xl font-extrabold tracking-wide">
    <span class="bg-gradient-to-r from-yellow-400 via-orange-500 to-yellow-600 text-transparent bg-clip-text drop-shadow-md">
       Popular Destinations
    </span>
  </h2>
  <div class="mt-3 h-1 w-24 bg-yellow-500 mx-auto rounded-full"></div>
  <p class="text-gray-700 mt-4 text-lg italic">
    Explore the most beautiful places in India
  </p>
</div>

 
</div>
  <div class="max-w-7xl mx-auto px-4">

    <!-- Heading + Button -->
    <div class="flex justify-between items-center mb-8">
      <h2 class="text-3xl font-bold text-gray-900"></h2>
      <a href="destination.php" 
     class="bg-gray-900 text-white py-2 px-6 rounded-lg text-sm font-semibold hover:bg-yellow-500 transition duration-300 shadow-md">
        See All Destinations
      </a>
    </div>

    <!-- Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8"> 
      <!-- Destination Card 1 -->
      <div class="bg-white rounded-xl overflow-hidden shadow-lg">
        <div class="relative h-60">
          <img src="images/agra.jpg" alt="Agra" class="w-full h-full object-cover">
        </div>
        <div class="p-5">
          <div class="flex justify-between items-center">
            <h3 class="text-xl font-bold text-gray-900">Agra, India</h3>
            <div class="flex items-center text-yellow-400">
              <i class="fas fa-star"></i>
              <span class="ml-1 text-gray-700">4.8</span>
            </div>
          </div>
          <p class="text-gray-600 mt-2">
            <i class="fas fa-map-marker-alt text-gray-600 mr-2"></i>12 Tours
          </p>
          <div class="mt-4 flex justify-between items-center">
            <span class="text-gray-600 font-bold">5 Days Trip</span>
            <a href="goldern_tour_india.php" class="text-white bg-gray-600 hover:bg-gray-700 px-4 py-2 rounded-lg transition">Details</a>
          </div>
        </div>
      </div>

      <!-- Destination Card 2 -->
      <div class="bg-white rounded-xl overflow-hidden shadow-lg">
        <div class="relative h-60">
          <img src="images/rajasthan.jpg" alt="Rajasthan" class="w-full h-full object-cover">
        </div>
        <div class="p-5">
          <div class="flex justify-between items-center">
            <h3 class="text-xl font-bold text-gray-900">Magical Rajasthan, India</h3>
            <div class="flex items-center text-yellow-400">
              <i class="fas fa-star"></i>
              <span class="ml-1 text-gray-700">4.9</span>
            </div>
          </div>
          <p class="text-gray-600 mt-2">
            <i class="fas fa-map-marker-alt text-gray-600 mr-2"></i>18 Tours
          </p>
          <div class="mt-4 flex justify-between items-center">
            <span class="text-black-600 font-bold">7 Days Trip</span>
            <a href="magical_rajasthan.php" class="text-white bg-gray-600 hover:bg-gray-700 px-4 py-2 rounded-lg transition">Details</a>
          </div>
        </div>
      </div>

      <!-- Destination Card 3 -->
      <div class="bg-white rounded-xl overflow-hidden shadow-lg">
        <div class="relative h-60">
          <img src="images/Delhi.png" alt="Delhi" class="w-full h-full object-cover">
        </div>
        <div class="p-5">
          <div class="flex justify-between items-center">
            <h3 class="text-xl font-bold text-gray-900">Delhi, India</h3>
            <div class="flex items-center text-yellow-400">
              <i class="fas fa-star"></i>
              <span class="ml-1 text-gray-700">4.7</span>
            </div>
          </div>
          <p class="text-gray-600 mt-2">
            <i class="fas fa-map-marker-alt text-gray-600 mr-2"></i>9 Tours
          </p>
          <div class="mt-4 flex justify-between items-center">
            <span class="text-gray-600 font-bold">6 Days Trip</span>
            <a href="delhi_tour.php" class="text-white bg-gray-600 hover:bg-gray-700 px-4 py-2 rounded-lg transition">Details</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Packages Section -->
        <!-- Luxury Trains Section -->
        <section class="mb-16">
            <h2 class="font-heading text-3xl md:text-4xl font-bold text-center mb-12 text-gray-800">Luxury <span class="text-gold">Trains</span></h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Train 1 -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg card-hover">
                    <div class="h-64 bg-cover bg-center" style="background-image: url('images/rajistan.jpg')"></div>
                    <div class="p-6">
                        <h3 class="font-heading text-2xl font-bold mb-2">Palace on Wheels</h3>
                        <p class="text-gray-600 mb-4">Experience royal luxury as you travel through Rajasthan's majestic cities.</p>
                        <div class="flex justify-between items-center"> 
  <a href="luxury_trains.php" 
     class="bg-gray-800 text-white py-2 px-4 rounded-lg text-sm hover:bg-yellow-500 transition duration-300">
    Explore Journey
  </a>
</div>

                    </div>
                </div>
                
                <!-- Train 2 -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg card-hover">
                    <div class="h-64 bg-cover bg-center" style="background-image: url('images/mg.jpg')"></div>
                    <div class="p-6">
                        <h3 class="font-heading text-2xl font-bold mb-2">Deccan Odyssey</h3>
                        <p class="text-gray-600 mb-4">A journey through the wonders of Maharashtra and Goa in ultimate comfort.</p>
                        <div class="flex justify-between items-center"> 
  <a href="luxury_trains.php" 
     class="bg-gray-800 text-white py-2 px-4 rounded-lg text-sm hover:bg-yellow-500 transition duration-300">
    Explore Journey
  </a>
</div>

                    </div>
                </div>
            </div>
        </section>

        <!-- Luxury Hotels Section -->
       <section class="mb-16"> 
  <h2 class="font-heading text-3xl md:text-4xl font-bold text-center mb-12 text-gray-800">
    Luxury <span class="text-gold">Hotels</span>
  </h2>

  <!-- Top View All Button -->
<div class="flex justify-end mb-6">
  <a href="luxury_hotels.php" 
     class="bg-gray-900 text-white py-2 px-6 rounded-lg text-sm font-semibold hover:bg-yellow-500 transition duration-300 shadow-md">
    See All Luxury Hotels
  </a>
</div>

<!-- Hotels Grid -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6"> 
    <!-- Hotel 1 -->
    <div class="relative rounded-2xl overflow-hidden shadow-lg card-hover">
      <div class="h-80 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1170&q=80')"></div>
      <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-6 text-white">
        <h3 class="font-heading text-2xl font-bold">Taj Lake Palace, Udaipur</h3>
        <div class="flex items-center mt-2">
          <i class="fas fa-map-marker-alt mr-2"></i>
          <p>Udaipur, Rajasthan</p>
        </div>
      </div>
      <div class="absolute top-4 right-4 bg-gold text-black font-bold py-1 px-3 rounded-lg">5★</div>
    </div>

    <!-- Hotel 2 -->
    <div class="relative rounded-2xl overflow-hidden shadow-lg card-hover">
      <div class="h-80 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1170&q=80')"></div>
      <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-6 text-white">
        <h3 class="font-heading text-2xl font-bold">Oberoi Amarvilas, Agra</h3>
        <div class="flex items-center mt-2">
          <i class="fas fa-map-marker-alt mr-2"></i>
          <p>Agra, Uttar Pradesh</p>
        </div>
      </div>
      <div class="absolute top-4 right-4 bg-gold text-black font-bold py-1 px-3 rounded-lg">5★</div>
    </div>

    <!-- Hotel 3 -->
    <div class="relative rounded-2xl overflow-hidden shadow-lg card-hover">
      <div class="h-80 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=1170&q=80')"></div>
      <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-6 text-white">
        <h3 class="font-heading text-2xl font-bold">Taj Mahal Palace, Mumbai</h3>
        <div class="flex items-center mt-2">
          <i class="fas fa-map-marker-alt mr-2"></i>
          <p>Mumbai, Maharashtra</p>
        </div>
      </div>
      <div class="absolute top-4 right-4 bg-gold text-black font-bold py-1 px-3 rounded-lg">5★</div>
    </div>
</div>

</section>


        <!-- Blogs Section -->
        <section class="mb-16">
            <h2 class="font-heading text-3xl md:text-4xl font-bold text-center mb-12 text-gray-800">Travel <span class="text-gold">Blogs</span></h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Blog 1 -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg card-hover">
                    <div class="h-56 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80')"></div>
                    <div class="p-6">
                        <span class="text-gold font-semibold">June 15, 2023</span>
                        <h3 class="font-heading text-xl font-bold my-2">Hidden Gems of Himachal Pradesh</h3>
                        <p class="text-gray-600 mb-4">Discover the less explored but breathtaking destinations in the Himalayas.</p>
                        <a href="blogs.php" class="text-gold font-semibold flex items-center">
                            Read More
                            <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Blog 2 -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg card-hover">
                    <div class="h-56 bg-cover bg-center" style="background-image: url('images/indianfood.jpg')"></div>
                    <div class="p-6">
                        <span class="text-gold font-semibold">May 28, 2023</span>
                        <h3 class="font-heading text-xl font-bold my-2">Culinary Journey Through India</h3>
                        <p class="text-gray-600 mb-4">A food lover's guide to the diverse and rich culinary traditions of India.</p>
                        <a href="blogs.php" class="text-gold font-semibold flex items-center">
                            Read More
                            <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Blog 3 -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg card-hover">
                    <div class="h-56 bg-cover bg-center" style="background-image: url('images/wilds.jpg')"></div>
                    <div class="p-6">
                        <span class="text-gold font-semibold">April 12, 2023</span>
                        <h3 class="font-heading text-xl font-bold my-2">Luxury Wildlife Safaris in India</h3>
                        <p class="text-gray-600 mb-4">Experience India's incredible wildlife in style and comfort.</p>
                        <a href="blogs.php" class="text-gold font-semibold flex items-center">
                            Read More
                            <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Festival Tours Section -->
        <section class="mb-16">
            <h2 class="font-heading text-3xl md:text-4xl font-bold text-center mb-12 text-gray-800">Festival <span class="text-gold">Tours</span></h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Festival 1 -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg card-hover flex">
                    <div class="w-1/3 bg-cover bg-center" style="background-image: url('images/diwali.jpg')"></div>
                    <div class="w-2/3 p-6">
                        <h3 class="font-heading text-xl font-bold mb-2">Diwali Celebration in Varanasi</h3>
                        <p class="text-gray-600 mb-4">Experience the festival of lights in India's spiritual capital.</p>
                        <div class="flex justify-between items-center">
                            <span class="text-gold font-semibold">Oct 28 - Nov 3, 2023</span>
<a href="festival.php">
  <button class="bg-gray-800 text-white py-2 px-4 rounded-lg text-sm hover:bg-gold transition duration-300">
    View Tour
  </button>
</a>                        </div>
                    </div>
                </div>
                
                <!-- Festival 2 -->
               <div class="bg-white rounded-2xl overflow-hidden shadow-lg card-hover flex">
    <!-- Image Section -->
    <div class="w-1/3 bg-cover bg-center" style="background-image: url('images/eid2.png')"></div>
    
    <!-- Content Section -->
    <div class="w-2/3 p-6">
        <h3 class="font-heading text-xl font-bold mb-2">Eid-ul-Fitr Celebration</h3>
        <p class="text-gray-600 mb-4">Join the joyous festival of breaking the fast with family, feasts, and traditions.</p>
        <div class="flex justify-between items-center">
            <span class="text-eidGold font-semibold">Apr 10 - Apr 12, 2024</span>
            <a href="festival.php">
                <button class="bg-gray-800 text-white py-2 px-4 rounded-lg text-sm hover:bg-eidGold transition duration-300">
                    View Tour
                </button>
            </a>
        </div>
    </div>
</div>

            </div>
        </section>
    </main>

<section class="max-w-6xl mx-auto px-6 py-12">
  <div class="text-center mb-6">
  <h2 class="text-4xl font-extrabold bg-gradient-to-r from-yellow-500 via-orange-500 to-pink-500 bg-clip-text text-transparent">
    What Travelers Say
  </h2>
  <p class="mt-2 text-gray-500 italic tracking-wide">
    Real reviews from guests who loved their trip
  </p>
  <div class="mt-3 w-24 h-1 mx-auto bg-gradient-to-r from-yellow-400 to-pink-500 rounded-full"></div>
</div>


    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
      <!-- Card 1 -->
      <article class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-lg transition">
        <div class="flex items-start gap-4">
          <img class="w-14 h-14 rounded-full object-cover ring-2 ring-yellow-300" src="https://i.pravatar.cc/100?img=12" alt="avatar">
          <div class="flex-1">
            <div class="flex items-center justify-between">
              <div>
                <h3 class="text-lg font-semibold text-black">Mina R.</h3>
                <p class="text-sm text-black">Singapure.</p>

              </div>
              <div class="flex items-center space-x-1">
                <!-- simple star rating -->
                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.96a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.37 2.45a1 1 0 00-.364 1.118l1.286 3.96c.3.92-.755 1.688-1.54 1.118L10 13.347l-3.999 2.706c-.784.57-1.84-.197-1.54-1.118l1.286-3.96a1 1 0 00-.364-1.118L2.01 9.387c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.96z"/></svg>
                <span class="text-sm font-medium">4.9</span>
              </div>
            </div>

            <blockquote class="mt-4 text-gray-700 leading-relaxed">
            "Unforgettable! The small-group tour felt personal and we discovered hidden gems off the beaten path."

            </blockquote>
          </div>
        </div>
      </article>

      <!-- Card 2 -->
      <article class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-lg transition">
        <div class="flex items-start gap-4">
          <img class="w-14 h-14 rounded-full object-cover ring-2 ring-yellow-300" src="https://i.pravatar.cc/100?img=24" alt="avatar">
          <div class="flex-1">
            <div class="flex items-center justify-between">
              <div>
                <h3 class="text-lg font-semibold text-black">Aisha K.</h3>
                <p class="text-sm text-black">Dubai, UAE.</p>
              </div>
              <div class="flex items-center space-x-1">
                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.96a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.37 2.45a1 1 0 00-.364 1.118l1.286 3.96c.3.92-.755 1.688-1.54 1.118L10 13.347l-3.999 2.706c-.784.57-1.84-.197-1.54-1.118l1.286-3.96a1 1 0 00-.364-1.118L2.01 9.387c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.96z"/></svg>
                <span class="text-sm font-medium">4.8</span>
              </div>
            </div>

            <blockquote class="mt-4 text-gray-700 leading-relaxed">
              "Great value and smooth booking. Hotels were top notch and the local tips were super helpful."
            </blockquote>
          </div>
        </div>
      </article>

      <!-- Card 3 -->
      <article class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-lg transition">
        <div class="flex items-start gap-4">
          <img class="w-14 h-14 rounded-full object-cover ring-2 ring-yellow-300" src="https://i.pravatar.cc/100?img=33" alt="avatar">
          <div class="flex-1">
            <div class="flex items-center justify-between">
              <div>
                <h3 class="text-lg font-semibold text-black">Rohit L.</h3>
                <p class="text-sm text-sm text-black">Varanasi, India</p>
              </div>
              <div class="flex items-center space-x-1">
                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.96a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.37 2.45a1 1 0 00-.364 1.118l1.286 3.96c.3.92-.755 1.688-1.54 1.118L10 13.347l-3.999 2.706c-.784.57-1.84-.197-1.54-1.118l1.286-3.96a1 1 0 00-.364-1.118L2.01 9.387c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.96z"/></svg>
                <span class="text-sm font-medium">5.0</span>
              </div>
            </div>
            <blockquote class="mt-4 text-gray-700 leading-relaxed">
              "Amazing experience — the guide was friendly and the itinerary was perfect. Would book again!"
            </blockquote>
          </div>
        </div>
      </article>
    </div>
  </section>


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

