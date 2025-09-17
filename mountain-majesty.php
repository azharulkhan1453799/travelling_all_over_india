<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mountain Majesty | 8 Days / 7 Nights Luxury Escape</title>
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
            background-color: #f8f7f3;
            line-height: 1.6;
            overflow-x: hidden;
        }
        
        h1, h2, h3, h4, h5 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        
        .container {
            width: 90%;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        /* Header Styles */
        header {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80') no-repeat center center/cover;
            color: #fff;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: center;
            padding: 0 2rem;
            position: relative;
        }
        
        .logo {
            position: absolute;
            top: 40px;
            left: 60px;
            font-size: 32px;
            font-weight: 700;
            letter-spacing: 3px;
            display: flex;
            align-items: center;
        }
        
        .logo span {
            color: #c89f63;
        }
        
        .logo-icon {
            margin-right: 10px;
            color: #c89f63;
            font-size: 36px;
        }
        
        header h1 {
            font-size: 5.5rem;
            margin-bottom: 1.5rem;
            text-shadow: 3px 3px 10px rgba(0, 0, 0, 0.5);
        }
        
        header p {
            font-size: 1.5rem;
            max-width: 800px;
            margin: 0 auto 3rem;
            font-weight: 300;
            line-height: 1.8;
        }
        
        .btn {
            display: inline-block;
            background: #c89f63;
            color: #fff;
            padding: 18px 45px;
            border: none;
            border-radius: 4px;
            font-size: 1.1rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .btn:hover {
            background: #b58c52;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }
        
        /* Navigation */
        nav {
            position: absolute;
            top: 40px;
            right: 60px;
        }
        
        nav ul {
            display: flex;
            list-style: none;
        }
        
        nav ul li {
            margin-left: 35px;
        }
        
        nav ul li a {
            color: #fff;
            text-decoration: none;
            font-size: 1.1rem;
            transition: color 0.3s ease;
            font-weight: 500;
            letter-spacing: 1px;
        }
        
        nav ul li a:hover {
            color: #c89f63;
        }
        
        /* Section Styles */
        section {
            padding: 100px 0;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 80px;
        }
        
        .section-title h2 {
            font-size: 3.8rem;
            color: #2c3e50;
            margin-bottom: 25px;
            position: relative;
            display: inline-block;
        }
        
        .section-title h2:after {
            content: '';
            position: absolute;
            bottom: -20px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: #c89f63;
        }
        
        .section-title p {
            font-size: 1.3rem;
            max-width: 700px;
            margin: 40px auto 0;
            color: #7f8c8d;
            line-height: 1.8;
        }
        
        /* About Section */
        #about {
            background-color: #fff;
        }
        
        .about-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 60px;
        }
        
        .about-text {
            flex: 1;
        }
        
        .about-text h3 {
            font-size: 2.8rem;
            margin-bottom: 30px;
            color: #2c3e50;
            line-height: 1.3;
        }
        
        .about-text p {
            font-size: 1.2rem;
            margin-bottom: 25px;
            line-height: 1.9;
            color: #555;
        }
        
        .about-image {
            flex: 1;
            position: relative;
        }
        
        .about-image img {
            width: 100%;
            border-radius: 8px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            transition: transform 0.3s ease;
        }
        
        .about-image img:hover {
            transform: scale(1.02);
        }
        
        /* Itinerary Section */
        #itinerary {
            background: linear-gradient(rgba(255, 255, 255, 0.93), rgba(255, 255, 255, 0.97)), url('https://images.unsplash.com/photo-1418065460487-3e41a6c84dc5?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80') no-repeat center center/cover;
            background-attachment: fixed;
        }
        
        .days {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
            gap: 35px;
        }
        
        .day {
            background: #fff;
            padding: 45px 40px;
            border-radius: 8px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            transition: all 0.4s ease;
            border-left: 5px solid #c89f63;
        }
        
        .day:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        .day h3 {
            font-size: 2.2rem;
            margin-bottom: 25px;
            color: #c89f63;
        }
        
        .day ul {
            list-style: none;
        }
        
        .day ul li {
            margin-bottom: 18px;
            padding-left: 35px;
            position: relative;
            font-size: 1.1rem;
            line-height: 1.7;
        }
        
        .day ul li:before {
            content: '★';
            position: absolute;
            left: 0;
            color: #c89f63;
            font-size: 1.2rem;
        }
        
        /* Accommodation Section */
        #accommodation {
            background-color: #f9f9f7;
        }
        
        .accommodation-content {
            display: flex;
            gap: 60px;
            align-items: center;
        }
        
        .accommodation-image {
            flex: 1;
            position: relative;
        }
        
        .accommodation-image img {
            width: 100%;
            border-radius: 8px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        }
        
        .accommodation-text {
            flex: 1;
        }
        
        .accommodation-text h3 {
            font-size: 2.8rem;
            margin-bottom: 30px;
            color: #2c3e50;
        }
        
        .accommodation-text p {
            font-size: 1.2rem;
            margin-bottom: 25px;
            line-height: 1.9;
            color: #555;
        }
        
        .amenities {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-top: 35px;
        }
        
        .amenity {
            display: flex;
            align-items: center;
        }
        
        .amenity i {
            color: #c89f63;
            font-size: 1.4rem;
            margin-right: 18px;
        }
        
        .amenity span {
            font-size: 1.1rem;
        }
        
        /* Pricing Section */
        #pricing {
            background: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.85)), url('https://images.unsplash.com/photo-1439066615861-d1af74d74000?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80') no-repeat center center/cover;
            background-attachment: fixed;
            color: #fff;
            text-align: center;
        }
        
        .price-container {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
            padding: 60px 50px;
            border-radius: 12px;
            max-width: 850px;
            margin: 0 auto;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }
        
        .price {
            font-size: 5.5rem;
            color: #c89f63;
            margin: 25px 0;
            font-weight: 700;
        }
        
        .price-note {
            font-size: 1.2rem;
            margin-bottom: 40px;
            opacity: 0.9;
            letter-spacing: 1px;
        }
        
        .inclusions {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            text-align: left;
            margin: 45px 0;
        }
        
        .inclusions div {
            display: flex;
            align-items: center;
        }
        
        .inclusions i {
            color: #c89f63;
            margin-right: 15px;
            font-size: 1.3rem;
        }
        
        /* CTA Section */
        #cta {
            text-align: center;
            padding: 100px 0;
            background: linear-gradient(to right, #2c3e50, #1a2530);
            color: #fff;
        }
        
        #cta h2 {
            font-size: 3.5rem;
            margin-bottom: 30px;
        }
        
        #cta p {
            font-size: 1.3rem;
            max-width: 700px;
            margin: 0 auto 50px;
            opacity: 0.9;
        }
        
        /* Footer */
        footer {
            background: #1a252f;
            color: #fff;
            padding: 70px 0 40px;
            text-align: center;
        }
        
        .footer-content {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            margin-bottom: 50px;
        }
        
        .footer-section {
            flex: 1;
            min-width: 300px;
            margin-bottom: 40px;
        }
        
        .footer-section h3 {
            font-size: 1.9rem;
            margin-bottom: 25px;
            color: #c89f63;
        }
        
        .footer-section p, .footer-section a {
            color: #bbb;
            margin-bottom: 12px;
            display: block;
            text-decoration: none;
            transition: color 0.3s ease;
            font-size: 1.1rem;
        }
        
        .footer-section a:hover {
            color: #c89f63;
        }
        
        .social-icons a {
            display: inline-block;
            margin-right: 20px;
            font-size: 1.7rem;
            color: #eee;
            transition: color 0.3s ease;
        }
        
        .social-icons a:hover {
            color: #c89f63;
        }
        
        .copyright {
            padding-top: 40px;
            border-top: 1px solid #34495e;
            color: #999;
            font-size: 1rem;
            letter-spacing: 1px;
        }
        
        /* Responsive Design */
        @media (max-width: 1200px) {
            header h1 {
                font-size: 4.5rem;
            }
            
            .section-title h2 {
                font-size: 3.2rem;
            }
        }
        
        @media (max-width: 992px) {
            header h1 {
                font-size: 3.8rem;
            }
            
            .about-content, .accommodation-content {
                flex-direction: column;
            }
            
            nav {
                position: static;
                margin-top: 30px;
            }
            
            nav ul {
                justify-content: center;
            }
            
            .logo {
                position: static;
                text-align: center;
                margin-bottom: 20px;
                justify-content: center;
            }
            
            .section-title h2 {
                font-size: 2.8rem;
            }
            
            .price {
                font-size: 4.5rem;
            }
        }
        
        @media (max-width: 768px) {
            header {
                height: auto;
                padding: 120px 0;
            }
            
            header h1 {
                font-size: 3.2rem;
            }
            
            header p {
                font-size: 1.2rem;
            }
            
            .section-title h2 {
                font-size: 2.5rem;
            }
            
            .days {
                grid-template-columns: 1fr;
            }
            
            .inclusions {
                grid-template-columns: 1fr;
            }
            
            .price-container {
                padding: 40px 30px;
            }
            
            nav ul li {
                margin-left: 15px;
                margin-right: 15px;
            }
        }
        
        @media (max-width: 576px) {
            header h1 {
                font-size: 2.7rem;
            }
            
            .section-title h2 {
                font-size: 2.2rem;
            }
            
            .btn {
                padding: 15px 30px;
                font-size: 1rem;
            }
            
            .day {
                padding: 30px 25px;
            }
            
            .price {
                font-size: 3.8rem;
            }
            
            .footer-section {
                min-width: 100%;
            }
        }
    </style>
