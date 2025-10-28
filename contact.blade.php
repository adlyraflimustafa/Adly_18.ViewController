<x-layout :title="'Kontak Kami'">
  <section class="text-center mb-12">
    <h1 class="text-4xl font-bold text-white mb-2">Hubungi Kami</h1>
    <p class="text-slate-400 max-w-lg mx-auto">Ada pertanyaan atau butuh bantuan? Kirim pesan ke tim kami, kami siap 24 jam!</p>
  </section>

  <div class="glass rounded-2xl p-8 max-w-2xl mx-auto shadow-xl">
    <form class="space-y-5">
      <div>
        <label class="block font-semibold text-brand mb-1">Nama</label>
        <input type="text" class="w-full bg-darker border border-slate-700 rounded-lg px-4 py-2 focus:ring-2 focus:ring-brand focus:outline-none text-slate-200" placeholder="Nama Anda">
      </div>
      <div>
        <label class="block font-semibold text-brand mb-1">Email</label>
        <input type="email" class="w-full bg-darker border border-slate-700 rounded-lg px-4 py-2 focus:ring-2 focus:ring-brand focus:outline-none text-slate-200" placeholder="Email Anda">
      </div>
      <div>
        <label class="block font-semibold text-brand mb-1">Pesan</label>
        <textarea rows="4" class="w-full bg-darker border border-slate-700 rounded-lg px-4 py-2 focus:ring-2 focus:ring-brand focus:outline-none text-slate-200" placeholder="Tulis pesan Anda di sini..."></textarea>
      </div>
      <button class="bg-brand text-dark px-6 py-2 rounded-lg font-semibold hover:scale-105 neon-btn transition">Kirim Pesan</button>
    </form>
  </div>

  <div class="mt-16 grid md:grid-cols-3 gap-8 text-center">
    <div class="glass p-6 rounded-xl hover:-translate-y-1 transition">
      <h4 class="font-semibold text-brand mb-2">Alamat</h4>
      <p class="text-slate-400 text-sm">Jl. Teknologi No. 10, Jakarta</p>
    </div>
    <div class="glass p-6 rounded-xl hover:-translate-y-1 transition">
      <h4 class="font-semibold text-brand mb-2">Email</h4>
      <p class="text-slate-400 text-sm">support@laptopid.com</p>
    </div>
    <div class="glass p-6 rounded-xl hover:-translate-y-1 transition">
      <h4 class="font-semibold text-brand mb-2">Telepon</h4>
      <p class="text-slate-400 text-sm">+62 812 3456 7890</p>
    </div>
  </div>
</x-layout>
