<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Simple Homepage with Main</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">

  <!-- Navbar -->
  <nav class="bg-white shadow-md">
    <div class="max-w-6xl mx-auto px-4">
      <div class="flex justify-between items-center h-16">
        <!-- Logo -->
        <div class="text-2xl font-bold text-blue-600">MyWebsite</div>

        <!-- Navigation -->
        <div class="hidden md:flex items-center space-x-4">
          <x-nav-link href="/" :active="request()->is('/')">Home</x-nav-link>
          <x-nav-link href="/jobs" :active="request()->is('jobs')">Jobs</x-nav-link>

          <!-- Create Job Button -->
          <a href="/jobs/create" 
             class="ml-4 bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
            Create Job
          </a>
        </div>
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <main class="container mx-auto px-6 py-12">
    <div class="text-center">
      <h1 class="text-4xl font-bold text-gray-800 mb-4">
        {{ $heading }} 
      </h1>      
    </div>

    {{ $slot }}
  </main>
</body>
</html>
