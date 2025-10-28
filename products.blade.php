<x-layout :title="'Produk'">
  <section class="text-center mb-16">
    <h1 class="text-4xl font-bold text-white mb-3">Katalog Laptop</h1>
    <p class="text-slate-400">Pilih laptop terbaik dari berbagai brand premium dunia.</p>
  </section>

  @php
    $products = [
      [
        'name' => 'ASUS ROG Strix',
        'price' => 24500000,
        'img' => '/image/ROG.jpg',
      ],
      [
        'name' => 'MacBook Air M2',
        'price' => 18500000,
        'img' => '/image/MacBook Air M2.jpg',
      ],
      [
        'name' => 'Acer Nitro 5',
        'price' => 15500000,
        'img' => '/image/Acer Nitro 5.jpg',
      ],
      [
        'name' => 'Dell XPS 15',
        'price' => 23000000,
        'img' => '/image/Dell XPS 15.jpg',
      ],
      [
        'name' => 'MSI Stealth 16',
        'price' => 26500000,
        'img' => '/image/MSI Stealth 16.jpg',
      ],
      [
        'name' => 'HP Omen 17',
        'price' => 24500000,
        'img' => '/image/HP Omen 17.jpg',
      ],
      [
        'name' => 'Lenovo Yoga 9i',
        'price' => 19500000,
        'img' => '/image/Lenovo Yoga 9i.jpg',
      ],
      [
        'name' => 'Razer Blade 14',
        'price' => 29500000,
        'img' => '/image/Razer Blade 14.jpg',
      ],
    ];
  @endphp

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
    @foreach($products as $product)
      <div class="glass rounded-xl overflow-hidden hover:-translate-y-2 transition transform">
        <img src="{{ $product['img'] }}" alt="{{ $product['name'] }}" class="w-full h-52 object-cover hover:scale-105 transition duration-300" />
        <div class="p-5">
          <h3 class="font-semibold text-lg text-white mb-1">{{ $product['name'] }}</h3>
          <p class="text-slate-400 text-sm mb-3">Performa maksimal, desain elegan, dan teknologi terbaru.</p>
          <div class="flex justify-between items-center">
            <span class="font-bold text-brand">Rp{{ number_format($product['price'], 0, ',', '.') }}</span>
            <button class="bg-brand text-dark px-3 py-2 rounded-lg text-sm font-semibold neon-btn transition">
              + Keranjang
            </button>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</x-layout>
