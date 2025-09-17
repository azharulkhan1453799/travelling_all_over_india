<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <link rel="stylesheet" href="style.css">
  <script defer src="app.js"></script>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* small extra for image overlay text */
    .post-image {
      min-height: 220px;
    }
    @media (min-width: 768px) {
      .post-image { min-height: 260px; }
    }
    .title-clamp {
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    .excerpt-clamp {
      display: -webkit-box;
      -webkit-line-clamp: 4;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
  </style>
</head>
<?php
include'header1.php';
?>
<body class="antialiased bg-gray-50 text-gray-800">

  <!-- Blog grid -->
  <main class="max-w-7xl mx-auto px-6 pb-20">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

      <!-- Post 1 -->
      <article class="bg-white rounded-xl shadow-sm overflow-hidden">
        <a href="blogpost1.php" class="block group">
          <div class="post-image bg-cover bg-center relative" style="background-image: url('images/Panj Takht Sahib.jpg')">
            <div class="absolute inset-0 bg-gradient-to-t from-black/50"></div>
            <div class="absolute left-6 bottom-6">
              <span class="inline-block bg-yellow-400 text-black px-3 py-1 rounded-full text-xs font-semibold">Guide</span>
            </div>
          </div>

          <div class="p-6">
            <h2 class="text-2xl font-bold mb-3 title-clamp group-hover:text-yellow-500 transition">
              Panj Takht Sahib – Complete Guide for Sikh Pilgrimage
            </h2>

            <div class="text-sm text-gray-400 mb-4">
              <span>September 5, 2025</span> <span class="mx-2">/</span> <span>No Comments</span>
            </div>

            <p class="text-gray-600 excerpt-clamp mb-5">
              The Panj Takht Sahib, meaning “Five Thrones” of Sikhism, are the five supreme spiritual seats that embody the authority of…
            </p>

            <a href="blogpost1.php" class="text-sm font-medium text-violet-600 hover:text-violet-800">Read More →</a>
          </div>
        </a>
      </article>

      <!-- Post 2 -->
      <article class="bg-white rounded-xl shadow-sm overflow-hidden">
        <a href="blogpost2.php" class="block group">
          <div class="post-image bg-cover bg-center relative" style="background-image: url('images/Dubai.jpg')">
            <div class="absolute inset-0 bg-gradient-to-t from-black/50"></div>
            <div class="absolute left-6 bottom-6">
              <span class="inline-block bg-yellow-400 text-black px-3 py-1 rounded-full text-xs font-semibold">Package</span>
            </div>
          </div>

          <div class="p-6">
            <h2 class="text-2xl font-bold mb-3 title-clamp group-hover:text-yellow-500 transition">
              Golden Triangle Tour Packages from Dubai – Your Complete Travel Guide
            </h2>

            <div class="text-sm text-gray-400 mb-4">
              <span>September 2, 2025</span> <span class="mx-2">/</span> <span>1 Comment</span>
            </div>

            <p class="text-gray-600 excerpt-clamp mb-5">
              If you are planning an unforgettable journey to India from Dubai, the Golden Triangle Tour is the perfect starting point. Explore Delhi, Agra and Jaipur…
            </p>

            <a href="blogpost2.php" class="text-sm font-medium text-violet-600 hover:text-violet-800">Read More →</a>
          </div>
        </a>
      </article>

      <!-- Post 3 -->
      <article class="bg-white rounded-xl shadow-sm overflow-hidden">
        <a href="post3.php" class="block group">
          <div class="post-image bg-cover bg-center relative" style="background-image: url('images/ladakh.png')">
            <div class="absolute inset-0 bg-gradient-to-t from-black/50"></div>
            <div class="absolute left-6 bottom-6">
              <span class="inline-block bg-yellow-400 text-black px-3 py-1 rounded-full text-xs font-semibold">Adventure</span>
            </div>
          </div>

          <div class="p-6">
            <h2 class="text-2xl font-bold mb-3 title-clamp group-hover:text-yellow-500 transition">
              The Ultimate Guide to Planning Your Ladakh Adventure
            </h2>

            <div class="text-sm text-gray-400 mb-4">
              <span>September 1, 2025</span> <span class="mx-2">/</span> <span>1 Comment</span>
            </div>

            <p class="text-gray-600 excerpt-clamp mb-5">
              Ladakh, the land of high passes, is a dream destination for many travelers. Its stunning landscapes, rich culture, and adventure…
            </p>

            <a href="post3.php" class="text-sm font-medium text-violet-600 hover:text-violet-800">Read More →</a>
          </div>
        </a>
      </article>



      <article class="bg-white rounded-xl shadow-sm overflow-hidden">
        <a href="post3.php" class="block group">
          <div class="post-image bg-cover bg-center relative" style="background-image: url('images/Things to Do in India.png')">
            <div class="absolute inset-0 bg-gradient-to-t from-black/50"></div>
            <div class="absolute left-6 bottom-6">
              <span class="inline-block bg-yellow-400 text-black px-3 py-1 rounded-full text-xs font-semibold">Adventure</span>
            </div>
          </div>

          <div class="p-6">
            <h2 class="text-2xl font-bold mb-3 title-clamp group-hover:text-yellow-500 transition">
             Things to Do in India – Top Travel Experiences & Activities
            </h2>

            <div class="text-sm text-gray-400 mb-4">
              <span>September 1, 2025</span> <span class="mx-2">/</span> <span>1 Comment</span>
            </div>

            <p class="text-gray-600 excerpt-clamp mb-5">
            In this guide, we’ll walk you through the best things to do in India whether you’re an adventurer, a culture...
            </p>

            <a href="post3.php" class="text-sm font-medium text-violet-600 hover:text-violet-800">Read More →</a>
          </div>
        </a>
      </article>


       <article class="bg-white rounded-xl shadow-sm overflow-hidden">
        <a href="post3.php" class="block group">
          <div class="post-image bg-cover bg-center relative" style="background-image: url('images/Ziro Valley.jpg')">
            <div class="absolute inset-0 bg-gradient-to-t from-black/50"></div>
            <div class="absolute left-6 bottom-6">
              <span class="inline-block bg-yellow-400 text-black px-3 py-1 rounded-full text-xs font-semibold">Adventure</span>
            </div>
          </div>

          <div class="p-6">
            <h2 class="text-2xl font-bold mb-3 title-clamp group-hover:text-yellow-500 transition">
            Ziro Valley Travel Guide – How to Plan Your Trip for the Festival
            </h2>

            <div class="text-sm text-gray-400 mb-4">
              <span>September 1, 2025</span> <span class="mx-2">/</span> <span>1 Comment</span>
            </div>

            <p class="text-gray-600 excerpt-clamp mb-5">
            Tucked away in the lush green hills of Arunachal Pradesh, Ziro Valley is one of the most stunning destinations in...
            </p>

            <a href="post3.php" class="text-sm font-medium text-violet-600 hover:text-violet-800">Read More →</a>
          </div>
        </a>
      </article>

    <article class="bg-white rounded-xl shadow-sm overflow-hidden">
        <a href="post3.php" class="block group">
          <div class="post-image bg-cover bg-center relative" style="background-image: url('images/bodhgaya.png')">
            <div class="absolute inset-0 bg-gradient-to-t from-black/50"></div>
            <div class="absolute left-6 bottom-6">
              <span class="inline-block bg-yellow-400 text-black px-3 py-1 rounded-full text-xs font-semibold">Adventure</span>
            </div>
          </div>

          <div class="p-6">
            <h2 class="text-2xl font-bold mb-3 title-clamp group-hover:text-yellow-500 transition">
            Bodh Gaya Pilgrimage – Where Buddha Attained Enlightenment | India Buddhist Tour

            </h2>

            <div class="text-sm text-gray-400 mb-4">
              <span>September 1, 2025</span> <span class="mx-2">/</span> <span>1 Comment</span>
            </div>

            <p class="text-gray-600 excerpt-clamp mb-5">
                            Bodh Gaya, in the Indian state of Bihar, is not just a destination — it is the heart of Buddhist...

            </p>

            <a href="post3.php" class="text-sm font-medium text-violet-600 hover:text-violet-800">Read More →</a>
          </div>
        </a>
      </article>



      

    </div>

    

    <!-- pagination (optional) -->
   <!-- <div class="mt-12 flex justify-center">
      <nav class="inline-flex items-center space-x-2">
        <a href="#" class="px-4 py-2 rounded-md bg-white shadow text-gray-700 hover:bg-yellow-50">Prev</a>
        <a href="#" class="px-4 py-2 rounded-md bg-yellow-400 text-black font-semibold">1</a>
        <a href="#" class="px-4 py-2 rounded-md bg-white shadow text-gray-700 hover:bg-yellow-50">2</a>
        <a href="#" class="px-4 py-2 rounded-md bg-white shadow text-gray-700 hover:bg-yellow-50">Next</a>
      </nav>
    </div> -->
  </main>

  <!-- Footer -->
  <?php
include'footer.php';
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
    document.getElementById('yr').textContent = new Date().getFullYear();
  </script>
</body>
</html>
