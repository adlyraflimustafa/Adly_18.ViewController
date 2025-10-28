<x-layout :title="'Beranda'">
  <!-- HERO -->
  <section class="flex flex-col-reverse md:flex-row items-center gap-16 py-16">
    <div class="flex-1 space-y-6">
      <h1 class="text-5xl md:text-6xl font-extrabold leading-tight text-white">
        Laptop Premium <br>
        <span class="text-brand">Untuk Semua Kebutuhan</span>
      </h1>
      <p class="text-lg text-slate-300 max-w-lg">
        Jelajahi performa terbaik dengan desain modern. Cocok untuk gaming, desain, kerja, dan kuliah.
      </p>
      <div class="flex gap-4">
        <a href="{{ route('products') }}" class="bg-brand text-dark px-6 py-3 rounded-lg font-semibold hover:scale-105 neon-btn transition">Belanja Sekarang</a>
        <a href="{{ route('about') }}" class="border border-brand text-brand px-6 py-3 rounded-lg font-semibold hover:bg-brand/10 transition">Tentang Kami</a>
      </div>
    </div>
    <div class="flex-1 relative">
      <div class="absolute -inset-2 bg-brand/20 blur-3xl rounded-full"></div>
      <img src="/image/PREMIUM.png" class="relative z-10 hover:scale-105 transition" />
    </div>
  </section>

  <!-- PRODUK UNGGULAN -->
  <section class="mt-24">
    <h2 class="text-3xl font-bold text-center text-white mb-12">Produk Unggulan</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
      @foreach(['Asus ROG Zephyrus', 'MacBook Pro M3', 'HP Spectre X360', 'Lenovo Legion 7'] as $item)
        <div class="glass rounded-xl overflow-hidden hover:-translate-y-2 transition transform">
          <img src="https://via.placeholder.com/400x250?text={{ urlencode($item) }}" class="w-full" />
          <div class="p-5">
            <h3 class="font-semibold text-lg text-white mb-2">{{ $item }}</h3>
            <p class="text-slate-400 text-sm mb-4">Desain premium & performa tinggi untuk semua kebutuhan.</p>
            <button class="bg-brand text-dark px-4 py-2 rounded-lg w-full font-semibold hover:scale-105 neon-btn transition">Tambah ke Keranjang</button>
          </div>
        </div>
      @endforeach
    </div>
  </section>
</x-layout>
