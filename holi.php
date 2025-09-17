<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Holi Festival - The Festival of Colors</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            scroll-behavior: smooth;
        }
        .hero-pattern {
            background: linear-gradient(rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.7)), 
                        url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><circle cx="50" cy="50" r="40" fill="%23f97316" opacity="0.2"/></svg>');
            background-size: 300px;
        }
        .color-animation {
            animation: colorChange 8s infinite alternate;
        }
        @keyframes colorChange {
            0% { background-color: #FF5722; }
            25% { background-color: #E91E63; }
            50% { background-color: #9C27B0; }
            75% { background-color: #3F51B5; }
            100% { background-color: #4CAF50; }
        }
        .festival-card {
            transition: all 0.3s ease;
            overflow: hidden;
        }
        .festival-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .gallery-image {
            transition: all 0.4s ease;
            cursor: pointer;
        }
        .gallery-image:hover {
            transform: scale(1.05);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <?php
include 'header1.php';
    ?>


    <!-- Hero Section -->
    <section class="hero-pattern py-16 md:py-24 px-4">
        <div class="container mx-auto text-center max-w-3xl">
            <h1 class="text-4xl md:text-6xl font-bold text-orange-600 mb-6">Experience Holi Festival</h1>
            <p class="text-xl md:text-2xl text-gray-700 mb-8">The Most Colorful Celebration on Earth</p>
            <div class="color-animation rounded-xl p-8 mb-10 text-white shadow-lg">
                <p class="text-2xl font-semibold">"Let's paint the world with colors of joy, happiness, and love."</p>
            </div>
            
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-16 bg-white px-4">
        <div class="container mx-auto max-w-6xl">
            <h2 class="text-3xl md:text-4xl font-bold text-center text-orange-600 mb-12">The Festival of Colors</h2>
            
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">What is Holi?</h3>
                    <p class="text-gray-700 mb-6 leading-relaxed">
                        Holi is an ancient Hindu festival that celebrates the arrival of spring, the end of winter, and the victory of good over evil. It's also a festive day to meet others, play and laugh, forget and forgive, and repair broken relationships.
                    </p>
                    <p class="text-gray-700 mb-6 leading-relaxed">
                        The festival is celebrated by throwing colored powder and colored water at each other. Bonfires are lit the day before, also known as Holika Dahan (burning of Holika) or Chhoti Holi (little Holi).
                    </p>
                    <div class="bg-yellow-50 p-6 rounded-lg border-l-4 border-yellow-500">
                        <p class="text-gray-700 italic">
                            "Holi is not just about colors; it's about celebrating the divine love of Radha and Krishna, and the victory of good over evil."
                        </p>
                    </div>
                </div>
                <div class="relative">
                    <div class="rounded-xl overflow-hidden shadow-xl">
                        <img src="images/holi.jpg" alt="Holi Celebration" class="w-full h-96 object-cover">
                    </div>
                    <div class="absolute -bottom-5 -left-5 bg-pink-500 text-white p-4 rounded-lg shadow-lg">
                        <p class="font-bold">March 25, 2024</p>
                        <p>Next Holi Celebration</p>
                    </div>
                </div>
            </div>

            <div class="mt-16 grid md:grid-cols-3 gap-8">
                <div class="festival-card bg-blue-50 p-6 rounded-lg text-center">
                    <div class="w-16 h-16 bg-blue-500 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-history text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Historical Significance</h3>
                    <p class="text-gray-700">Holi celebrates the victory of good over evil, commemorating the story of Prahlad and Holika from Hindu mythology.</p>
                </div>
                
                <div class="festival-card bg-green-50 p-6 rounded-lg text-center">
                    <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-utensils text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Traditional Foods</h3>
                    <p class="text-gray-700">Enjoy special Holi delicacies like gujiya, malpua, thandai, and other traditional sweets and snacks.</p>
                </div>
                
                <div class="festival-card bg-purple-50 p-6 rounded-lg text-center">
                    <div class="w-16 h-16 bg-purple-500 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-music text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Music & Dance</h3>
                    <p class="text-gray-700">Holi is celebrated with traditional folk songs, dances, and the energetic beats of dholak drums.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="gallery" class="py-16 bg-gray-100 px-4">
        <div class="container mx-auto max-w-6xl">
            <h2 class="text-3xl md:text-4xl font-bold text-center text-orange-600 mb-4">Holi Festival Gallery</h2>
            <p class="text-center text-gray-700 mb-12 max-w-2xl mx-auto">Experience the vibrant colors and joyful moments of Holi celebrations across India</p>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="gallery-image rounded-xl overflow-hidden">
                    <img src="images/holi5.jpg" alt="Holi Colors" class="w-full h-64 object-cover">
                </div>
                <div class="gallery-image rounded-xl overflow-hidden">
                    <img src="images/holi2.jpg" alt="Holi Celebration" class="w-full h-64 object-cover">
                </div>
                <div class="gallery-image rounded-xl overflow-hidden">
                    <img src="images/holi3.jpg" alt="Color Throwing" class="w-full h-64 object-cover">
                </div>
                <div class="gallery-image rounded-xl overflow-hidden">
                    <img src="images/holi4.jpg" alt="Holi Powder" class="w-full h-64 object-cover">
                </div>
                <div class="gallery-image rounded-xl overflow-hidden">
                    <img src="images/holi.jpg" alt="Holi Festival" class="w-full h-64 object-cover">
                </div>
                <div class="gallery-image rounded-xl overflow-hidden">
                    <img src="images/holi1.jpg" alt="Holi People" class="w-full h-64 object-cover">
                </div>
            </div>
        </div>
    </section>

    <!-- Tours Section -->
    <section id="tours" class="py-16 bg-white px-4">
        <div class="container mx-auto max-w-6xl">
            <h2 class="text-3xl md:text-4xl font-bold text-center text-orange-600 mb-4">Holi Festival Tours</h2>
            <p class="text-center text-gray-700 mb-12 max-w-2xl mx-auto">Join our specially curated Holi experiences across India</p>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="festival-card bg-white rounded-xl overflow-hidden shadow-lg border border-gray-100">
                    <div class="relative">
                        <img src="images/holi4.jpg" alt="Delhi Holi" class="w-full h-56 object-cover">
                        <div class="absolute top-4 left-4 bg-orange-500 text-white py-1 px-3 rounded-full text-sm font-semibold">
                            3 Days
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Delhi Holi Experience</h3>
                        <p class="text-gray-600 mb-4">Celebrate Holi in the capital city with traditional rituals and modern parties.</p>
                        <div class="flex justify-between items-center mb-4">
                            
                            <div class="flex text-yellow-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                        </div>
                        <a href="book-now.html" class="block w-full bg-orange-500 hover:bg-orange-600 text-white text-center font-semibold py-2 px-4 rounded-lg transition duration-300">
                            Book Now
                        </a>
                    </div>
                </div>
                
                <div class="festival-card bg-white rounded-xl overflow-hidden shadow-lg border border-gray-100">
                    <div class="relative">
                        <img src="images/holi1.jpg" alt="Vrindavan Holi" class="w-full h-56 object-cover">
                        <div class="absolute top-4 left-4 bg-orange-500 text-white py-1 px-3 rounded-full text-sm font-semibold">
                            4 Days
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Vrindavan Holi Special</h3>
                        <p class="text-gray-600 mb-4">Experience Holi in the land of Lord Krishna with traditional Banke Bihari Temple celebration.</p>
                        <div class="flex justify-between items-center mb-4">
                            
                            <div class="flex text-yellow-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        <a href="book-now.html" class="block w-full bg-orange-500 hover:bg-orange-600 text-white text-center font-semibold py-2 px-4 rounded-lg transition duration-300">
                            Book Now
                        </a>
                    </div>
                </div>
                
                <div class="festival-card bg-white rounded-xl overflow-hidden shadow-lg border border-gray-100">
                    <div class="relative">
                        <img src="images/holi3.jpg" alt="Goa Holi" class="w-full h-56 object-cover">
                        <div class="absolute top-4 left-4 bg-orange-500 text-white py-1 px-3 rounded-full text-sm font-semibold">
                            5 Days
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Goa Beach Holi Festival</h3>
                        <p class="text-gray-600 mb-4">A unique blend of traditional Holi celebrations with beach parties and electronic music.</p>
                        <div class="flex justify-between items-center mb-4">
                           
                            <div class="flex text-yellow-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                        </div>
                        <a href="book-now.html" class="block w-full bg-orange-500 hover:bg-orange-600 text-white text-center font-semibold py-2 px-4 rounded-lg transition duration-300">
                            Book Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
   

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12 px-4">
        <div class="container mx-auto max-w-6xl">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">Holi Festival</h3>
                    <p class="text-gray-400">Experience the most colorful festival on earth with our specially curated tours across India.</p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-orange-500 transition">Home</a></li>
                        <li><a href="#about" class="text-gray-400 hover:text-orange-500 transition">About Holi</a></li>
                        <li><a href="#gallery" class="text-gray-400 hover:text-orange-500 transition">Gallery</a></li>
                        <li><a href="#tours" class="text-gray-400 hover:text-orange-500 transition">Tours</a></li>
                        <li><a href="#contact" class="text-gray-400 hover:text-orange-500 transition">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Tours</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-orange-500 transition">Delhi Holi Experience</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-orange-500 transition">Vrindavan Holi Special</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-orange-500 transition">Goa Beach Holi</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-orange-500 transition">Rajasthan Holi Tour</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Contact Us</h3>
                    <ul class="space-y-2">
                        <li class="flex items-center">
                            <i class="fas fa-map-marker-alt mr-3 text-orange-500"></i>
                            <span class="text-gray-400">123 Color Street, Delhi, India</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone mr-3 text-orange-500"></i>
                            <span class="text-gray-400">+91 98765 43210</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-envelope mr-3 text-orange-500"></i>
                            <span class="text-gray-400">info@holifestivaltours.com</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2023 Holi Festival Tours. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button id="backToTop" class="fixed bottom-6 right-6 bg-orange-500 text-white p-3 rounded-full shadow-lg hidden">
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