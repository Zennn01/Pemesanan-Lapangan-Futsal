<x-layouts.app title="Detail Booking Admin">
    <section class="mx-auto max-w-3xl py-6">
        <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
            <h1 class="text-3xl font-black text-white">Detail Booking</h1>
            <p class="mt-2 text-slate-300">Cek bukti booking / QR konsep dan ubah status jika perlu.</p>

            <dl class="mt-6 grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl bg-slate-900/80 p-4"><dt class="text-sm text-slate-400">Kode</dt><dd class="font-black text-emerald-300">{{ $booking->booking_code }}</dd></div>
                <div class="rounded-2xl bg-slate-900/80 p-4"><dt class="text-sm text-slate-400">Status</dt><dd class="font-black text-white">{{ $booking->status }}</dd></div>
                <div class="rounded-2xl bg-slate-900/80 p-4"><dt class="text-sm text-slate-400">Nama</dt><dd class="font-bold text-white">{{ $booking->customer_name }}</dd></div>
                <div class="rounded-2xl bg-slate-900/80 p-4"><dt class="text-sm text-slate-400">WhatsApp</dt><dd class="font-bold text-white">{{ $booking->whatsapp_number }}</dd></div>
                <div class="rounded-2xl bg-slate-900/80 p-4"><dt class="text-sm text-slate-400">Lapangan</dt><dd class="font-bold text-white">{{ $booking->field_name }}</dd></div>
                <div class="rounded-2xl bg-slate-900/80 p-4"><dt class="text-sm text-slate-400">Tanggal & Jam</dt><dd class="font-bold text-white">{{ $booking->booking_date->format('d/m/Y') }}, {{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }}</dd></div>
                <div class="rounded-2xl bg-slate-900/80 p-4"><dt class="text-sm text-slate-400">Durasi</dt><dd class="font-bold text-white">{{ $booking->duration_hours }} jam</dd></div>
            </dl>

            <div class="mt-6 flex flex-wrap gap-3">
                @if ($booking->isPaid())
                    <a href="{{ route('bookings.receipt', $booking) }}" class="rounded-2xl bg-emerald-400 px-5 py-3 font-black text-slate-950 hover:bg-emerald-300">Lihat Bukti Booking</a>
                @endif
                <form method="POST" action="{{ route('admin.bookings.finish', $booking) }}">
                    @csrf
                    @method('PATCH')
                    <button class="rounded-2xl border border-emerald-400/40 px-5 py-3 font-bold text-emerald-200 hover:bg-emerald-400 hover:text-slate-950">Tandai Selesai</button>
                </form>
                <form method="POST" action="{{ route('admin.bookings.cancel', $booking) }}">
                    @csrf
                    @method('PATCH')
                    <button class="rounded-2xl border border-red-400/40 px-5 py-3 font-bold text-red-200 hover:bg-red-400 hover:text-slate-950">Batalkan</button>
                </form>
            </div>
        </div>
    </section>
</x-layouts.app>
