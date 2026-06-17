<x-layouts.app title="Pembayaran Booking">
    <section class="grid gap-6 py-6 lg:grid-cols-[0.9fr_1.1fr]">
        <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
            <h1 class="text-3xl font-black text-white">Pembayaran</h1>
            <p class="mt-2 text-slate-300">Booking belum aktif sebelum pembayaran berhasil.</p>

            <dl class="mt-6 space-y-3 text-slate-200">
                <div><dt class="text-sm text-slate-400">Kode Booking</dt><dd class="font-bold">{{ $booking->booking_code }}</dd></div>
                <div><dt class="text-sm text-slate-400">Nama</dt><dd class="font-bold">{{ $booking->customer_name }}</dd></div>
                <div><dt class="text-sm text-slate-400">Lapangan</dt><dd class="font-bold">{{ $booking->field_name }}</dd></div>
                <div><dt class="text-sm text-slate-400">Tanggal & Jam</dt><dd class="font-bold">{{ $booking->booking_date->translatedFormat('d M Y') }}, {{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }}</dd></div>
                <div><dt class="text-sm text-slate-400">Durasi</dt><dd class="font-bold">{{ $booking->duration_hours }} jam</dd></div>
                <div><dt class="text-sm text-slate-400">Status</dt><dd class="font-bold text-amber-200">{{ $booking->status }}</dd></div>
                <div><dt class="text-sm text-slate-400">Total</dt><dd class="text-3xl font-black text-emerald-300">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</dd></div>
            </dl>
        </div>

        <div class="rounded-3xl border border-emerald-400/20 bg-emerald-400/10 p-6">
            <h2 class="text-2xl font-bold text-white">Pilih Metode Pembayaran</h2>
            <form method="POST" action="{{ route('payments.store', $booking) }}" class="mt-5 space-y-4">
                @csrf
                @foreach ($methods as $method)
                    <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-white/10 bg-slate-900/80 p-4 hover:border-emerald-300">
                        <input type="radio" name="payment_method" value="{{ $method }}" class="h-4 w-4" @checked($loop->first)>
                        <span class="font-semibold text-white">{{ $method }}</span>
                    </label>
                @endforeach
                @error('payment_method')
                    <p class="text-sm text-red-200">{{ $message }}</p>
                @enderror

                @if ($booking->status === \App\Models\Booking::STATUS_MENUNGGU_PEMBAYARAN)
                    <button class="w-full rounded-2xl bg-emerald-400 px-5 py-3 font-black text-slate-950 hover:bg-emerald-300">Bayar & Aktifkan Booking</button>
                @else
                    <a href="{{ route('bookings.receipt', $booking) }}" class="block rounded-2xl bg-emerald-400 px-5 py-3 text-center font-black text-slate-950 hover:bg-emerald-300">Lihat Bukti Booking</a>
                @endif
            </form>
        </div>
    </section>
</x-layouts.app>
