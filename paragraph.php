<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxury Travel Experience</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #ffffff;
            color: #333;
            line-height: 1.6;
        }
        
        .luxury-section {
            position: relative;
            padding: 5rem 1rem;
            background: #ffffff;
            color: #222;
            overflow: hidden;
        }
        
        .luxury-container {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }
        
        .luxury-header {
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
        }
        
        .luxury-title {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #b8860b;
            animation: titleGlow 3s infinite alternate;
        }
        
        .luxury-divider {
            width: 100px;
            height: 3px;
            background: linear-gradient(to right, transparent, #b8860b, transparent);
            margin: 0 auto 2rem;
        }
        
        .luxury-content {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            padding: 2.5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(184, 134, 11, 0.2);
            position: relative;
            overflow: hidden;
        }
        
        .luxury-text {
            font-size: 1.1rem;
            line-height: 1.8;
            text-align: justify;
            margin-bottom: 2rem;
            position: relative;
            z-index: 2;
            color: #333;
        }
        
        .luxury-highlight {
            color: #b8860b;
            font-weight: 500;
        }
        
        .luxury-features {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1.5rem;
            margin-top: 2.5rem;
        }
        
        .feature {
            flex: 1;
            min-width: 250px;
            text-align: center;
            padding: 1.5rem;
            background: rgba(255, 250, 240, 0.8);
            border-radius: 10px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid rgba(184, 134, 11, 0.1);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .feature:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }
        
        .feature-icon {
            font-size: 2.5rem;
            color: #b8860b;
            margin-bottom: 1rem;
        }
        
        .feature-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            color: #222;
        }
        
        .feature-text {
            font-size: 0.9rem;
            color: #555;
        }
        
        .decoration {
            position: absolute;
            z-index: 1;
        }
        
        .decoration-1 {
            top: -50px;
            left: -50px;
            width: 200px;
            height: 200px;
            border: 2px solid rgba(184, 134, 11, 0.15);
            border-radius: 50%;
            animation: float 15s infinite ease-in-out;
        }
        
        .decoration-2 {
            bottom: -30px;
            right: -30px;
            width: 150px;
            height: 150px;
            border: 2px solid rgba(184, 134, 11, 0.15);
            border-radius: 50%;
            animation: float 12s infinite ease-in-out reverse;
        }
        
        .decoration-3 {
            top: 50%;
            left: 10%;
            width: 80px;
            height: 80px;
            border: 2px solid rgba(184, 134, 11, 0.1);
            transform: rotate(45deg);
            animation: pulse 8s infinite alternate;
        }
        
        .decoration-4 {
            bottom: 20%;
            right: 15%;
            width: 60px;
            height: 60px;
            border: 2px solid rgba(184, 134, 11, 0.1);
            transform: rotate(30deg);
            animation: pulse 10s infinite alternate;
        }
        
        .explore-btn {
            display: block;
            margin: 2.5rem auto 0;
            padding: 1rem 2.5rem;
            background: linear-gradient(135deg, #b8860b 0%, #daa520 100%);
            color: #fff;
            border: none;
            border-radius: 50px;
            font-family: 'Montserrat', sans-serif;
            font-weight: 500;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(184, 134, 11, 0.3);
        }
        
        .explore-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(184, 134, 11, 0.4);
            letter-spacing: 2px;
        }
        
        /* Animations */
        @keyframes titleGlow {
            0% {
                text-shadow: 2px 2px 4px rgba(184, 134, 11, 0.2);
            }
            100% {
                text-shadow: 2px 2px 15px rgba(184, 134, 11, 0.4);
            }
        }
        
        @keyframes float {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-20px) rotate(5deg);
            }
        }
        
        @keyframes pulse {
            0% {
                opacity: 0.2;
                transform: scale(0.95) rotate(45deg);
            }
            100% {
                opacity: 0.4;
                transform: scale(1.1) rotate(45deg);
            }
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .luxury-title {
                font-size: 2.5rem;
            }
            
            .luxury-content {
                padding: 1.5rem;
            }
            
            .luxury-features {
                flex-direction: column;
            }
            
            .decoration-3, .decoration-4 {
                display: none;
            }
        }
    </style>
</head>
<body>
    <section class="luxury-section">
        <!-- Decorative elements -->
        <div class="decoration decoration-1"></div>
        <div class="decoration decoration-2"></div>
        <div class="decoration decoration-3"></div>
        <div class="decoration decoration-4"></div>
        
        <div class="luxury-container">
            <div class="luxury-header">
                <h2 class="luxury-title">Explore the World in Luxury</h2>
                <div class="luxury-divider"></div>
            </div>
            
            <div class="luxury-content">
                <p class="luxury-text text-black leading-relaxed text-justify">
  Traveling in India is an experience like no other, a journey that takes you through 
  timeless traditions, breathtaking landscapes, and the vibrant spirit of a nation 
  that celebrates diversity at every step. From the snow-covered Himalayas in the 
  north to the golden beaches of Kerala in the south, India offers travelers an 
  extraordinary blend of luxury, adventure, and cultural richness. Wander through 
  the royal palaces of Rajasthan, where every wall whispers stories of valor and 
  grandeur, or lose yourself in the spiritual aura of Varanasi, where the sacred 
  Ganges flows with centuries of devotion. Explore the aromatic tea gardens of 
  Darjeeling, cruise through the mystical backwaters of Kerala, or experience the 
  untouched beauty of the Andaman Islands. India is not just a destination—it is a 
  living, breathing canvas of colors, festivals, cuisines, and hospitality that 
  welcomes every traveler with warmth. Our specially curated tours ensure you 
  travel in comfort, staying in world-class hotels, enjoying guided experiences, and 
  indulging in flavors that define India’s culinary heritage. Whether you dream of 
  trekking in Ladakh’s serene valleys, attending vibrant festivals, or relaxing in 
  luxury resorts surrounded by nature, traveling in India promises memories that 
  last a lifetime. Every journey here is more than sightseeing—it is a celebration 
  of life, culture, and unforgettable moments.
</p>

                
                <div class="luxury-features">
                    <div class="feature">
                        <div class="feature-icon">
                            <i class="fas fa-crown"></i>
                        </div>
                        <h3 class="feature-title">Exclusive Experiences</h3>
                        <p class="feature-text">Curated journeys for the discerning traveler</p>
                    </div>
                    
                    <div class="feature">
                        <div class="feature-icon">
                            <i class="fas fa-globe"></i>
                        </div>
                        <h3 class="feature-title">Global Destinations</h3>
                        <p class="feature-text">Discover the world's most breathtaking locations</p>
                    </div>
                    
                    <div class="feature">
                        <div class="feature-icon">
                            <i class="fas fa-concierge-bell"></i>
                        </div>
                        <h3 class="feature-title">Premium Service</h3>
                        <p class="feature-text">Attention to every detail for your comfort</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>
</html>