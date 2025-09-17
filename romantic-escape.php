<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxury Romantic Escape | 6 Days / 5 Nights</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Montserrat', sans-serif;
            color: #333;
            background-color: #fafafa;
            line-height: 1.6;
            overflow-x: hidden;
        }
        
        h1, h2, h3, h4, h5 {
            font-family: 'Cormorant Garamond', serif;
            font-weight: 600;
            letter-spacing: 1px;
        }
        
        .container {
            width: 90%;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        /* Header Styles */
        header {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1539667547529-84b2b9d3b9e7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80') no-repeat center center/cover;
            color: #fff;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: center;
            padding: 0 2rem;
        }
        
        .logo {
            position: absolute;
            top: 30px;
            left: 50px;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: 3px;
        }
        
        .logo span {
            color: #d4af37;
        }
        
        header h1 {
            font-size: 5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.5);
        }
        
        header p {
            font-size: 1.5rem;
            max-width: 800px;
            margin: 0 auto 2rem;
            font-weight: 300;
        }
        
        .btn {
            display: inline-block;
            background: #d4af37;
            color: #fff;
            padding: 15px 40px;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .btn:hover {
            background: #c19b2e;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }
        
        /* Navigation */
        nav {
            position: absolute;
            top: 30px;
            right: 50px;
        }
        
        nav ul {
            display: flex;
            list-style: none;
        }
        
        nav ul li {
            margin-left: 30px;
        }
        
        nav ul li a {
            color: #fff;
            text-decoration: none;
            font-size: 1.1rem;
            transition: color 0.3s ease;
        }
        
        nav ul li a:hover {
            color: #d4af37;
        }
        
        /* Section Styles */
        section {
            padding: 100px 0;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }
        
        .section-title h2 {
            font-size: 3.5rem;
            color: #333;
            margin-bottom: 20px;
            position: relative;
            display: inline-block;
        }
        
        .section-title h2:after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: #d4af37;
        }
        
        .section-title p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto;
            color: #777;
        }
        
        /* About Section */
        #about {
            background-color: #fff;
        }
        
        .about-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 50px;
        }
        
        .about-text {
            flex: 1;
        }
        
        .about-text h3 {
            font-size: 2.5rem;
            margin-bottom: 25px;
            color: #222;
        }
        
        .about-text p {
            font-size: 1.1rem;
            margin-bottom: 20px;
            line-height: 1.8;
            color: #555;
        }
        
        .about-image {
            flex: 1;
            position: relative;
        }
        
        .about-image img {
            width: 100%;
            border-radius: 10px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        
        /* Itinerary Section */
        #itinerary {
            background: linear-gradient(rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.9)), url('https://images.unsplash.com/photo-1519681393784-d120267933ba?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80') no-repeat center center/cover;
            background-attachment: fixed;
        }
        
        .days {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
        }
        
        .day {
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
        }
        
        .day:hover {
            transform: translateY(-10px);
        }
        
        .day h3 {
            font-size: 2rem;
            margin-bottom: 20px;
            color: #d4af37;
        }
        
        .day ul {
            list-style: none;
        }
        
        .day ul li {
            margin-bottom: 15px;
            padding-left: 30px;
            position: relative;
        }
        
        .day ul li:before {
            content: '♥';
            position: absolute;
            left: 0;
            color: #d4af37;
        }
        
        /* Accommodation Section */
        #accommodation {
            background-color: #fff;
        }
        
        .accommodation-content {
            display: flex;
            gap: 50px;
            align-items: center;
        }
        
        .accommodation-image {
            flex: 1;
        }
        
        .accommodation-image img {
            width: 100%;
            border-radius: 10px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        
        .accommodation-text {
            flex: 1;
        }
        
        .accommodation-text h3 {
            font-size: 2.5rem;
            margin-bottom: 25px;
            color: #222;
        }
        
        .accommodation-text p {
            font-size: 1.1rem;
            margin-bottom: 20px;
            line-height: 1.8;
            color: #555;
        }
        
        .amenities {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 30px;
        }
        
        .amenity {
            display: flex;
            align-items: center;
        }
        
        .amenity i {
            color: #d4af37;
            font-size: 1.2rem;
            margin-right: 15px;
        }
        
        /* Pricing Section */
        #pricing {
            background: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.8)), url('https://images.unsplash.com/photo-1539667547529-84b2b9d3b9e7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80') no-repeat center center/cover;
            background-attachment: fixed;
            color: #fff;
            text-align: center;
        }
        
        .price-container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 50px;
            border-radius: 15px;
            max-width: 800px;
            margin: 0 auto;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .price {
            font-size: 5rem;
            color: #d4af37;
            margin: 20px 0;
            font-weight: 700;
        }
        
        .price-note {
            font-size: 1.1rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }
        
        .inclusions {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            text-align: left;
            margin: 40px 0;
        }
        
        /* CTA Section */
        #cta {
            text-align: center;
            padding: 80px 0;
            background-color: #fff;
        }
        
        #cta h2 {
            font-size: 3rem;
            margin-bottom: 30px;
        }
        
        /* Footer */
        footer {
            background: #222;
            color: #fff;
            padding: 60px 0 30px;
            text-align: center;
        }
        
        .footer-content {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            margin-bottom: 40px;
        }
        
        .footer-section {
            flex: 1;
            min-width: 300px;
            margin-bottom: 30px;
        }
        
        .footer-section h3 {
            font-size: 1.8rem;
            margin-bottom: 20px;
            color: #d4af37;
        }
        
        .footer-section p, .footer-section a {
            color: #bbb;
            margin-bottom: 10px;
            display: block;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer-section a:hover {
            color: #d4af37;
        }
        
        .social-icons a {
            display: inline-block;
            margin-right: 15px;
            font-size: 1.5rem;
        }
        
        .copyright {
            padding-top: 30px;
            border-top: 1px solid #444;
            color: #bbb;
            font-size: 0.9rem;
        }
        
        /* Responsive Design */
        @media (max-width: 992px) {
            header h1 {
                font-size: 4rem;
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
            }
        }
        
        @media (max-width: 768px) {
            header h1 {
                font-size: 3rem;
            }
            
            header p {
                font-size: 1.2rem;
            }
            
            .section-title h2 {
                font-size: 2.5rem;
            }
            
            .price {
                font-size: 4rem;
            }
            
            .inclusions {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 576px) {
            header {
                height: auto;
                padding: 100px 0;
            }
            
            nav ul li {
                margin-left: 15px;
            }
            
            .day {
                padding: 25px;
            }
            
            .price-container {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Header with Hero Image -->
    <header>
        <div class="logo">LUXE<span>ESCAPE</span></div>
        <nav>
            <ul>
                <li><a href="#about">About</a></li>
                <li><a href="#itinerary">Itinerary</a></li>
                <li><a href="#accommodation">Accommodation</a></li>
                <li><a href="#pricing">Pricing</a></li>
                <li><a href="#cta">Book Now</a></li>
            </ul>
        </nav>
        <h1>Romantic Escape</h1>
        <p>Indulge in 6 days and 5 nights of unparalleled luxury, intimacy, and breathtaking experiences</p>
        <a href="book-now.html" class="btn">Reserve Your Escape</a>
    </header>

    <!-- About Section -->
    <section id="about">
        <div class="container">
            <div class="section-title">
                <h2>A Journey of Love</h2>
                <p>Experience the ultimate romantic getaway designed for couples seeking luxury, privacy, and unforgettable moments</p>
            </div>
            <div class="about-content">
                <div class="about-text">
                    <h3>Your Dream Escape Awaits</h3>
                    <p>Our Romantic Escape package is meticulously crafted to provide you with the most enchanting and luxurious experience. From private candlelit dinners on the beach to couples spa treatments, every detail is designed to celebrate your love.</p>
                    <p>Nestled in an exclusive paradise, this 6-day, 5-night journey will transport you to a world of elegance and romance where your every desire is anticipated and fulfilled by our dedicated staff.</p>
                    <p>Whether you're celebrating an anniversary, honeymoon, or simply the joy of being together, this escape promises memories that will last a lifetime.</p>
                </div>
                <div class="about-image">
                    <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80" alt="Luxury romantic setting">
                </div>
            </div>
        </div>
    </section>

    <!-- Itinerary Section -->
    <section id="itinerary">
        <div class="container">
            <div class="section-title">
                <h2>Your 6-Day Journey</h2>
                <p>Each day is carefully curated to provide unique experiences and cherished moments</p>
            </div>
            <div class="days">
                <div class="day">
                    <h3>Day 1: Arrival & Welcome</h3>
                    <ul>
                        <li>Private limousine transfer from airport</li>
                        <li>Champagne welcome with floral arrangement</li>
                        <li>Couples massage at our world-class spa</li>
                        <li>Private sunset cruise</li>
                        <li>Gourmet dinner at the resort's Michelin-star restaurant</li>
                    </ul>
                </div>
                <div class="day">
                    <h3>Day 2: Tropical Exploration</h3>
                    <ul>
                        <li>Private breakfast in bed</li>
                        <li>Guided tour of hidden waterfalls and natural pools</li>
                        <li>Picnic lunch in a secluded paradise</li>
                        <li>Helicopter tour over the islands</li>
                        <li>Befront bonfire with champagne and desserts</li>
                    </ul>
                </div>
                <div class="day">
                    <h3>Day 3: Adventure & Romance</h3>
                    <ul>
                        <li>Private yacht excursion to exclusive snorkeling spots</li>
                        <li>Beachfront couples massage</li>
                        <li>Cooking class with executive chef</li>
                        <li>Private cinema under the stars</li>
                    </ul>
                </div>
                <div class="day">
                    <h3>Day 4: Luxury & Relaxation</h3>
                    <ul>
                        <li>Full day access to premium spa facilities</li>
                        <li>Hot air balloon ride at sunrise</li>
                        <li>Wine tasting at our exclusive cellar</li>
                        <li>Seven-course tasting menu at our award-winning restaurant</li>
                    </ul>
                </div>
                <div class="day">
                    <h3>Day 5: Cultural Experience</h3>
                    <ul>
                        <li>Private guided tour of local cultural sites</li>
                        <li>Artisan workshop and souvenir creation</li>
                        <li>Traditional dance performance</li>
                        <li>Floating dinner in our infinity pool</li>
                    </ul>
                </div>
                <div class="day">
                    <h3>Day 6: Farewell</h3>
                    <ul>
                        <li>Sunrise breakfast at panoramic viewpoint</li>
                        <li>Personalized photo album of your stay</li>
                        <li>Farewell gift package</li>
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
                <h2>Luxury Accommodation</h2>
                <p>Your private sanctuary of elegance and comfort</p>
            </div>
            <div class="accommodation-content">
                <div class="accommodation-image">
                    <img src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80" alt="Luxury suite">
                </div>
                <div class="accommodation-text">
                    <h3>Oceanfront Villa with Private Pool</h3>
                    <p>Your home for this romantic escape is a breathtaking 2,500 sq ft villa featuring panoramic ocean views, a private infinity pool, and outdoor rain shower. The villa boasts a spacious bedroom with a king-sized canopy bed dressed in the finest Italian linens.</p>
                    <p>The interior is adorned with handcrafted furniture, original artwork, and luxurious amenities. Your private terrace includes a dining area, sun loungers, and a jacuzzi perfect for stargazing.</p>
                    <div class="amenities">
                        <div class="amenity"><i class="fas fa-check-circle"></i> 24-hour dedicated butler service</div>
                        <div class="amenity"><i class="fas fa-check-circle"></i> Automated mood lighting system</div>
                        <div class="amenity"><i class="fas fa-check-circle"></i> Premium sound system</div>
                        <div class="amenity"><i class="fas fa-check-circle"></i> Smart home technology</div>
                        <div class="amenity"><i class="fas fa-check-circle"></i> Luxury bathroom with heated floors</div>
                        <div class="amenity"><i class="fas fa-check-circle"></i> Walk-in closet with safe</div>
                        <div class="amenity"><i class="fas fa-check-circle"></i> Nespresso machine and minibar</div>
                        <div class="amenity"><i class="fas fa-check-circle"></i> Daily turndown service with gifts</div>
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
                <p>All-inclusive luxury experience for the discerning couple</p>
            </div>
            <div class="price-container">
                <h3>Romantic Escape Package</h3>
                <div class="price">$12,999</div>
                <p class="price-note">For two people | 6 Days / 5 Nights | All inclusive</p>
                <div class="inclusions">
                    <div><i class="fas fa-check"></i> Luxury accommodation</div>
                    <div><i class="fas fa-check"></i> All meals and premium beverages</div>
                    <div><i class="fas fa-check"></i> Private transfers</div>
                    <div><i class="fas fa-check"></i> All activities and experiences</div>
                    <div><i class="fas fa-check"></i> Spa treatments</div>
                    <div><i class="fas fa-check"></i> 24/7 dedicated concierge</div>
                    <div><i class="fas fa-check"></i> Photography session</div>
                    <div><i class="fas fa-check"></i> All taxes and gratuities</div>
                </div>
                <a href="book-now.html" class="btn">Book Now</a>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section id="cta">
        <div class="container">
            <h2>Begin Your Romantic Journey</h2>
            <p>Contact our romance specialists to create your personalized escape</p>
            <a href="inquiry.html" class="btn">Enquire Now</a>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>LUXE ESCAPE</h3>
                    <p>Creating unforgettable luxury experiences for discerning couples seeking romance and adventure.</p>
                </div>
                <div class="footer-section">
                    <h3>Contact Us</h3>
                    <p><i class="fas fa-phone"></i> +1-555-LUXURY</p>
                    <p><i class="fas fa-envelope"></i> romance@luxeescape.com</p>
                    <p><i class="fas fa-map-marker-alt"></i> Paradise Island, The Bahamas</p>
                </div>
                <div class="footer-section">
                    <h3>Follow Us</h3>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-pinterest"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2023 LUXE ESCAPE. All rights reserved. | Designed with <i class="fas fa-heart"></i> for lovers</p>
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