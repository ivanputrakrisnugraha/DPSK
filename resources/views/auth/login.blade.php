<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

  <!-- Header -->
  <header class="text-white shadow-md" style="background-color: #2994A4;">
  <div class="max-w-7xl mx-auto px-4 py-3 flex justify-center">
    <h1 class="text-lg md:text-xl font-bold uppercase tracking-wide">
      Dana Pensiun Sekolah Kristen
    </h1>
  </div>
</header>
  <!-- Konten utama -->
 <main class="flex-grow flex items-start justify-center mt-6">
  <div class="w-full max-w-md bg-white p-6 rounded-xl shadow-lg border border-gray-300 mt-4">
    <h2 class="text-2xl font-bold text-center mb-6">Login</h2>
    
    @if ($errors->any())
      <div class="bg-red-100 text-red-600 p-3 rounded mb-4 border border-red-300">
        {{ $errors->first() }}
      </div>
    @endif

    <form action="{{ route('login') }}" method="POST" class="space-y-4">
      @csrf
      <!-- User ID -->
      <div class="flex items-center">
        <label for="email" class="w-28 text-sm font-medium">User ID</label>
        <input type="text" name="email" id="email" 
          class="flex-1 border border-gray-400 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-500 bg-gray-50" 
          required>
      </div>

      <!-- Password -->
      <div class="flex items-center">
        <label for="password" class="w-28 text-sm font-medium">Password</label>
        <input type="password" name="password" id="password" 
          class="flex-1 border border-gray-400 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-500 bg-gray-50" 
          required>
      </div>

      <!-- Tombol -->
      <div class="pt-2">
  <button type="submit" 
    class="w-full text-white font-semibold p-2 rounded-lg shadow-md transition duration-200"
    style="background-color: #2994A4;"
    onmouseover="this.style.backgroundColor='#227C8A';"
    onmouseout="this.style.backgroundColor='#2994A4';">
    Login
  </button>
</div>
      </div>
    </form>
  </div>
</main>


</body>
</html>
