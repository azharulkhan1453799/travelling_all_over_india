<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coastal Bliss | Luxury 5-Day Getaway</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Montserrat', sans-serif;
            color: #333;
            background: #f8f9fa;
            line-height: 1.6;
            overflow-x: hidden;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        /* Header Styles */
        header {
            background: linear-gradient(rgba(0, 46, 91, 0.7), rgba(0, 46, 91, 0.7)), url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80');
            background-size: cover;
            background-position: center;
            color: #fff;
            padding: 60px 20px;
            text-align: center;
            position: relative;
            border-bottom: 8px solid #c9ab67;
        }
        
        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            letter-spacing: 3px;
            margin-bottom: 15px;
            color: #fff;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.3);
        }
        
        .subtitle {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 500;
            margin-bottom: 30px;
            letter-spacing: 2px;
            color: #c9ab67;
        }
        
        .header-content {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .header-tagline {
            font-size: 1.2rem;
            margin-top: 20px;
            font-style: italic;
        }
        
        /* Navigation */
        nav {
            background: #002e5b;
            padding: 18px 0;
            text-align: center;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        nav a {
            color: #fff;
            text-decoration: none;
            margin: 0 25px;
            font-family: 'Montserrat', sans-serif;
            font-size: 1.1rem;
            font-weight: 500;
            letter-spacing: 1px;
            transition: color 0.3s;
            text-transform: uppercase;
        }
        
        nav a:hover {
            color: #c9ab67;
        }
        
        /* Section Styles */
        section {
            padding: 70px 20px;
            margin: 40px 0;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.05);
        }
        
        h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: #002e5b;
            margin-bottom: 40px;
            text-align: center;
            position: relative;
            padding-bottom: 20px;
        }
        
        h2:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 120px;
            height: 3px;
            background: #c9ab67;
        }
        
        h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: #002e5b;
            margin: 25px 0 15px;
        }
        
        /* Overview Section */
        .overview {
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
            align-items: center;
        }
        
        .overview-text {
            flex: 1;
            min-width: 300px;
        }
        
        .overview-image {
            flex: 1;
            min-width: 300px;
            height: 450px;
            background: url('https://images.unsplash.com/photo-1551524164-87c5d2923b99?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            border-radius: 10px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }
        
        /* Itinerary */
        .itinerary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 35px;
            margin-top: 50px;
        }
        
        .day-card {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 10px;
            border-top: 5px solid #002e5b;
            transition: transform 0.3s;
            box-shadow: 0 8px 20px rgba(0, 46, 91, 0.1);
        }
        
        .day-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
        }
        
        .day-number {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            color: #002e5b;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #c9ab67;
        }
        
        /* Inclusions */
        .inclusions {
            background: #002e5b;
            color: #fff;
        }
        
        .inclusions h2 {
            color: #fff;
        }
        
        .inclusions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }
        
        .inclusion-item {
            text-align: center;
            padding: 30px 20px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            transition: transform 0.3s;
            backdrop-filter: blur(5px);
        }
        
        .inclusion-item:hover {
            transform: translateY(-8px);
            background: rgba(255, 255, 255, 0.15);
        }
        
        .inclusion-icon {
            font-size: 2.8rem;
            color: #c9ab67;
            margin-bottom: 20px;
        }
        
        /* Pricing */
        .pricing-card {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            max-width: 850px;
            margin: 50px auto;
            padding: 50px;
            border-radius: 15px;
            text-align: center;
            border: 2px solid #c9ab67;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }
        
        .pricing-card:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #002e5b, #c9ab67, #002e5b);
        }
        
        .price {
            font-family: 'Playfair Display', serif;
            font-size: 4rem;
            color: #002e5b;
            margin: 25px 0;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.1);
        }
        
        .price-note {
            font-style: italic;
            color: #6c757d;
            margin-bottom: 30px;
            font-size: 1.1rem;
        }
        
        .btn-book {
            display: inline-block;
            background: #002e5b;
            color: #fff;
            padding: 18px 45px;
            border-radius: 50px;
            text-decoration: none;
            font-family: 'Montserrat', sans-serif;
            font-size: 1.1rem;
            font-weight: 600;
            letter-spacing: 1px;
            transition: all 0.3s;
            border: 2px solid #002e5b;
            text-transform: uppercase;
            box-shadow: 0 5px 15px rgba(0, 46, 91, 0.2);
        }
        
        .btn-book:hover {
            background: transparent;
            color: #002e5b;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 46, 91, 0.3);
        }
        
        /* Gallery */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 50px;
        }
        
        .gallery-item {
            height: 280px;
            background-size: cover;
            background-position: center;
            border-radius: 10px;
            overflow: hidden;
            position: relative;
            cursor: pointer;
            transition: transform 0.3s;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }
        
        .gallery-item:hover {
            transform: scale(1.03);
        }
        
        .gallery-item:nth-child(1) {
            background-image: url('https://images.unsplash.com/photo-1561501900-9c7b9e4aef83?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');
        }
        
        .gallery-item:nth-child(2) {
            background-image: url('https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');
        }
        
        .gallery-item:nth-child(3) {
            background-image: url('https://images.unsplash.com/photo-1519046904884-53103b34b206?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');
        }
        
        .gallery-item:nth-child(4) {
            background-image: url('https://images.unsplash.com/photo-1506953823976-52e1fdc0149a?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');
        }
        
        /* Testimonials */
        .testimonials {
            background: linear-gradient(135deg, #002e5b 0%, #001a33 100%);
            color: #fff;
        }
        
        .testimonials h2 {
            color: #fff;
        }
        
        .testimonial-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }
        
        .testimonial-card {
            background: rgba(255, 255, 255, 0.1);
            padding: 30px;
            border-radius: 10px;
            backdrop-filter: blur(5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .testimonial-text {
            font-style: italic;
            margin-bottom: 20px;
            line-height: 1.8;
        }
        
        .testimonial-author {
            font-weight: 600;
            color: #c9ab67;
        }
        
        /* Footer */
        footer {
            background: #001a33;
            color: #fff;
            padding: 60px 20px;
            text-align: center;
            margin-top: 80px;
        }
        
        .footer-content {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .contact-info {
            margin: 25px 0;
        }
        
        .social-icons {
            margin: 30px 0;
        }
        
        .social-icons a {
            color: #c9ab67;
            font-size: 1.8rem;
            margin: 0 20px;
            transition: color 0.3s;
        }
        
        .social-icons a:hover {
            color: #fff;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .logo {
                font-size: 2.5rem;
            }
            
            .subtitle {
                font-size: 1.5rem;
            }
            
            h2 {
                font-size: 2rem;
            }
            
            h3 {
                font-size: 1.6rem;
            }
            
            .price {
                font-size: 3rem;
            }
            
            nav a {
                display: block;
                margin: 15px 0;
            }
            
            .pricing-card {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <h1 class="logo">COASTAL BLISS</h1>
            <p class="subtitle">5 Days / 4 Nights of Oceanfront Luxury</p>
            <div class="header-content">
                <p>Escape to paradise with our exclusive Coastal Bliss package. Experience pristine beaches, crystal-clear waters, and unparalleled luxury at the world's most breathtaking coastal destinations.</p>
                <p class="header-tagline">Where the ocean meets elegance</p>
            </div>
        </div>
    </header>
    
    <!-- Navigation -->
    <nav>
        <div class="container">
            <a href="#overview">Overview</a>
            <a href="#itinerary">Itinerary</a>
            <a href="#inclusions">Inclusions</a>
            <a href="#pricing">Pricing</a>
            <a href="#gallery">Gallery</a>
        </div>
    </nav>
    
    <!-- Main Content -->
    <div class="container">
        <!-- Overview Section -->
        <section id="overview">
            <h2>Discover Coastal Paradise</h2>
            <div class="overview">
                <div class="overview-text">
                    <p>Welcome to Coastal Bliss, where the rhythm of the waves harmonizes with luxury living. This 5-day, 4-night journey transports you to the world's most exquisite coastal destinations, offering a perfect blend of relaxation, adventure, and indulgence.</p>
                    <p>From your private villa perched above turquoise waters to personalized excursions to hidden coves and marine sanctuaries, Coastal Bliss is designed for those who seek the extraordinary. Our team of dedicated professionals ensures that your every need is anticipated and met with impeccable service.</p>
                    <p>Indulge in fresh seafood delicacies, rejuvenate with ocean-inspired spa treatments, and create memories that will last a lifetime. Coastal Bliss is more than a vacation—it's a transformation.</p>
                </div>
                <div class="overview-image w-full h-64 bg-cover bg-center" 
     style="background-image: url('images/Discover Coastal Paradise.jpg');">
</div>

            </div>
        </section>
        
        <!-- Itinerary Section -->
        <section id="itinerary">
            <h2>Your Coastal Journey</h2>
            <div class="itinerary-grid">
                <div class="day-card">
                    <div class="day-number">Day 1: Arrival & Welcome</div>
                    <p>Private airport transfer with chilled champagne and local delicacies. Check into your oceanfront suite followed by a personalized welcome dinner on the beach under the stars.</p>
                </div>
                <div class="day-card">
                    <div class="day-number">Day 2: Ocean Exploration</div>
                    <p>Private yacht charter to secluded bays and snorkeling spots. Gourmet picnic on a private beach. Sunset cocktails with panoramic ocean views.</p>
                </div>
                <div class="day-card">
                    <div class="day-number">Day 3: Coastal Adventure</div>
                    <p>Guided coastal hike to hidden viewpoints. Private surfing lesson with champion instructor. Evening seafood feast at a cliffside restaurant.</p>
                </div>
                <div class="day-card">
                    <div class="day-number">Day 4: Relaxation & Luxury</div>
                    <p>Full day at the luxury spa with ocean-inspired treatments. Private yoga session on the beach. Farewell gala dinner with live music and dancing.</p>
                </div>
                <div class="day-card">
                    <div class="day-number">Day 5: Departure</div>
                    <p>Leisurely breakfast with ocean views. Private transfer to airport with dedicated concierge service until departure.</p>
                </div>
            </div>
        </section>
        
        <!-- Inclusions Section -->
        <section id="inclusions" class="inclusions">
            <h2>Luxury Inclusions</h2>
            <div class="inclusions-grid">
                <div class="inclusion-item">
                    <div class="inclusion-icon">
                        <i class="fas fa-umbrella-beach"></i>
                    </div>
                    <h3>Beachfront Accommodation</h3>
                    <p>4 nights in premium oceanview suites with private access to pristine beaches</p>
                </div>
                <div class="inclusion-item">
                    <div class="inclusion-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h3>Gourmet Dining</h3>
                    <p>All meals including exclusive beachfront dining experiences with world-renowned chefs</p>
                </div>
                <div class="inclusion-item">
                    <div class="inclusion-icon">
                        <i class="fas fa-ship"></i>
                    </div>
                    <h3>Private Yacht Charter</h3>
                    <p>Full-day private yacht excursion with crew, including snorkeling gear and gourmet picnic</p>
                </div>
                <div class="inclusion-item">
                    <div class="inclusion-icon">
                        <i class="fas fa-spa"></i>
                    </div>
                    <h3>Spa Treatments</h3>
                    <p>Daily spa treatments using marine-based products in overwater treatment rooms</p>
                </div>
                <div class="inclusion-item">
                    <div class="inclusion-icon">
                        <i class="fas fa-car"></i>
                    </div>
                    <h3>Luxury Transfers</h3>
                    <p>Premium vehicle transfers with dedicated chauffeur throughout your coastal journey</p>
                </div>
                <div class="inclusion-item">
                    <div class="inclusion-icon">
                        <i class="fas fa-concierge-bell"></i>
                    </div>
                    <h3>Dedicated Concierge</h3>
                    <p>24/7 personal concierge service to cater to your every need and desire</p>
                </div>
            </div>
        </section>
        
        <!-- Pricing Section -->
        <section id="pricing">
            <h2>Exclusive Pricing</h2>
            <div class="pricing-card">
                <p>Starting from</p>
                <div class="price">$8,900</div>
                <p class="price-note">Per person, based on double occupancy. Single supplement applies.</p>
                <a href="book-now.html" class="btn-book">Reserve Your Escape</a>
            </div>
            <p style="text-align: center; max-width: 800px; margin: 0 auto;">Price includes all taxes and service charges. For a fully customized experience with additional enhancements, our luxury travel consultants will create a tailored proposal based on your preferences.</p>
        </section>
        
        <!-- Gallery Section -->
        <section id="gallery">
            <h2>Glimpses of Paradise</h2>
            <div class="gallery-grid">
                <div class="gallery-item"></div>
                <div class="gallery-item"></div>
                <div class="gallery-item"></div>
                <div class="gallery-item"></div>
            </div>
        </section>
        
        <!-- Testimonials Section -->
        <section class="testimonials">
            <h2>Guest Experiences</h2>
            <div class="testimonial-grid">
                <div class="testimonial-card">
                    <p class="testimonial-text">"Coastal Bliss exceeded all our expectations. The private yacht day was absolutely unforgettable, and our beachfront villa was sheer perfection. Worth every penny for the memories we created."</p>
                    <p class="testimonial-author">- Emily & James Richardson</p>
                </div>
                <div class="testimonial-card">
                    <p class="testimonial-text">"This was our third time booking with Coastal Bliss, and each experience is more incredible than the last. The attention to detail and personalized service is what keeps us coming back."</p>
                    <p class="testimonial-author">- Michael Van Dijk</p>
                </div>
            </div>
        </section>
    </div>
    
    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <h3>COASTAL BLISS</h3>
            <div class="contact-info">
                <p>Email: escape@coastalbliss.com | Phone: +1 (888) 555-OCEAN</p>
                <p>Luxury Coastal Experiences Curated to Perfection</p>
            </div>
            <div class="social-icons">
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-pinterest-p"></i></a>
            </div>
            <p>&copy; 2023 Coastal Bliss. All rights reserved.</p>
        </div>
    </footer>


    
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