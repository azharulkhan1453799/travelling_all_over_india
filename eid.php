<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eid-ul-Fitr - Festival of Breaking the Fast</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Open+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        eidGreen: '#0A5D36',
                        eidGold: '#D4AF37',
                        eidCream: '#F8F4E3',
                        eidNavy: '#1A3A5F',
                        eidLight: '#E8E5DA',
                    },
                    fontFamily: {
                        arabic: ['Amiri', 'serif'],
                        body: ['Open Sans', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <style>
        .hero-pattern {
            background: linear-gradient(rgba(10, 93, 54, 0.7), rgba(10, 93, 54, 0.7)), url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect fill="%230A5D36" width="100" height="100"/><path fill="%23D4AF37" d="M0 0L100 100" stroke-width="0"/><path fill="%231A3A5F" d="M100 0L0 100" stroke-width="0"/></svg>');
            background-size: cover;
        }
        
        .islamic-pattern {
            background-color: #f8f4e3;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%230A5D36' fill-opacity='0.1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        
        .moon-star {
            position: relative;
        }
        
        .moon-star::after {
            content: '';
            position: absolute;
            top: -10px;
            right: -15px;
            width: 30px;
            height: 30px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3E%3Cpath fill='%23D4AF37' d='M15 0l3.9 11.1 11.1 3.9-11.1 3.9L15 30l-3.9-11.1L0 15l11.1-3.9z'/%3E%3C/svg%3E");
            background-size: contain;
            background-repeat: no-repeat;
        }
        
        .arabic-text {
            font-size: 2rem;
            line-height: 1.5;
            text-align: right;
            direction: rtl;
            padding: 1rem;
        }
    </style>
</head>
<body class="bg-eidCream font-body text-gray-800">
    <!-- Header/Navigation -->
    <header class="sticky top-0 z-50 shadow-md">
        <nav class="bg-eidGreen text-white">
            <div class="container mx-auto px-4">
                <div class="flex justify-between items-center py-4">
                    <div class="flex items-center">
                        <span class="text-eidGold text-2xl font-bold arabic-text">عيد الفطر</span>
                        <span class="ml-2 text-eidLight">Eid-ul-Fitr</span>
                    </div>
                    <div class="hidden md:flex space-x-8">
                        <a href="#about" class="hover:text-eidGold transition duration-300">About</a>
                        <a href="#traditions" class="hover:text-eidGold transition duration-300">Traditions</a>
                        <a href="#greetings" class="hover:text-eidGold transition duration-300">Greetings</a>
                        <a href="#significance" class="hover:text-eidGold transition duration-300">Significance</a>
                    </div>
                    <div class="md:hidden">
                        <button class="mobile-menu-button">
                            <i class="fas fa-bars text-2xl"></i>
                        </button>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero-pattern text-white py-20">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-6 arabic-text">عيد الفطر المبارك</h1>
            <p class="text-xl md:text-2xl mb-8">Eid Mubarak - Blessed Celebration</p>
            <div class="w-24 h-1 bg-eidGold mx-auto mb-10"></div>
            <p class="text-lg max-w-2xl mx-auto">Eid-ul-Fitr marks the end of Ramadan, the Islamic holy month of fasting. It is a time of joy, gratitude, and celebration for Muslims worldwide.</p>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-16 islamic-pattern">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12 text-eidGreen">About Eid-ul-Fitr</h2>
            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 mb-8 md:mb-0">
                    <div class="bg-white p-6 rounded-lg shadow-lg">
                        <p class="mb-4">Eid-ul-Fitr, also called the "Festival of Breaking the Fast", is a religious holiday celebrated by Muslims worldwide that marks the end of the month-long dawn-to-sunset fasting of Ramadan.</p>
                        <p class="mb-4">This religious Eid is the only day in the month of Shawwal during which Muslims are not permitted to fast. The date for the start of any lunar Hijri month varies based on when the new moon is sighted by local religious authorities.</p>
                        <p>The holiday is celebrated during the first three days of Shawwal, the 10th month of the Islamic calendar. It is a time of official receptions and private visits, when friends greet one another, presents are given, new clothes are worn, and the graves of relatives are visited.</p>
                    </div>
                </div>
                <div class="md:w-1/2 md:pl-12">
                    <div class="bg-eidNavy text-white p-6 rounded-lg shadow-lg">
                        <h3 class="text-xl font-bold mb-4 text-eidGold">Eid-ul-Fitr Facts</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li>Celebrated at the end of Ramadan</li>
                            <li>Involves special prayers in congregation</li>
                            <li>Zakat al-Fitr charity is given before prayers</li>
                            <li>Traditional foods vary by region</li>
                            <li>New clothes are often worn</li>
                            <li>Gifts are exchanged, especially for children</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Traditions Section -->
    <section id="traditions" class="py-16 bg-eidNavy text-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12 text-eidGold">Eid Traditions</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-eidGreen p-6 rounded-lg shadow-lg">
                    <div class="text-center text-4xl mb-4 text-eidGold">
                        <i class="fas fa-pray"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-center">Eid Prayers</h3>
                    <p>The day begins with performing ghusl (ritual cleansing), wearing new clothes, and gathering for special congregational prayers held in mosques or open areas.</p>
                </div>
                <div class="bg-eidGreen p-6 rounded-lg shadow-lg">
                    <div class="text-center text-4xl mb-4 text-eidGold">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-center">Charity</h3>
                    <p>Before the Eid prayer, Muslims are obligated to distribute Zakat al-Fitr, a form of charity aimed at ensuring all can celebrate Eid with adequate food.</p>
                </div>
                <div class="bg-eidGreen p-6 rounded-lg shadow-lg">
                    <div class="text-center text-4xl mb-4 text-eidGold">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-center">Feasting</h3>
                    <p>After a month of fasting, families gather for festive meals featuring traditional dishes that vary by culture and region.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Greetings Section -->
    <section id="greetings" class="py-16 islamic-pattern">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12 text-eidGreen">Eid Greetings</h2>
            <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-lg p-8">
                <div class="text-center mb-8">
                    <p class="arabic-text text-eidNavy mb-4">تَقَبَّلَ اللَّهُ مِنَّا وَمِنْكُمْ</p>
                    <p class="text-xl text-eidGreen">"May Allah accept from us and from you"</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="border border-eidGold rounded-lg p-4">
                        <h3 class="font-bold text-eidNavy mb-2">Common Greetings:</h3>
                        <ul class="list-disc pl-5">
                            <li>Eid Mubarak (Blessed Eid)</li>
                            <li>Eid Saeed (Happy Eid)</li>
                            <li>Taqabbal Allahu minna wa minkum</li>
                        </ul>
                    </div>
                    <div class="border border-eidGold rounded-lg p-4">
                        <h3 class="font-bold text-eidNavy mb-2">Cultural Variations:</h3>
                        <ul class="list-disc pl-5">
                            <li>Selamat Hari Raya (Malaysia/Indonesia)</li>
                            <li>Ciid wanaagsan (Somalia)</li>
                            <li>Bajram Šerif mubarek olsun (Turkey)</li>
                        </ul>
                    </div>
                </div>
                
                <div class="mt-8 text-center">
                    <p class="text-eidGreen">Eid greetings vary by region and language but carry the same spirit of love, peace, and shared celebration.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Significance Section -->
    <section id="significance" class="py-16 bg-eidGreen text-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12 text-eidGold">Significance of Eid-ul-Fitr</h2>
            <div class="max-w-3xl mx-auto">
                <div class="mb-8">
                    <h3 class="text-xl font-bold mb-3 text-eidGold">Spiritual Significance</h3>
                    <p>Eid-ul-Fitr celebrates the achievement of enhanced spiritual devotion and self-discipline from the month of fasting. It is a day of thanksgiving to Allah for providing the strength to complete the spiritual journey of Ramadan.</p>
                </div>
                <div class="mb-8">
                    <h3 class="text-xl font-bold mb-3 text-eidGold">Social Significance</h3>
                    <p>Eid promotes community harmony and equality. The requirement of Zakat al-Fitr ensures that even the less fortunate can celebrate the day with dignity. It is a time for forgiveness, reconciliation, and strengthening family and community bonds.</p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-3 text-eidGold">Cultural Significance</h3>
                    <p>While the religious observances are universal, diverse cultures have developed their own Eid traditions, foods, and clothing, creating a rich tapestry of global Islamic culture united in common spiritual purpose.</p>
                </div>
            </div>
        </div>
    </section>


    <!-- Gallery Section -->
    <section id="gallery" class="py-16 islamic-pattern">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12 text-eidGreen">Eid Celebrations Gallery</h2>
            <p class="text-center max-w-2xl mx-auto mb-8">Explore the vibrant traditions and joyful moments of Eid-ul-Fitr celebrations around the world</p>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="overflow-hidden rounded-lg shadow-lg transition-transform duration-300 hover:scale-105">
                    <div class="bg-eidGold h-60 flex items-center justify-center">
                        <i class="fas fa-mosque text-6xl text-white"></i>
                    </div>
                    <div class="p-4 bg-white">
                        <p class="font-bold text-eidNavy">Eid Prayers</p>
                        <p class="text-sm text-gray-600">Special congregational prayers at mosques</p>
                    </div>
                </div>
                
                <div class="overflow-hidden rounded-lg shadow-lg transition-transform duration-300 hover:scale-105">
                    <div class="bg-eidGreen h-60 flex items-center justify-center">
                        <i class="fas fa-hands-helping text-6xl text-white"></i>
                    </div>
                    <div class="p-4 bg-white">
                        <p class="font-bold text-eidNavy">Charity</p>
                        <p class="text-sm text-gray-600">Giving Zakat al-Fitr to those in need</p>
                    </div>
                </div>
                
                <div class="overflow-hidden rounded-lg shadow-lg transition-transform duration-300 hover:scale-105">
                    <div class="bg-eidNavy h-60 flex items-center justify-center">
                        <i class="fas fa-utensils text-6xl text-eidGold"></i>
                    </div>
                    <div class="p-4 bg-white">
                        <p class="font-bold text-eidNavy">Festive Meals</p>
                        <p class="text-sm text-gray-600">Traditional foods and sweets</p>
                    </div>
                </div>
                
                <div class="overflow-hidden rounded-lg shadow-lg transition-transform duration-300 hover:scale-105">
                    <div class="bg-eidGold h-60 flex items-center justify-center">
                        <i class="fas fa-gift text-6xl text-white"></i>
                    </div>
                    <div class="p-4 bg-white">
                        <p class="font-bold text-eidNavy">Gift Giving</p>
                        <p class="text-sm text-gray-600">Exchanging presents, especially for children</p>
                    </div>
                </div>
                
                <div class="overflow-hidden rounded-lg shadow-lg transition-transform duration-300 hover:scale-105">
                    <div class="bg-eidGreen h-60 flex items-center justify-center">
                        <i class="fas fa-tshirt text-6xl text-white"></i>
                    </div>
                    <div class="p-4 bg-white">
                        <p class="font-bold text-eidNavy">New Clothes</p>
                        <p class="text-sm text-gray-600">Wearing traditional attire</p>
                    </div>
                </div>
                
                <div class="overflow-hidden rounded-lg shadow-lg transition-transform duration-300 hover:scale-105">
                    <div class="bg-eidNavy h-60 flex items-center justify-center">
                        <i class="fas fa-hands text-6xl text-eidGold"></i>
                    </div>
                    <div class="p-4 bg-white">
                        <p class="font-bold text-eidNavy">Family Gatherings</p>
                        <p class="text-sm text-gray-600">Reuniting with loved ones</p>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-8">
                <p class="text-eidGreen">Eid Mubarak! May your celebrations be filled with joy and blessings.</p>
            </div>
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
    </footer>

    <script>
        // Simple JavaScript for mobile menu toggle
        document.querySelector('.mobile-menu-button').addEventListener('click', function() {
            const navLinks = document.querySelector('.hidden.md\\:flex');
            navLinks.classList.toggle('hidden');
            navLinks.classList.toggle('flex');
            navLinks.classList.toggle('flex-col');
            navLinks.classList.toggle('absolute');
            navLinks.classList.toggle('top-16');
            navLinks.classList.toggle('left-0');
            navLinks.classList.toggle('w-full');
            navLinks.classList.toggle('bg-eidGreen');
            navLinks.classList.toggle('p-4');
            navLinks.classList.toggle('space-y-4');
            navLinks.classList.toggle('space-x-0');
        });
    </script>
</body>
</html>    