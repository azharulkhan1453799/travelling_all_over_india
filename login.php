<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TravelX • Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-screen bg-gray-900">

  <!-- Background with Overlay -->
  <div class="h-screen w-full bg-cover bg-center relative" 
       style="background-image: url('images/travel-bg.jpg');">
    <div class="absolute inset-0 bg-black/60"></div>

    <!-- Login Form -->
    <div class="relative flex items-center justify-center h-full">
      <div class="bg-white/90 backdrop-blur-md rounded-2xl shadow-xl w-[90%] max-w-md p-8">

        <!-- Logo / Title -->
        <div class="text-center mb-6">
          <h1 class="text-3xl font-bold text-blue-600">✈️ TravelX</h1>
          <p class="text-gray-600">Welcome back, explore your next journey!</p>
        </div>

        <!-- Form -->
        <form action="login.php" method="POST" class="space-y-5">
          <!-- Email -->
          <div>
            <label for="email" class="block text-gray-700 font-medium">Email</label>
            <input type="email" id="email" name="email" required 
              class="w-full mt-2 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" 
              placeholder="Enter your email">
          </div>

          <!-- Password -->
          <div>
            <label for="password" class="block text-gray-700 font-medium">Password</label>
            <input type="password" id="password" name="password" required 
              class="w-full mt-2 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" 
              placeholder="Enter your password">
          </div>

          <!-- Remember + Forgot -->
          <div class="flex items-center justify-between text-sm text-gray-600">
            <label class="flex items-center space-x-2">
              <input type="checkbox" class="w-4 h-4 rounded text-blue-600 focus:ring-0">
              <span>Remember me</span>
            </label>
            <a href="forgot_password.php" class="hover:text-blue-600">Forgot Password?</a>
          </div>

          <!-- Button -->
          <button type="submit" 
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg shadow-md transition">
            Login
          </button>
        </form>

        <!-- Divider -->
        <div class="flex items-center my-6">
          <div class="flex-grow border-t border-gray-300"></div>
          <span class="px-3 text-gray-500 text-sm">OR</span>
          <div class="flex-grow border-t border-gray-300"></div>
        </div>

        <!-- Social Login -->
        <div class="flex justify-center space-x-4">
          <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg shadow-md">
            Google
          </button>
          <button class="bg-blue-700 hover:bg-blue-800 text-white px-4 py-2 rounded-lg shadow-md">
            Facebook
          </button>
        </div>

        <!-- Signup -->
        <p class="text-center text-gray-600 mt-6">
          Don’t have an account? 
          <a href="signup.php" class="text-blue-600 hover:underline font-medium">Sign Up</a>
        </p>
      </div>
    </div>
  </div>
</body>
</html>



<!-- Navbar -->
<nav class="absolute top-0 left-0 w-full z-30 bg-black/50 backdrop-blur-md"> 
  <div class="max-w-7xl mx-auto px-8 py-4 flex justify-between items-center">

    <!-- Logo -->
    <a href="index.php" class="text-2xl font-bold text-yellow-400 tracking-wide">
      ✈️ TravelX
    </a>

    <!-- Desktop Menu -->
    <ul class="hidden md:flex space-x-8 text-white font-medium">
      <li><a href="index.php" class="hover:text-yellow-400 transition">Home</a></li>
      <li><a href="about_us.php" class="hover:text-yellow-400 transition">About</a></li>
      <li><a href="destinations.php" class="hover:text-yellow-400 transition">Destinations</a></li>
      <li><a href="contact_us.php" class="hover:text-yellow-400 transition">Contact</a></li>
      <li>
        <button onclick="openModal('loginModal')" 
          class="px-4 py-1 rounded-full border border-yellow-400 hover:bg-yellow-400 hover:text-black transition">
          Login
        </button>
      </li>
      <li>
        <button onclick="openModal('signupModal')" 
          class="px-4 py-1 rounded-full bg-yellow-400 text-black hover:bg-yellow-300 transition">
          Sign Up
        </button>
      </li>
    </ul>

    <!-- Mobile Menu Button -->
    <button id="menu-btn" class="md:hidden text-white text-2xl focus:outline-none">☰</button>
  </div>

  <!-- Mobile Menu -->
  <div id="mobile-menu" class="hidden md:hidden bg-black/90 text-white px-8 py-4 space-y-4">
    <a href="index.php" class="block hover:text-yellow-400">Home</a>
    <a href="about_us.php" class="block hover:text-yellow-400">About</a>
    <a href="destinations.php" class="block hover:text-yellow-400">Destinations</a>
    <a href="contact_us.php" class="block hover:text-yellow-400">Contact</a>
    <button onclick="openModal('loginModal')" class="block w-full text-left hover:text-yellow-400">Login</button>
    <button onclick="openModal('signupModal')" class="block w-full text-left hover:text-yellow-400">Sign Up</button>
  </div>
</nav>

<!-- Login Modal -->
<div id="loginModal" class="hidden fixed inset-0 z-50 bg-black/70 flex items-center justify-center">
  <div class="bg-white rounded-2xl w-[90%] max-w-md p-6 relative">
    <button onclick="closeModal('loginModal')" class="absolute top-3 right-3 text-gray-600 text-xl">✕</button>
    <h2 class="text-2xl font-bold text-center text-blue-600 mb-4">Login</h2>
    <form class="space-y-4">
      <input type="email" placeholder="Email" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
      <input type="password" placeholder="Password" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
      <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg">Login</button>
    </form>
    <p class="text-sm text-center mt-4 text-gray-600">Don’t have an account? 
      <button onclick="switchModal('loginModal','signupModal')" class="text-blue-600 hover:underline">Sign Up</button>
    </p>
  </div>
</div>

<!-- Signup Modal -->
<div id="signupModal" class="hidden fixed inset-0 z-50 bg-black/70 flex items-center justify-center">
  <div class="bg-white rounded-2xl w-[90%] max-w-md p-6 relative">
    <button onclick="closeModal('signupModal')" class="absolute top-3 right-3 text-gray-600 text-xl">✕</button>
    <h2 class="text-2xl font-bold text-center text-blue-600 mb-4">Sign Up</h2>
    <form class="space-y-4">
      <input type="text" placeholder="Full Name" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
      <input type="email" placeholder="Email" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
      <input type="password" placeholder="Password" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
      <input type="password" placeholder="Confirm Password" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
      <button type="submit" class="w-full bg-yellow-500 hover:bg-yellow-600 text-black py-2 rounded-lg">Sign Up</button>
    </form>
    <p class="text-sm text-center mt-4 text-gray-600">Already have an account? 
      <button onclick="switchModal('signupModal','loginModal')" class="text-blue-600 hover:underline">Login</button>
    </p>
  </div>
</div>

<script>
  // Mobile menu toggle
  const menuBtn = document.getElementById("menu-btn");
  const mobileMenu = document.getElementById("mobile-menu");
  menuBtn.addEventListener("click", () => {
    mobileMenu.classList.toggle("hidden");
  });

  // Modal functions
  function openModal(id) {
    document.getElementById(id).classList.remove("hidden");
  }
  function closeModal(id) {
    document.getElementById(id).classList.add("hidden");
  }
  function switchModal(closeId, openId) {
    closeModal(closeId);
    openModal(openId);
  }
</script>

