<footer class="bg-gray-900 text-gray-300 relative"> 
  <!-- Background overlay with travel image -->
  <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1920&q=80')] bg-cover bg-center opacity-20"></div>
  
  <div class="relative container mx-auto px-6 py-12 grid grid-cols-1 md:grid-cols-3 gap-10">

    <!-- About Section -->
    <div>
      <h2 class="text-xl font-bold text-yellow-400 mb-4">🌍 Incredible India</h2>
      <p class="text-sm leading-relaxed mb-3">
        Discover the beauty, culture, and heritage of India. Explore top destinations, hotels, 
        and iconic landmarks for your next adventure.
      </p>
      <a href="about_us.php" 
         class="inline-block px-4 py-1 mt-2 text-sm rounded-full border border-yellow-400 text-yellow-400 hover:bg-yellow-400 hover:text-black transition">
        Read More →
      </a>
    </div>

    <!-- Contact Section -->
    <div>
      <h3 class="text-lg font-semibold text-yellow-400 mb-4">Contact Us</h3>
      <p>Email: hello@example.com</p>
      <p>Phone: +91 12345 67890</p>
      <p>Address: India</p>
      <a href="contact_us.php" 
         class="inline-block px-4 py-1 mt-3 text-sm rounded-full border border-yellow-400 text-yellow-400 hover:bg-yellow-400 hover:text-black transition">
        Read More →
      </a>
    </div>

    <!-- About Us Section -->
    <div>
      <h3 class="text-lg font-semibold text-yellow-400 mb-4">About Us</h3>
      <p class="text-sm leading-relaxed mb-3">
        We are passionate about making your journey memorable. With curated destinations and 
        travel guides, we bring the best experiences of India to travelers across the globe.
      </p>
      <a href="about_us.php" 
         class="inline-block px-4 py-1 mt-2 text-sm rounded-full border border-yellow-400 text-yellow-400 hover:bg-yellow-400 hover:text-black transition">
        Read More →
      </a>
    </div>
  </div>

  <!-- Copyright -->
  <div class="border-t border-gray-700 text-center py-4 text-sm text-gray-400 relative">
    © <?php echo date('Y'); ?> Incredible India. All Rights Reserved.
  </div>
</footer>
