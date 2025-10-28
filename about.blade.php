<x-layout :title="'Tentang Kami'">
  <section class="text-center mb-16">
    <h1 class="text-4xl font-bold text-white mb-4">Tentang <span class="text-brand">LapTopID</span></h1>
    <p class="text-slate-400 max-w-2xl mx-auto">Kami menghadirkan pengalaman belanja laptop premium dengan pelayanan cepat dan produk bergaransi resmi sejak 2020.</p>
  </section>

  <section class="grid md:grid-cols-2 gap-12 items-center">
    <div class="relative">
      <div class="absolute -inset-4 bg-brand/10 blur-3xl rounded-3xl"></div>
      <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=800" class="rounded-2xl shadow-2xl relative z-10 hover:scale-105 transition" />
    </div>
    <div class="space-y-5 text-slate-300">
      <h2 class="text-3xl font-bold text-white">Visi & Misi Kami</h2>
      <p class="leading-relaxed">Kami berkomitmen untuk memberikan produk terbaik, layanan profesional, dan pengalaman belanja yang menyenangkan untuk pelanggan di seluruh Indonesia.</p>
      <ul class="list-disc ml-5 space-y-1 text-slate-400">
        <li>Laptop original bergaransi resmi</li>
        <li>Harga kompetitif dengan promo rutin</li>
        <li>Layanan pelanggan 24 jam</li>
      </ul>
    </div>
  </section>

  <section class="mt-20 text-center">
    <h3 class="text-2xl font-semibold text-white mb-6">Tim Kami</h3>
    <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-8">
      @foreach(['Adly', 'Wira', 'Chosi', 'Jifran'] as $person)
        <div class="glass rounded-xl p-6 hover:-translate-y-2 transition">
          <img src="https://via.placeholder.com/150x150?text={{ urlencode($person) }}" class="mx-auto rounded-full mb-4">
          <h4 class="font-semibold text-white">{{ $person }}</h4>
          <p class="text-slate-400 text-sm">Customer Support</p>
        </div>
      @endforeach
    </div>
  </section>
</x-layout>