</head>
<body>
    <!-- Header with Hero Image -->
    <header>
        <div class="logo">
            <i class="fas fa-mountain logo-icon"></i>
            <span>MOUNTAIN</span> MAJESTY
        </div>
        <nav>
            <ul>
                <li><a href="#about">About</a></li>
                <li><a href="#itinerary">Itinerary</a></li>
                <li><a href="#accommodation">Lodge</a></li>
                <li><a href="#pricing">Pricing</a></li>
                <li><a href="#cta">Book Now</a></li>
            </ul>
        </nav>
        <h1>Alpine Luxury Escape</h1>
        <p>Experience 8 days and 7 nights of unparalleled luxury amidst breathtaking mountain landscapes, where elegance meets wilderness</p>
        <a href="book-now.html" class="btn">Reserve Your Retreat</a>
    </header>

    <!-- About Section -->
    <section id="about">
        <div class="container">
            <div class="section-title">
                <h2>An Elevated Experience</h2>
                <p>Discover the perfect harmony of rustic charm and sophisticated luxury in the world's most stunning mountain ranges</p>
            </div>
            <div class="about-content">
                <div class="about-text">
                    <h3>Your Private Mountain Sanctuary Awaits</h3>
                    <p>Our Mountain Majesty package is meticulously crafted for those who seek both adventure and refinement. This 8-day, 7-night journey immerses you in the breathtaking beauty of alpine landscapes while providing the utmost in luxury and comfort.</p>
                    <p>From private guided hikes through pristine wilderness to gourmet dining with panoramic mountain views, every aspect of your experience is carefully curated to create unforgettable memories.</p>
                    <p>Whether you're an avid adventurer or simply seeking tranquility in nature's grandeur, this escape offers the perfect balance of excitement and relaxation in an exclusive setting.</p>
                </div>
                <div class="about-image">
                    <img src="https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80" alt="Luxury mountain lodge">
                </div>
            </div>
        </div>
    </section>

    <!-- Itinerary Section -->
    <section id="itinerary">
        <div class="container">
            <div class="section-title">
                <h2>Your 8-Day Journey</h2>
                <p>Each day brings new adventures and luxurious experiences in the heart of the mountains</p>
            </div>
            <div class="days">
                <div class="day">
                    <h3>Day 1: Arrival & Welcome</h3>
                    <ul>
                        <li>Private helicopter transfer from airport to lodge</li>
                        <li>Welcome ceremony with traditional mountain blessings</li>
                        <li>Sunset champagne reception on panoramic terrace</li>
                        <li>Gourmet dinner featuring local alpine cuisine</li>
                    </ul>
                </div>
                <div class="day">
                    <h3>Day 2: Peak Exploration</h3>
                    <ul>
                        <li>Private breakfast in bed with mountain views</li>
                        <li>Guided hike to hidden alpine lakes</li>
                        <li>Picnic lunch at a scenic mountain summit</li>
                        <li>Stargazing experience with professional astronomer</li>
                    </ul>
                </div>
                <div class="day">
                    <h3>Day 3: Adventure & Wellness</h3>
                    <ul>
                        <li>Sunrise yoga session on private deck</li>
                        <li>Rock climbing experience with expert guides</li>
                        <li>Afternoon at the wilderness spa with hot stone massage</li>
                        <li>Private cinema under the stars</li>
                    </ul>
                </div>
                <div class="day">
                    <h3>Day 4: Alpine Culture</h3>
                    <ul>
                        <li>Visit to local artisan villages</li>
                        <li>Cheese tasting at traditional mountain dairy</li>
                        <li>Cooking class with executive chef focusing on regional cuisine</li>
                        <li>Fireside storytelling with local historians</li>
                    </ul>
                </div>
                <div class="day">
                    <h3>Day 5: Luxury & Relaxation</h3>
                    <ul>
                        <li>Full day access to premium spa facilities</li>
                        <li>Private hot spring immersion experience</li>
                        <li>Wine tasting featuring rare vintages</li>
                        <li>Seven-course tasting menu at our award-winning restaurant</li>
                    </ul>
                </div>
                <div class="day">
                    <h3>Day 6: High Altitude Experience</h3>
                    <ul>
                        <li>Scenic gondola ride to mountain peak</li>
                        <li>Guided glacier walk with safety equipment</li>
                        <li>Lunch at Europe's highest restaurant</li>
                        <li>Helicopter tour over dramatic mountain ranges</li>
                    </ul>
                </div>
                <div class="day">
                    <h3>Day 7: Wilderness Immersion</h3>
                    <ul>
                        <li>Wildlife spotting safari with expert naturalist</li>
                        <li>Fly fishing in pristine mountain streams</li>
                        <li>Farewell bonfire with gourmet barbecue</li>
                        <li>Night photography workshop</li>
                    </ul>
                </div>
                <div class="day">
                    <h3>Day 8: Departure</h3>
                    <ul>
                        <li>Sunrise breakfast at mountain viewpoint</li>
                        <li>Personalized photo album of your stay</li>
                        <li>Farewell gift package with local artisan products</li>
                        <li>Private transfer to airport</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Accommodation Section -->
    <section id="accommodation">
        <div class="container">
            <div class="section-title">
                <h2>Luxury Mountain Lodge</h2>
                <p>Your private sanctuary of elegance and comfort amidst breathtaking natural beauty</p>
            </div>
            <div class="accommodation-content">
                <div class="accommodation-image">
                    <img src="https://images.unsplash.com/photo-1586375300773-8384e3e4916f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1774&q=80" alt="Luxury mountain suite">
                </div>
                <div class="accommodation-text">
                    <h3>Summit View Wilderness Lodge</h3>
                    <p>Your home during this majestic escape is an exquisite 3,200 sq ft lodge featuring floor-to-ceiling windows with panoramic mountain vistas, a private hot tub on the deck, and a stone fireplace. The master bedroom features a king-sized four-poster bed dressed in the finest Belgian linens.</p>
                    <p>The interior blends rustic charm with contemporary luxury, featuring hand-hewn wood beams, stone accents, and curated artwork. Your private deck includes a dining area, lounge furniture, and a fire pit perfect for evening gatherings.</p>
                    <div class="amenities">
                        <div class="amenity"><i class="fas fa-fire"></i> <span>Double-sided stone fireplace</span></div>
                        <div class="amenity"><i class="fas fa-snowflake"></i> <span>Heated floors throughout</span></div>
                        <div class="amenity"><i class="fas fa-tv"></i> <span>Hidden 85" 4K television</span></div>
                        <div class="amenity"><i class="fas fa-wine-glass-alt"></i> <span>Wine cellar with curated selection</span></div>
                        <div class="amenity"><i class="fas fa-spa"></i> <span>Private spa treatment room</span></div>
                        <div class="amenity"><i class="fas fa-chess"></i> <span>Library and games lounge</span></div>
                        <div class="amenity"><i class="fas fa-coffee"></i> <span>Professional espresso machine</span></div>
                        <div class="amenity"><i class="fas fa-shower"></i> <span>Steam shower and soaking tub</span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="pricing">
        <div class="container">
            <div class="section-title">
                <h2>Exclusive Package Pricing</h2>
                <p>All-inclusive luxury experience for the discerning wilderness enthusiast</p>
            </div>
            <div class="price-container">
                <h3>Mountain Majesty Package</h3>
                <div class="price">$19,999</div>
                <p class="price-note">For two people | 8 Days / 7 Nights | All inclusive</p>
                <div class="inclusions">
                    <div><i class="fas fa-check"></i> Luxury lodge accommodation</div>
                    <div><i class="fas fa-check"></i> All meals and premium beverages</div>
                    <div><i class="fas fa-check"></i> Helicopter transfers</div>
                    <div><i class="fas fa-check"></i> All guided activities and equipment</div>
                    <div><i class="fas fa-check"></i> Spa treatments and wellness activities</div>
                    <div><i class="fas fa-check"></i> 24/7 dedicated concierge and guide</div>
                    <div><i class="fas fa-check"></i> Professional photography session</div>
                    <div><i class="fas fa-check"></i> All taxes and gratuities</div>
                </div>
                <a href="book-now.html" class="btn">Reserve Now</a>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section id="cta">
        <div class="container">
            <h2>Begin Your Mountain Journey</h2>
            <p>Contact our adventure specialists to create your personalized alpine escape</p>
            <a href="inquiry.html" class="btn">Enquire Now</a>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>MOUNTAIN MAJESTY</h3>
                    <p>Creating unparalleled luxury wilderness experiences for discerning travelers seeking adventure and tranquility.</p>
                </div>
                <div class="footer-section">
                    <h3>Contact Us</h3>
                    <p><i class="fas fa-phone"></i> +1-555-ALPINE</p>
                    <p><i class="fas fa-envelope"></i> retreat@mountainmajesty.com</p>
                    <p><i class="fas fa-map-marker-alt"></i> The Alpine Club, Switzerland</p>
                </div>
                <div class="footer-section">
                    <h3>Follow Our Adventures</h3>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-pinterest"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2023 MOUNTAIN MAJESTY. All rights reserved. | Designed with <i class="fas fa-heart"></i> for adventurers</p>
            </div>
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