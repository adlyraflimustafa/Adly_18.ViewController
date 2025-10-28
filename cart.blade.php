<x-layout :title="'Keranjang'">
  <section class="mb-12 text-center">
    <h1 class="text-4xl font-bold text-white mb-3">Keranjang Belanja</h1>
    <p class="text-slate-400">Cek kembali pesanan Anda sebelum melanjutkan pembayaran.</p>
  </section>

  @php
    $cart = [
      [
        'name' => 'MacBook Air M3',
        'price' => 21500000,
        'qty' => 1,
        'img' => '/image/MacBook Air M2.jpg',
      ],
      [
        'name' => 'ASUS ROG Zephyrus',
        'price' => 27500000,
        'qty' => 1,
        'img' => '/image/ROG.jpg',
      ],
    ];
  @endphp

  <div class="glass rounded-2xl p-6 overflow-x-auto shadow-lg shadow-brand/10">
    <table class="w-full text-left border-collapse text-slate-300">
      <thead class="bg-slate-800/80 text-slate-200 uppercase text-sm tracking-wide">
        <tr>
          <th class="p-4 font-semibold">Produk</th>
          <th class="p-4 font-semibold">Harga</th>
          <th class="p-4 font-semibold">Jumlah</th>
          <th class="p-4 font-semibold">Subtotal</th>
          <th class="p-4"></th>
        </tr>
      </thead>
      <tbody>
        @foreach($cart as $item)
        <tr class="border-b border-slate-700 hover:bg-slate-800/70 transition">
          <td class="p-4 flex items-center gap-4">
            <img src="{{ $item['img'] }}" alt="{{ $item['name'] }}" class="w-20 h-20 object-cover rounded-lg shadow-md">
            <span class="text-white font-medium">{{ $item['name'] }}</span>
          </td>
          <td class="p-4">Rp{{ number_format($item['price'], 0, ',', '.') }}</td>
          <td class="p-4">
            <input
              type="number"
              min="1"
              value="{{ $item['qty'] }}"
              class="w-16 bg-slate-900 border border-slate-700 rounded-md text-center text-white focus:ring-2 focus:ring-brand focus:outline-none">
          </td>
          <td class="p-4 text-brand font-semibold">
            Rp{{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}
          </td>
          <td class="p-4">
            <button class="text-red-400 hover:text-red-500 transition font-medium">Hapus</button>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-10 flex flex-col md:flex-row justify-between items-center gap-6">
    <div class="text-lg font-semibold text-white bg-slate-800/60 px-6 py-3 rounded-xl shadow-inner">
      Total:
      <span class="text-brand text-2xl ml-2">
        Rp{{ number_format(array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $cart)), 0, ',', '.') }}
      </span>
    </div>
    <a href="#"
       class="bg-brand text-dark px-8 py-3 rounded-xl font-semibold hover:scale-105 neon-btn transition shadow-lg shadow-brand/20">
       Lanjut ke Pembayaran
    </a>
  </div>
</x-layout>
