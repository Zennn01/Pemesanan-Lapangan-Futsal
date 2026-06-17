<x-layouts.app title="Bukti Booking">
    <section class="mx-auto max-w-3xl py-6">
        <div class="rounded-3xl border border-emerald-400/30 bg-white/5 p-6 shadow-2xl shadow-black/30">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <p class="text-sm font-bold uppercase tracking-widest text-emerald-300">Booking Berhasil</p>
                    <h1 class="mt-2 text-3xl font-black text-white">Bukti Booking</h1>
                    <p class="mt-2 text-slate-300">Tunjukkan bukti ini ke penjaga lapangan saat datang.</p>
                </div>
                <div class="rounded-2xl bg-white p-4 text-center text-slate-950">
                    <div class="grid h-28 w-28 place-items-center rounded-xl border-4 border-slate-950 font-black leading-tight">QR<br>{{ substr($booking->booking_code, -4) }}</div>
                </div>
            </div>

            <dl class="mt-8 grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl bg-slate-900/80 p-4"><dt class="text-sm text-slate-400">Kode</dt><dd class="font-black text-emerald-300">{{ $booking->booking_code }}</dd></div>
                <div class="rounded-2xl bg-slate-900/80 p-4"><dt class="text-sm text-slate-400">Status</dt><dd class="font-black text-white">{{ $booking->status }}</dd></div>
                <div class="rounded-2xl bg-slate-900/80 p-4"><dt class="text-sm text-slate-400">Nama</dt><dd class="font-bold text-white">{{ $booking->customer_name }}</dd></div>
                <div class="rounded-2xl bg-slate-900/80 p-4"><dt class="text-sm text-slate-400">WhatsApp</dt><dd class="font-bold text-white">{{ $booking->whatsapp_number }}</dd></div>
                <div class="rounded-2xl bg-slate-900/80 p-4"><dt class="text-sm text-slate-400">Lapangan</dt><dd class="font-bold text-white">{{ $booking->field_name }}</dd></div>
                <div class="rounded-2xl bg-slate-900/80 p-4"><dt class="text-sm text-slate-400">Tanggal & Jam</dt><dd class="font-bold text-white">{{ $booking->booking_date->translatedFormat('d M Y') }}, {{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }}</dd></div>
                <div class="rounded-2xl bg-slate-900/80 p-4"><dt class="text-sm text-slate-400">Durasi</dt><dd class="font-bold text-white">{{ $booking->duration_hours }} jam</dd></div>
            </dl>
        </div>
    </section>
</x-layouts.app>
