<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TravelX • Sign Up</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-screen bg-gray-900">

  <!-- Background with Overlay -->
  <div class="h-screen w-full bg-cover bg-center relative" 
       style="background-image: url('images/travel-bg.jpg');">
    <div class="absolute inset-0 bg-black/60"></div>

    <!-- Signup Form -->
    <div class="relative flex items-center justify-center h-full">
      <div class="bg-white/90 backdrop-blur-md rounded-2xl shadow-xl w-[90%] max-w-md p-8">

        <!-- Logo / Title -->
        <div class="text-center mb-6">
          <h1 class="text-3xl font-bold text-blue-600">✈️ TravelX</h1>
          <p class="text-gray-600">Create your account & start exploring!</p>
        </div>

        <!-- Form -->
        <form action="signup.php" method="POST" class="space-y-5">
          
          <!-- Name -->
          <div>
            <label for="name" class="block text-gray-700 font-medium">Full Name</label>
            <input type="text" id="name" name="name" required 
              class="w-full mt-2 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" 
              placeholder="Enter your name">
          </div>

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

          <!-- Confirm Password -->
          <div>
            <label for="confirm_password" class="block text-gray-700 font-medium">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" required 
              class="w-full mt-2 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" 
              placeholder="Re-enter your password">
          </div>

          <!-- Button -->
          <button type="submit" 
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg shadow-md transition">
            Sign Up
          </button>
        </form>

        <!-- Divider -->
        <div class="flex items-center my-6">
          <div class="flex-grow border-t border-gray-300"></div>
          <span class="px-3 text-gray-500 text-sm">OR</span>
          <div class="flex-grow border-t border-gray-300"></div>
        </div>

        <!-- Social Signup -->
        <div class="flex justify-center space-x-4">
          <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg shadow-md">
            Google
          </button>
          <button class="bg-blue-700 hover:bg-blue-800 text-white px-4 py-2 rounded-lg shadow-md">
            Facebook
          </button>
        </div>

        <!-- Already have account -->
        <p class="text-center text-gray-600 mt-6">
          Already have an account? 
          <a href="login.php" class="text-blue-600 hover:underline font-medium">Login</a>
        </p>
      </div>
    </div>
  </div>
</body>
</html>
