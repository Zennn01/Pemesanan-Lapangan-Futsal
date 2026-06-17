<x-layouts.app title="Form Booking">
    <section class="grid gap-6 py-6 lg:grid-cols-[0.8fr_1.2fr]">
        <div class="rounded-3xl border border-emerald-400/20 bg-emerald-400/10 p-6">
            <h1 class="text-2xl font-black text-white">Ringkasan Booking</h1>
            <dl class="mt-5 space-y-3 text-slate-200">
                <div><dt class="text-sm text-slate-400">Tanggal</dt><dd class="font-bold">{{ \Carbon\Carbon::parse($date)->translatedFormat('l, d M Y') }}</dd></div>
                <div><dt class="text-sm text-slate-400">Jam Mulai</dt><dd class="font-bold">{{ $start }}</dd></div>
                <div><dt class="text-sm text-slate-400">Lapangan</dt><dd class="font-bold">{{ $field }}</dd></div>
                <div><dt class="text-sm text-slate-400">Harga</dt><dd class="font-bold">Rp {{ number_format($hourlyPrice, 0, ',', '.') }} / jam</dd></div>
                <div><dt class="text-sm text-slate-400">Status awal</dt><dd class="font-bold text-amber-200">Menunggu Pembayaran</dd></div>
            </dl>
            <p class="mt-5 text-sm text-slate-300">Data ini belum menjadi booking aktif. Jadwal baru terkunci setelah pembayaran berhasil.</p>
        </div>

        <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-2xl font-bold text-white">Form Data Pemesan</h2>

            @if ($errors->any())
                <div class="mt-4 rounded-2xl border border-red-500/40 bg-red-500/10 p-4 text-sm text-red-100">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('bookings.store') }}" class="mt-5 space-y-4">
                @csrf
                <input type="hidden" name="booking_date" value="{{ $date }}">
                <input type="hidden" name="field_name" value="{{ $field }}">
                <input type="hidden" name="start_time" value="{{ $start }}">

                <label class="block">
                    <span class="text-sm font-semibold text-slate-300">Nama Pemesan</span>
                    <input name="customer_name" value="{{ old('customer_name') }}" required class="mt-2 w-full rounded-2xl border border-slate-700 bg-slate-900 px-4 py-3 text-white outline-none focus:border-emerald-300" placeholder="Contoh: Budi Santoso">
                </label>

                <label class="block">
                    <span class="text-sm font-semibold text-slate-300">Nomor WhatsApp</span>
                    <input name="whatsapp_number" value="{{ old('whatsapp_number') }}" required class="mt-2 w-full rounded-2xl border border-slate-700 bg-slate-900 px-4 py-3 text-white outline-none focus:border-emerald-300" placeholder="Contoh: 081234567890">
                </label>

                <label class="block">
                    <span class="text-sm font-semibold text-slate-300">Durasi Booking</span>
                    <select name="duration_hours" required class="mt-2 w-full rounded-2xl border border-slate-700 bg-slate-900 px-4 py-3 text-white outline-none focus:border-emerald-300">
                        @foreach ($durations as $duration)
                            <option value="{{ $duration }}" @selected((int) old('duration_hours', 1) === $duration)>{{ $duration }} jam - Rp {{ number_format($hourlyPrice * $duration, 0, ',', '.') }}</option>
                        @endforeach
                    </select>
                    <p class="mt-2 text-sm text-slate-400">Maksimal 5 jam dan tidak boleh melewati jam operasional atau menabrak slot abu-abu.</p>
                </label>

                <button class="w-full rounded-2xl bg-emerald-400 px-5 py-3 font-black text-slate-950 hover:bg-emerald-300">Lanjut Pembayaran</button>
            </form>
        </div>
    </section>
</x-layouts.app>
