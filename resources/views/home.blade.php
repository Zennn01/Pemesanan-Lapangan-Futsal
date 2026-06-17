<x-layouts.app title="Arena Futsal - Booking Lapangan">
    <section class="grid gap-8 py-10 lg:grid-cols-[1.2fr_0.8fr] lg:items-center">
        <div>
            <p class="mb-3 inline-flex rounded-full border border-emerald-400/30 bg-emerald-400/10 px-4 py-2 text-sm text-emerald-200">Booking online atau scan QR di lokasi</p>
            <h1 class="text-4xl font-black tracking-tight text-white sm:text-6xl">Booking lapangan futsal lebih mudah dan rapi.</h1>
            <p class="mt-5 max-w-2xl text-lg leading-8 text-slate-300">Lihat jadwal kosong 3 hari ke depan, pilih jam main, isi data pemesan, lalu lanjut ke proses pembayaran pada tahap berikutnya.</p>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('schedule.index') }}" class="rounded-2xl bg-emerald-400 px-5 py-3 font-bold text-slate-950 shadow-lg shadow-emerald-500/20 hover:bg-emerald-300">Lihat Jadwal</a>
                <a href="https://wa.me/6281234567890" class="rounded-2xl border border-slate-700 px-5 py-3 font-semibold text-white hover:border-emerald-300">WhatsApp Admin</a>
                <a href="https://instagram.com" class="rounded-2xl border border-slate-700 px-5 py-3 font-semibold text-white hover:border-emerald-300">Instagram</a>
                <a href="https://maps.google.com" class="rounded-2xl border border-slate-700 px-5 py-3 font-semibold text-white hover:border-emerald-300">Lokasi</a>
            </div>
        </div>

        <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-black/30">
            <h2 class="text-xl font-bold text-white">Fasilitas & Harga</h2>
            <div class="mt-5 space-y-4 text-slate-300">
                <div class="rounded-2xl bg-slate-900/80 p-4"><strong class="text-white">Lapangan A & B</strong><br>Rumput sintetis, lampu terang, area tunggu.</div>
                <div class="rounded-2xl bg-slate-900/80 p-4"><strong class="text-white">Harga mulai</strong><br>Rp 120.000 / jam.</div>
                <div class="rounded-2xl bg-slate-900/80 p-4"><strong class="text-white">Jam operasional</strong><br>08.00 - 21.00.</div>
            </div>
        </div>
    </section>
</x-layouts.app>
