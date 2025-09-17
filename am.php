<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aoleang Monyu Festival</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        tribalRed: '#9D0B0B',
                        tribalYellow: '#E9B824',
                        tribalDark: '#1A120B',
                        tribalBrown: '#3C2A21',
                        tribalBeige: '#E5E5CB',
                    },
                    fontFamily: {
                        heading: ['Playfair Display', 'serif'],
                        body: ['Poppins', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <style>
        .hero-pattern {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect fill="%239D0B0B" width="100" height="100"/><path fill="%23E9B824" d="M0 0L100 100" stroke-width="0"/><path fill="%233C2A21" d="M100 0L0 100" stroke-width="0"/></svg>');
            background-size: cover;
        }
        
        .tribal-border {
            border-bottom: 8px solid;
            border-image: repeating-linear-gradient(45deg, #9D0B0B, #E9B824 10px, #3C2A21 10px, #1A120B 20px) 10;
        }
        
        .pattern-bg {
            background-color: #e5e5cb;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%239D0B0B' fill-opacity='0.09'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="bg-tribalBeige font-body text-tribalDark">
 <?php
include 'header1.php';
 ?>

    <!-- About Section -->
    <section id="about" class="py-16 pattern-bg">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold font-heading text-center mb-12 text-tribalRed">About the Festival</h2>
            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 mb-8 md:mb-0">
                    <div class="bg-white p-6 rounded-lg shadow-lg">
                        <p class="mb-4">Aoleang Monyu is celebrated in the first week of April by the Konyak tribe, one of the largest Naga tribes known for their rich cultural heritage and distinctive facial tattoos.</p>
                        <p class="mb-4">The festival marks the end of the old year and the beginning of the new year, coinciding with the start of the agricultural season. It is a time of feasting, dancing, and merriment.</p>
                        <p>The Konyak people, traditionally known as fierce headhunters, now celebrate this festival with traditional games, songs, and dances that reflect their vibrant culture and traditions.</p>
                    </div>
                </div>
                <div class="md:w-1/2 md:pl-12">
                    <div class="bg-tribalBrown text-white p-6 rounded-lg shadow-lg">
                        <h3 class="text-xl font-heading font-bold mb-4 text-tribalYellow">Festival Highlights</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li>Celebrated in the first week of April</li>
                            <li>Lasts for 7 days with each day having specific rituals</li>
                            <li>Traditional Konyak dances and songs</li>
                            <li>Feasting with traditional cuisine and rice beer</li>
                            <li>Display of traditional attire and ornaments</li>
                            <li>Agricultural rites for a bountiful harvest</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Rituals Section -->
    <section id="rituals" class="py-16 bg-tribalBrown text-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold font-heading text-center mb-12 text-tribalYellow">Rituals & Celebrations</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-tribalDark p-6 rounded-lg shadow-lg">
                    <div class="text-center text-4xl mb-4 text-tribalYellow">
                        <i class="fas fa-drum"></i>
                    </div>
                    <h3 class="text-xl font-heading font-bold mb-3 text-center">Traditional Dances</h3>
                    <p>The Konyak warriors perform traditional dances wearing colorful ceremonial attire, headgears adorned with hornbill feathers, and traditional jewelry.</p>
                </div>
                <div class="bg-tribalDark p-6 rounded-lg shadow-lg">
                    <div class="text-center text-4xl mb-4 text-tribalYellow">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h3 class="text-xl font-heading font-bold mb-3 text-center">Feasting</h3>
                    <p>Communal feasts are organized where traditional delicacies are served along with rice beer. Animals are sacrificed as offerings to the divine for prosperity.</p>
                </div>
                <div class="bg-tribalDark p-6 rounded-lg shadow-lg">
                    <div class="text-center text-4xl mb-4 text-tribalYellow">
                        <i class="fas fa-praying-hands"></i>
                    </div>
                    <h3 class="text-xl font-heading font-bold mb-3 text-center">Agricultural Rites</h3>
                    <p>Rituals are performed to seek blessings for a good harvest. Seeds are sown ceremonially, marking the beginning of the agricultural cycle.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="gallery" class="py-16 pattern-bg">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold font-heading text-center mb-12 text-tribalRed">Cultural Gallery</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="overflow-hidden rounded-lg shadow-lg">
                    <div class="bg-tribalYellow h-60 flex items-center justify-center">
                        <i class="fas fa-mask text-6xl text-tribalBrown"></i>
                        <p class="sr-only">Konyak Traditional Mask</p>
                    </div>
                    <div class="p-4 bg-white">
                        <p class="font-bold">Traditional Attire</p>
                    </div>
                </div>
                <div class="overflow-hidden rounded-lg shadow-lg">
                    <div class="bg-tribalRed h-60 flex items-center justify-center">
                        <i class="fas fa-music text-6xl text-tribalYellow"></i>
                        <p class="sr-only">Traditional Music Performance</p>
                    </div>
                    <div class="p-4 bg-white">
                        <p class="font-bold">Music & Dance</p>
                    </div>
                </div>
                <div class="overflow-hidden rounded-lg shadow-lg">
                    <div class="bg-tribalBrown h-60 flex items-center justify-center">
                        <i class="fas fa-rings text-6xl text-tribalYellow"></i>
                        <p class="sr-only">Traditional Jewelry</p>
                    </div>
                    <div class="p-4 bg-white">
                        <p class="font-bold">Traditional Jewelry</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Significance Section -->
    <section id="significance" class="py-16 bg-tribalDark text-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold font-heading text-center mb-12 text-tribalYellow">Cultural Significance</h2>
            <div class="max-w-3xl mx-auto">
                <div class="mb-8">
                    <h3 class="text-xl font-heading font-bold mb-3 text-tribalYellow">Preservation of Tradition</h3>
                    <p>Aoleang Monyu plays a crucial role in preserving the unique cultural identity of the Konyak tribe. It passes down traditions, rituals, and folk tales to younger generations.</p>
                </div>
                <div class="mb-8">
                    <h3 class="text-xl font-heading font-bold mb-3 text-tribalYellow">Social Cohesion</h3>
                    <p>The festival strengthens community bonds as people come together to celebrate, forgetting all past differences. It promotes unity and mutual cooperation among community members.</p>
                </div>
                <div>
                    <h3 class="text-xl font-heading font-bold mb-3 text-tribalYellow">Agricultural Significance</h3>
                    <p>As an agricultural community, the festival marks the beginning of the sowing season. Rituals are performed to seek blessings for a bountiful harvest and protection from natural calamities.</p>
                </div>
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
            navLinks.classList.toggle('bg-tribalDark');
            navLinks.classList.toggle('p-4');
            navLinks.classList.toggle('space-y-4');
            navLinks.classList.toggle('space-x-0');
        });
    </script>
</body>
</html>