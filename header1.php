<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: #fff;
            overflow-x: hidden;
        }

        .header {
            position: relative;
            height: 100vh;
            overflow: hidden;
        }

        .slider-container {
            position: relative;
            width: 100%;
            height: 100%;
        }

        .slide {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 1.2s ease-in-out;
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .slide.active {
            opacity: 1;
        }

        .slide::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, rgba(10, 10, 22, 0.2), rgba(10, 10, 22, 0.7));
        }

        .slide-content {
            position: relative;
            text-align: center;
            max-width: 800px;
            padding: 0 20px;
            z-index: 1;
            margin-top: 60px;
        }

        .slide-subtitle {
            font-family: 'Poppins', sans-serif;
            font-size: 1.2rem;
            letter-spacing: 4px;
            text-transform: uppercase;
            margin-bottom: 15px;
            color: #ffd700; /* Changed to a brighter gold */
            font-weight: 500; /* Slightly bolder */
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5); /* Added subtle shadow for better readability */
        }

        .slide-title {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.2;
            color: #ffffff; /* Explicitly set to white */
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.6); /* Enhanced shadow for better contrast */
        }

        .slide-description {
            font-size: 1.1rem;
            margin-bottom: 30px;
            line-height: 1.6;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            color: #f0f0f0; /* Lighter gray for better readability */
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5); /* Added subtle shadow */
        }

        .btn-explore {
            display: inline-block;
            padding: 14px 35px;
            background: #d4af37;
            color: #0a0a16;
            text-decoration: none;
            font-weight: 500;
            letter-spacing: 1px;
            border-radius: 30px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            font-size: 0.9rem;
            border: 2px solid #d4af37;
        }

        .btn-explore:hover {
            background: transparent;
            color: #d4af37;
        }

        .navbar {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            padding: 25px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 100;
            background: rgba(10, 10, 22, 0.4);
            backdrop-filter: blur(10px);
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 700;
            color: #d4af37;
            text-decoration: none;
        }

        .logo span {
            color: #fff;
        }

        .nav-links {
            display: flex;
            list-style: none;
        }

        .nav-links li {
            margin: 0 15px;
        }

        .nav-links a {
            color: #fff;
            text-decoration: none;
            font-size: 16px;
            font-weight: 400;
            transition: color 0.3s ease;
        }

        .nav-links a:hover {
            color: #d4af37;
        }

        .auth-buttons {
            display: flex;
            align-items: center;
        }

        .btn-login {
            color: #fff;
            text-decoration: none;
            margin-right: 20px;
            font-weight: 500;
        }

        .btn-signup {
            padding: 10px 25px;
            background: #d4af37;
            color: #0a0a16;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-signup:hover {
            background: #c19d2c;
        }

        .slider-controls {
            position: absolute;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            z-index: 10;
        }

        .slider-dot {
            width: 12px;
            height: 12px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 50%;
            margin: 0 8px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .slider-dot.active {
            background: #d4af37;
            transform: scale(1.3);
        }

        .slider-arrows {
            position: absolute;
            top: 50%;
            width: 100%;
            display: flex;
            justify-content: space-between;
            padding: 0 30px;
            z-index: 10;
            transform: translateY(-50%);
        }

        .arrow {
            color: #fff;
            font-size: 32px;
            cursor: pointer;
            transition: color 0.3s ease;
            background: rgba(0, 0, 0, 0.3);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .arrow:hover {
            color: #d4af37;
            background: rgba(0, 0, 0, 0.5);
        }

        .search-box {
            position: absolute;
            bottom: 100px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            padding: 20px 25px;
            border-radius: 12px;
            width: 80%;
            max-width: 900px;
            z-index: 10;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .search-item {
            flex: 1;
            padding: 0 15px;
        }

        .search-item label {
            display: block;
            font-size: 0.9rem;
            margin-bottom: 8px;
            color: #d4af37;
        }

        .search-item input, .search-item select {
            width: 100%;
            padding: 10px 0;
            background: transparent;
            border: none;
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
            color: #fff;
            font-size: 1rem;
            outline: none;
        }

        .search-item input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .search-btn {
            background: #d4af37;
            color: #0a0a16;
            border: none;
            padding: 12px 25px;
            border-radius: 30px;
            cursor: pointer;
            font-weight: 500;
            transition: background 0.3s ease;
        }

        .search-btn:hover {
            background: #c19d2c;
        }

        @media (max-width: 992px) {
            .search-box {
                flex-wrap: wrap;
                bottom: 120px;
            }
            
            .search-item {
                flex: 0 0 50%;
                margin-bottom: 15px;
            }
            
            .nav-links {
                display: none;
            }
            
            .slide-title {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 576px) {
            .search-item {
                flex: 0 0 100%;
            }
            
            .navbar {
                padding: 20px;
            }
            
            .slide-title {
                font-size: 2rem;
            }
            
            .slide-description {
                font-size: 0.9rem;
            }
            
            .btn-explore {
                padding: 12px 25px;
            }
            
            .search-box {
                bottom: 140px;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <nav class="navbar">
            <a href="index.php" class="logo">Luxury<span>Escapes</span></a>
            <ul class="nav-links">
                 <li><a href="index.php">Home</a></li>
                <li><a href="packages.php">Packages</a></li>
                <li><a href="destination.php">Destinations</a></li>
                <li><a href="festival.php">Festival Tours</a></li>
                <li><a href="blogs.php">Blogs</a></li>
                <li><a href="luxury_hotels.php">Lusury Hotels</a></li>
                <li><a href="luxury_trains.php">Lusury Trains</a></li>
            </ul>
        </nav>

        <div class="slider-container">
            <div class="slide active" style="background-image: url('https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80')">
                <div class="slide-content">
                    <p class="slide-subtitle">Exclusive Getaway</p>
                    <h1 class="slide-title">Discover The Beauty of Maldives</h1>
                    <p class="slide-description">Experience the ultimate luxury in our overwater villas with private pools, personalized butler service, and breathtaking ocean views.</p>
                    <a href="destination.php" class="btn-explore">Explore Now</a>
                </div>
            </div>
            <div class="slide" style="background-image: url('images/Swiss Alps Premium Retreat.jpg')">
                <div class="slide-content">
                    <p class="slide-subtitle">Luxury Adventure</p>
                    <h1 class="slide-title">Swiss Alps Premium Retreat</h1>
                    <p class="slide-description">Indulge in the majestic beauty of the Alps with our exclusive chalets, private ski instructors, and gourmet dining experiences.</p>
                    <a href="#" class="btn-explore">Explore Now</a>
                </div>
            </div>
            <div class="slide" style="background-image: url('images/Bora Bora Luxury Escape1.jpg')">
                <div class="slide-content">
                    <p class="slide-subtitle">Paradise Found</p>
                    <h1 class="slide-title">Bora Bora Luxury Escape</h1>
                    <p class="slide-description">Experience the crystal-clear waters and vibrant marine life from your private overwater bungalow with direct lagoon access.</p>
                    <a href="#" class="btn-explore">Explore Now</a>
                </div>
            </div>
            <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80')">
                <div class="slide-content">
                    <p class="slide-subtitle">Cultural Luxury</p>
                    <h1 class="slide-title">Discover Santorini's Elegance</h1>
                    <p class="slide-description">Enjoy breathtaking caldera views from your private infinity pool, exquisite local cuisine, and personalized wine tasting tours.</p>
                    <a href="" class="btn-explore">Explore Now</a>
                </div>
            </div>
        </div>

        <div class="slider-arrows">
            <div class="arrow prev"><i class="fas fa-chevron-left"></i></div>
            <div class="arrow next"><i class="fas fa-chevron-right"></i></div>
        </div>

        <div class="slider-controls">
            <div class="slider-dot active"></div>
            <div class="slider-dot"></div>
            <div class="slider-dot"></div>
            <div class="slider-dot"></div>
        </div>

       
    </header>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.slide');
            const dots = document.querySelectorAll('.slider-dot');
            const prevArrow = document.querySelector('.arrow.prev');
            const nextArrow = document.querySelector('.arrow.next');
            let currentSlide = 0;
            let slideInterval;

            // Function to show a specific slide
            function showSlide(n) {
                slides.forEach(slide => slide.classList.remove('active'));
                dots.forEach(dot => dot.classList.remove('active'));
                
                currentSlide = (n + slides.length) % slides.length;
                
                slides[currentSlide].classList.add('active');
                dots[currentSlide].classList.add('active');
            }

            // Function to go to next slide
            function nextSlide() {
                showSlide(currentSlide + 1);
            }

            // Start auto-sliding
            function startSlideShow() {
                slideInterval = setInterval(nextSlide, 5000);
            }

            // Stop auto-sliding
            function stopSlideShow() {
                clearInterval(slideInterval);
            }

            // Event listeners for arrows
            nextArrow.addEventListener('click', () => {
                stopSlideShow();
                nextSlide();
                startSlideShow();
            });

            prevArrow.addEventListener('click', () => {
                stopSlideShow();
                showSlide(currentSlide - 1);
                startSlideShow();
            });

            // Event listeners for dots
            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    stopSlideShow();
                    showSlide(index);
                    startSlideShow();
                });
            });

            // Initialize the slider
            startSlideShow();
        });
    </script>
</body>
</html>