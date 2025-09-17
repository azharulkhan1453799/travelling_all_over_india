<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Royal Retreat | Luxury 7-Day Experience</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Cinzel:wght@400;500;600&family=Lora:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Lora', serif;
            color: #333;
            background: #faf7f2;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        /* Header Styles */
        header {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1535827841776-24afc1e255ac?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80');
            background-size: cover;
            background-position: center;
            color: #fff;
            padding: 40px 20px;
            text-align: center;
            position: relative;
            border-bottom: 8px solid #c9ab67;
        }
        
        .logo {
            font-family: 'Cinzel', serif;
            font-size: 2.8rem;
            letter-spacing: 4px;
            margin-bottom: 10px;
            color: #c9ab67;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
        
        .subtitle {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 500;
            margin-bottom: 30px;
            letter-spacing: 2px;
        }
        
        .header-content {
            max-width: 800px;
            margin: 0 auto;
        }
        
        /* Navigation */
        nav {
            background: #1a1a1a;
            padding: 15px 0;
            text-align: center;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        nav a {
            color: #c9ab67;
            text-decoration: none;
            margin: 0 20px;
            font-family: 'Cinzel', serif;
            font-size: 1.1rem;
            letter-spacing: 1px;
            transition: color 0.3s;
        }
        
        nav a:hover {
            color: #fff;
        }
        
        /* Section Styles */
        section {
            padding: 60px 20px;
            margin: 30px 0;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.05);
        }
        
        h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            color: #2a2a2a;
            margin-bottom: 30px;
            text-align: center;
            position: relative;
            padding-bottom: 15px;
        }
        
        h2:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background: #c9ab67;
        }
        
        h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: #c9ab67;
            margin: 25px 0 15px;
        }
        
        /* Overview Section */
        .overview {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            align-items: center;
        }
        
        .overview-text {
            flex: 1;
            min-width: 300px;
        }
        
        .overview-image {
            flex: 1;
            min-width: 300px;
            height: 400px;
            background: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }
        
        /* Itinerary */
        .itinerary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        
        .day-card {
            background: #f8f5f0;
            padding: 25px;
            border-radius: 8px;
            border-left: 5px solid #c9ab67;
            transition: transform 0.3s;
        }
        
        .day-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }
        
        .day-number {
            font-family: 'Cinzel', serif;
            font-size: 1.5rem;
            color: #c9ab67;
            margin-bottom: 15px;
        }
        
        /* Inclusions */
        .inclusions {
            background: #1a1a1a;
            color: #fff;
        }
        
        .inclusions h2 {
            color: #c9ab67;
        }
        
        .inclusions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-top: 40px;
        }
        
        .inclusion-item {
            text-align: center;
            padding: 25px 15px;
            background: #2a2a2a;
            border-radius: 8px;
            transition: transform 0.3s;
        }
        
        .inclusion-item:hover {
            transform: translateY(-5px);
        }
        
        .inclusion-icon {
            font-size: 2.5rem;
            color: #c9ab67;
            margin-bottom: 15px;
        }
        
        /* Pricing */
        .pricing-card {
            background: linear-gradient(135deg, #f8f5f0 0%, #e9e2d3 100%);
            max-width: 800px;
            margin: 40px auto;
            padding: 40px;
            border-radius: 8px;
            text-align: center;
            border: 2px solid #c9ab67;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }
        
        .price {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            color: #c9ab67;
            margin: 20px 0;
        }
        
        .price-note {
            font-style: italic;
            color: #777;
            margin-bottom: 25px;
        }
        
        .btn-book {
            display: inline-block;
            background: #c9ab67;
            color: #fff;
            padding: 15px 40px;
            border-radius: 50px;
            text-decoration: none;
            font-family: 'Cinzel', serif;
            font-size: 1.1rem;
            letter-spacing: 1px;
            transition: all 0.3s;
            border: 2px solid #c9ab67;
        }
        
        .btn-book:hover {
            background: transparent;
            color: #c9ab67;
        }
        
        /* Gallery */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }
        
        .gallery-item {
            height: 250px;
            background-size: cover;
            background-position: center;
            border-radius: 8px;
            overflow: hidden;
            position: relative;
            cursor: pointer;
        }
        
        .gallery-item:nth-child(1) {
            background-image: url('https://images.unsplash.com/photo-1543083478-4a3c5a18c1e7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');
        }
        
        .gallery-item:nth-child(2) {
            background-image: url('https://images.unsplash.com/photo-1564501049416-2c36b8d1350c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');
        }
        
        .gallery-item:nth-child(3) {
            background-image: url('https://images.unsplash.com/photo-1571896349842-33c89424de2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');
        }
        
        .gallery-item:nth-child(4) {
            background-image: url('https://images.unsplash.com/photo-1561503972-839d0c56bb6e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');
        }
        
        /* Footer */
        footer {
            background: #1a1a1a;
            color: #fff;
            padding: 40px 20px;
            text-align: center;
            margin-top: 60px;
        }
        
        .footer-content {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .contact-info {
            margin: 20px 0;
        }
        
        .social-icons {
            margin: 25px 0;
        }
        
        .social-icons a {
            color: #c9ab67;
            font-size: 1.5rem;
            margin: 0 15px;
            transition: color 0.3s;
        }
        
        .social-icons a:hover {
            color: #fff;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .logo {
                font-size: 2rem;
            }
            
            .subtitle {
                font-size: 1.2rem;
            }
            
            h2 {
                font-size: 1.8rem;
            }
            
            h3 {
                font-size: 1.5rem;
            }
            
            .price {
                font-size: 2.5rem;
            }
            
            nav a {
                display: block;
                margin: 10px 0;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <h1 class="logo">ROYAL RETREAT</h1>
            <p class="subtitle">7 Days / 6 Nights of Unparalleled Luxury</p>
            <div class="header-content">
                <p>Experience the epitome of luxury with our exclusive Royal Retreat package. Indulge in world-class amenities, exquisite dining, and personalized service in the most breathtaking locations.</p>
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
        </div>
    </nav>
    
    <!-- Main Content -->
    <div class="container">
        <!-- Overview Section -->
        <section id="overview">
            <h2>Journey Into Luxury</h2>
            <div class="overview">
                <div class="overview-text">
                    <p>Welcome to the Royal Retreat, where every detail is meticulously crafted to provide an unforgettable experience of luxury and relaxation. This 7-day, 6-night journey takes you through some of the most exquisite destinations, offering a perfect blend of cultural immersion, natural beauty, and unparalleled comfort.</p>
                    <p>From private villa accommodations with panoramic views to personalized guided tours of hidden gems, the Royal Retreat is designed for those who seek the extraordinary. Our team of dedicated professionals ensures that your every need is anticipated and met with grace and efficiency.</p>
                    <p>Indulge in gourmet dining experiences, rejuvenate at world-class spas, and create memories that will last a lifetime. The Royal Retreat is more than a vacation—it's a transformation.</p>
                </div>
                <div class="overview-image"></div>
            </div>
        </section>
        
        <!-- Itinerary Section -->
        <section id="itinerary">
            <h2>Your Royal Itinerary</h2>
            <div class="itinerary-grid">
                <div class="day-card">
                    <div class="day-number">Day 1: Arrival & Welcome</div>
                    <p>Private airport transfer with champagne service. Check into your luxury suite followed by a personalized welcome dinner prepared by our executive chef.</p>
                </div>
                <div class="day-card">
                    <div class="day-number">Day 2: Cultural Immersion</div>
                    <p>Private guided tour of historical sites. Exclusive access to normally restricted areas. Evening cultural performance with gourmet dining.</p>
                </div>
                <div class="day-card">
                    <div class="day-number">Day 3: Nature & Adventure</div>
                    <p>Helicopter tour to remote natural wonders. Private picnic at a secluded waterfall. Sunset yacht cruise with cocktails and canapés.</p>
                </div>
                <div class="day-card">
                    <div class="day-number">Day 4: Relaxation & Rejuvenation</div>
                    <p>Full day at the luxury spa with personalized treatments. Private yoga session. Gourmet health-focused cuisine throughout the day.</p>
                </div>
                <div class="day-card">
                    <div class="day-number">Day 5: Culinary Excellence</div>
                    <p>Cooking class with Michelin-starred chef. Visit to local gourmet markets. Exclusive wine tasting at a private vineyard.</p>
                </div>
                <div class="day-card">
                    <div class="day-number">Day 6: Luxury Shopping & Leisure</div>
                    <p>Personal shopping experience with style consultant. Private access to designer boutiques. Farewell gala dinner with live entertainment.</p>
                </div>
                <div class="day-card">
                    <div class="day-number">Day 7: Departure</div>
                    <p>Leisurely breakfast with panoramic views. Private transfer to airport with dedicated concierge service until departure.</p>
                </div>
            </div>
        </section>
        
        <!-- Inclusions Section -->
        <section id="inclusions" class="inclusions">
            <h2>Luxury Inclusions</h2>
            <div class="inclusions-grid">
                <div class="inclusion-item">
                    <div class="inclusion-icon">
                        <i class="fas fa-hotel"></i>
                    </div>
                    <h3>Luxury Accommodation</h3>
                    <p>6 nights in premium suites with panoramic views and personalized butler service</p>
                </div>
                <div class="inclusion-item">
                    <div class="inclusion-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h3>Gourmet Dining</h3>
                    <p>All meals including exclusive dining experiences with world-renowned chefs</p>
                </div>
                <div class="inclusion-item">
                    <div class="inclusion-icon">
                        <i class="fas fa-car"></i>
                    </div>
                    <h3>Private Transfers</h3>
                    <p>Luxury vehicle transfers with dedicated chauffeur throughout your journey</p>
                </div>
                <div class="inclusion-item">
                    <div class="inclusion-icon">
                        <i class="fas fa-compass"></i>
                    </div>
                    <h3>Exclusive Experiences</h3>
                    <p>Private tours, cultural performances, and access to restricted areas</p>
                </div>
                <div class="inclusion-item">
                    <div class="inclusion-icon">
                        <i class="fas fa-spa"></i>
                    </div>
                    <h3>Spa Treatments</h3>
                    <p>Daily spa treatments and wellness activities tailored to your preferences</p>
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
                <div class="price">$12,500</div>
                <p class="price-note">Per person, based on double occupancy. Single supplement applies.</p>
                <a href="book-now.html" class="btn-book">Reserve Your Retreat</a>
            </div>
            <p style="text-align: center; max-width: 800px; margin: 0 auto;">Price includes all taxes and service charges. For a fully customized experience with additional enhancements, our luxury travel consultants will create a tailored proposal based on your preferences.</p>
        </section>
        
        <!-- Gallery Section -->
        
    </div>
    
    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <h3>ROYAL RETREAT</h3>
            <div class="contact-info">
                <p>Email: enquiries@royalretreat.com | Phone: +1 (888) 888-8888</p>
                <p>Luxury Travel Curated to Perfection</p>
            </div>
            <div class="social-icons">
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-pinterest-p"></i></a>
            </div>
            <p>&copy; 2023 Royal Retreat. All rights reserved.</p>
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