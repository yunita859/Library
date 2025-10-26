<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Perpus.id</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f9f5ef; /* warna krem lembut */
    }
  </style>
</head>
<body class="min-h-screen flex flex-col">

  <!-- NAVBAR -->
  <nav class="flex justify-between items-center px-16 py-6 bg-[#f9f5ef] shadow-sm">
    <h1 class="text-2xl font-semibold text-[#4b2e05] tracking-wide">
      Perpus.<span class="text-[#7a4c17]">id</span>
    </h1>
    <div class="space-x-4">
      <a href="{{ route('login') }}" class="border border-[#7a4c17] text-[#7a4c17] px-5 py-2 rounded-full font-medium hover:bg-[#7a4c17] hover:text-[#f9f5ef] transition">
        Login
      </a>
      <a href="{{ route('register') }}" class="bg-[#7a4c17] text-[#f9f5ef] px-5 py-2 rounded-full font-medium hover:bg-[#4b2e05] transition">
        Register
      </a>
    </div>
  </nav>

  <!-- CARD BESAR -->
  <main class="flex justify-center items-center flex-grow px-6 py-16">
    <div class="max-w-6xl w-full bg-white shadow-lg rounded-xl overflow-hidden flex flex-col md:flex-row">
      
      <!-- KIRI -->
      <div class="md:w-1/2 bg-[#4b2e05] text-[#f9e9d0] p-10 flex flex-col justify-center">
        <h2 class="text-4xl font-semibold mb-4">Best Books of the Month</h2>
        <p class="text-base mb-8 leading-relaxed">
          Nikmati berbagai koleksi buku pilihan terbaik bulan ini.  
          Setiap halaman membawa cerita, pengetahuan, dan inspirasi baru.
        </p>
        <button class="bg-[#f9e9d0] text-[#4b2e05] font-semibold px-6 py-3 rounded-lg w-fit hover:bg-[#f4dcb8] transition">
          Learn More
        </button>
      </div>

      <!-- KANAN -->
      <div class="md:w-1/2">
        <img src="storage/bukus/bg.png" alt="Books" class="w-full h-full object-cover">
      </div>
    </div>
  </main>

</body>
</html>






