<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hemis Festival - Ladakh's Cultural Extravaganza</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            scroll-behavior: smooth;
        }
        .hero-pattern {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.7)), 
                        url('https://images.unsplash.com/photo-1580477667995-2b94f01c9516?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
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
        .mask-dance {
            background: linear-gradient(to right, #4A5568, #2D3748);
        }
        .cultural-bg {
            background: url('https://images.unsplash.com/photo-1548359798-8d13f08c08b5?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-attachment: fixed;
            background-position: center;
        }
        .countdown-box {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header -->
<?php
include 'header1.php';
?>

    <!-- About Section -->
    <section id="about" class="py-16 bg-white px-4">
        <div class="container mx-auto max-w-6xl">
            <h2 class="text-3xl md:text-4xl font-bold text-center text-blue-700 mb-12">The Sacred Hemis Festival</h2>
            
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">What is the Hemis Festival?</h3>
                    <p class="text-gray-700 mb-6 leading-relaxed">
                        The Hemis Festival is a vibrant religious celebration held at the Hemis Monastery in Ladakh, India. This two-day festival commemorates the birth anniversary of Guru Padmasambhava, the founder of Tibetan Buddhism.
                    </p>
                    <p class="text-gray-700 mb-6 leading-relaxed">
                        The festival is known for its spectacular masked dances (Cham dances) performed by the monks, depicting the victory of good over evil. These dances are accompanied by traditional music played with drums, cymbals, and long horns.
                    </p>
                    <div class="bg-blue-50 p-6 rounded-lg border-l-4 border-blue-600">
                        <p class="text-gray-700 italic">
                            "The Hemis Festival is not just a celebration; it's a spiritual journey that connects devotees with ancient Buddhist traditions and the rich cultural heritage of Ladakh."
                        </p>
                    </div>
                </div>
                <div class="relative">
                    <div class="rounded-xl overflow-hidden shadow-xl">
                        <img src="images/hemis.jpg" alt="Hemis Monastery" class="w-full h-96 object-cover">
                    </div>
                    <div class="absolute -bottom-5 -left-5 bg-amber-600 text-white p-4 rounded-lg shadow-lg">
                        <p class="font-bold">June 26-27, 2024</p>
                        <p>Next Hemis Festival Dates</p>
                    </div>
                </div>
            </div>

            <div class="mt-16 grid md:grid-cols-3 gap-8">
                <div class="festival-card bg-blue-50 p-6 rounded-lg text-center">
                    <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-history text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Historical Significance</h3>
                    <p class="text-gray-700">Celebrated since the 17th century, the festival honors Guru Padmasambhava who introduced Buddhism to Tibet.</p>
                </div>
                
                <div class="festival-card bg-amber-50 p-6 rounded-lg text-center">
                    <div class="w-16 h-16 bg-amber-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-mask text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Cham Dances</h3>
                    <p class="text-gray-700">Sacred masked dances performed by monks to depict various deities and demons from Buddhist mythology.</p>
                </div>
                
                <div class="festival-card bg-red-50 p-6 rounded-lg text-center">
                    <div class="w-16 h-16 bg-red-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-praying-hands text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Spiritual Importance</h3>
                    <p class="text-gray-700">Believed to bestow blessings upon attendees and ward off evil spirits through sacred rituals.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Events Section -->
    <section id="events" class="py-16 mask-dance text-white px-4">
        <div class="container mx-auto max-w-6xl">
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-4">Festival Events & Rituals</h2>
            <p class="text-center text-blue-100 mb-12 max-w-2xl mx-auto">Experience the sacred rituals and vibrant performances of the Hemis Festival</p>
            
            <div class="grid md:grid-cols-2 gap-8">
                <div class="bg-blue-800 bg-opacity-50 rounded-xl p-6">
                    <h3 class="text-2xl font-bold mb-4">Day 1: Opening Ceremonies</h3>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <div class="bg-amber-500 rounded-full p-1 mr-3 mt-1">
                                <i class="fas fa-circle text-xs"></i>
                            </div>
                            <span>Morning prayers and rituals led by the Rinpoche</span>
                        </li>
                        <li class="flex items-start">
                            <div class="bg-amber-500 rounded-full p-1 mr-3 mt-1">
                                <i class="fas fa-circle text-xs"></i>
                            </div>
                            <span>Unveiling of the sacred Thangka of Guru Padmasambhava</span>
                        </li>
                        <li class="flex items-start">
                            <div class="bg-amber-500 rounded-full p-1 mr-3 mt-1">
                                <i class="fas fa-circle text-xs"></i>
                            </div>
                            <span>Performance of the Black Hat Dance (Shanak)</span>
                        </li>
                        <li class="flex items-start">
                            <div class="bg-amber-500 rounded-full p-1 mr-3 mt-1">
                                <i class="fas fa-circle text-xs"></i>
                            </div>
                            <span>Dance of the Four Guardians of the Directions</span>
                        </li>
                    </ul>
                </div>
                
                <div class="bg-blue-800 bg-opacity-50 rounded-xl p-6">
                    <h3 class="text-2xl font-bold mb-4">Day 2: Main Celebrations</h3>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <div class="bg-amber-500 rounded-full p-1 mr-3 mt-1">
                                <i class="fas fa-circle text-xs"></i>
                            </div>
                            <span>Dance of the Eight Manifestations of Guru Padmasambhava</span>
                        </li>
                        <li class="flex items-start">
                            <div class="bg-amber-500 rounded-full p-1 mr-3 mt-1">
                                <i class="fas fa-circle text-xs"></i>
                            </div>
                            <span>Sacred drama depicting the victory of good over evil</span>
                        </li>
                        <li class="flex items-start">
                            <div class="bg-amber-500 rounded-full p-1 mr-3 mt-1">
                                <i class="fas fa-circle text-xs"></i>
                            </div>
                            <span>Blessing ceremony for attendees</span>
                        </li>
                        <li class="flex items-start">
                            <div class="bg-amber-500 rounded-full p-1 mr-3 mt-1">
                                <i class="fas fa-circle text-xs"></i>
                            </div>
                            <span>Final rituals and closing ceremonies</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            
        </div>
    </section>


    <!-- Tours Section -->
    <section id="tours" class="py-16 bg-white px-4">
        <div class="container mx-auto max-w-6xl">
            <h2 class="text-3xl md:text-4xl font-bold text-center text-blue-700 mb-4">Hemis Festival Tours</h2>
            <p class="text-center text-gray-700 mb-12 max-w-2xl mx-auto">Journey to the Himalayas for an unforgettable spiritual experience</p>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="festival-card bg-white rounded-xl overflow-hidden shadow-lg border border-gray-100">
                    <div class="relative">
                        <img src="images/hemis1.jpg" alt="Basic Tour" class="w-full h-56 object-cover">
                        <div class="absolute top-4 left-4 bg-blue-600 text-white py-1 px-3 rounded-full text-sm font-semibold">
                            4 Days
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Hemis Festival Experience</h3>
                        <p class="text-gray-600 mb-4">Witness the sacred rituals and masked dances at Hemis Monastery.</p>
                        <div class="flex justify-between items-center mb-4">
                           
                            <div class="flex text-yellow-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                        </div>
                        <a href="book-now.html" class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center font-semibold py-2 px-4 rounded-lg transition duration-300">
                            Book Now
                        </a>
                    </div>
                </div>
                
                <div class="festival-card bg-white rounded-xl overflow-hidden shadow-lg border border-gray-100">
                    <div class="relative">
                        <img src="images/hemis2.jpg" alt="Cultural Tour" class="w-full h-56 object-cover">
                        <div class="absolute top-4 left-4 bg-blue-600 text-white py-1 px-3 rounded-full text-sm font-semibold">
                            7 Days
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Ladakh Cultural Journey</h3>
                        <p class="text-gray-600 mb-4">Explore Hemis Festival along with other monasteries and cultural sites.</p>
                        <div class="flex justify-between items-center mb-4">
                            
                            <div class="flex text-yellow-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        <a href="book-now.html" class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center font-semibold py-2 px-4 rounded-lg transition duration-300">
                            Book Now
                        </a>
                    </div>
                </div>
                
                <div class="festival-card bg-white rounded-xl overflow-hidden shadow-lg border border-gray-100">
                    <div class="relative">
                        <img src="images/hemi3.jpg" alt="Premium Tour" class="w-full h-56 object-cover">
                        <div class="absolute top-4 left-4 bg-blue-600 text-white py-1 px-3 rounded-full text-sm font-semibold">
                            10 Days
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Himalayan Spiritual Retreat</h3>
                        <p class="text-gray-600 mb-4">A comprehensive spiritual journey including Hemis Festival and meditation retreats.</p>
                        <div class="flex justify-between items-center mb-4">
                           
                            <div class="flex text-yellow-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                        </div>
                        <a href="book-now.html" class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center font-semibold py-2 px-4 rounded-lg transition duration-300">
                            Book Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12 px-4">
        <div class="container mx-auto max-w-6xl">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">Hemis Festival</h3>
                    <p class="text-gray-400">Experience the sacred masked dances and spiritual rituals at one of Ladakh's most important Buddhist festivals.</p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-blue-400 transition">Home</a></li>
                        <li><a href="#about" class="text-gray-400 hover:text-blue-400 transition">About</a></li>
                        <li><a href="#events" class="text-gray-400 hover:text-blue-400 transition">Events</a></li>
                        <li><a href="#gallery" class="text-gray-400 hover:text-blue-400 transition">Gallery</a></li>
                        <li><a href="#tours" class="text-gray-400 hover:text-blue-400 transition">Tours</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Tours</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-blue-400 transition">Hemis Festival Experience</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-blue-400 transition">Ladakh Cultural Journey</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-blue-400 transition">Himalayan Spiritual Retreat</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-blue-400 transition">Monastery Tour</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Contact Us</h3>
                    <ul class="space-y-2">
                        <li class="flex items-center">
                            <i class="fas fa-map-marker-alt mr-3 text-blue-400"></i>
                            <span class="text-gray-400">Leh-Ladakh, Jammu & Kashmir, India</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone mr-3 text-blue-400"></i>
                            <span class="text-gray-400">+91 98765 43210</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-envelope mr-3 text-blue-400"></i>
                            <span class="text-gray-400">info@hemisfestival.com</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2023 Hemis Festival Tours. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button id="backToTop" class="fixed bottom-6 right-6 bg-blue-600 text-white p-3 rounded-full shadow-lg hidden">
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