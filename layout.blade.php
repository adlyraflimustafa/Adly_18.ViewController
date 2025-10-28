<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>{{ $title ?? 'LapTopID - Premium Tech Store' }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: '#00E0FF',
            dark: '#0F172A',
            darker: '#0A0F1E',
            light: '#E2E8F0'
          }
        }
      }
    }
  </script>
  <style>
    /* Neon glow hover */
    .neon-btn:hover {
      box-shadow: 0 0 10px #00E0FF, 0 0 20px #00E0FF;
    }
    /* Glass effect */
    .glass {
      background: rgba(15, 23, 42, 0.7);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255,255,255,0.1);
    }
    /* Smooth fade */
    .fade-in {
      animation: fadeIn 1s ease-in-out forwards;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>

<body class="bg-gradient-to-br from-darker to-dark text-light min-h-screen flex flex-col font-sans selection:bg-brand/30">
  <!-- NAVBAR -->
  <header class="fixed top-0 left-0 right-0 z-50 glass">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
      <a href="{{ route('home') }}" class="text-2xl font-extrabold text-brand tracking-wide">LapTop<span class="text-light">ID</span></a>
      <nav class="hidden md:flex gap-8 text-light/80 font-medium">
        <a href="{{ route('home') }}" class="hover:text-brand transition">Home</a>
        <a href="{{ route('products') }}" class="hover:text-brand transition">Produk</a>
        <a href="{{ route('about') }}" class="hover:text-brand transition">Tentang</a>
        <a href="{{ route('contact') }}" class="hover:text-brand transition">Kontak</a>
        <a href="{{ route('cart') }}" class="px-5 py-2 rounded-lg bg-brand text-dark font-semibold neon-btn transition">Keranjang</a>
      </nav>
    </div>
  </header>

  <!-- KONTEN -->
  <main class="flex-1 mt-24 fade-in">
    <div class="max-w-7xl mx-auto px-6 py-6">
      {{ $slot }}
    </div>
  </main>

  <!-- FOOTER -->
<footer class="bg-[#0b0f19] text-slate-400 py-10 border-t border-slate-800 mt-16">
  <div class="container mx-auto px-8 flex flex-col md:flex-row justify-between items-start gap-8">

    <!-- Kolom Kiri -->
    <div>
      <h4 class="text-xl font-bold text-brand mb-3">LapTopID</h4>
      <p class="max-w-sm leading-relaxed">
        Menyediakan laptop gaming & profesional sejak 2020.
        Kualitas tinggi, pengiriman cepat, dan harga terbaik.
      </p>
    </div>

    <!-- Kolom Kanan -->
    <div class="md:text-right">
      <h4 class="text-lg font-semibold mb-3 text-brand">Ikuti Kami</h4>
      <div class="flex md:justify-end gap-4 text-slate-400">
        <a href="#" class="hover:text-brand transition">Instagram</a>
        <a href="#" class="hover:text-brand transition">Facebook</a>
        <a href="#" class="hover:text-brand transition">Twitter</a>
      </div>
    </div>
  </div>

  <!-- Garis bawah -->
  <div class="mt-10 text-center text-slate-500 text-sm border-t border-slate-800 pt-5">
    © 2025 <span class="text-brand font-semibold">LapTopID</span>. All Rights Reserved.
  </div>
</footer>
</body>
</html>
