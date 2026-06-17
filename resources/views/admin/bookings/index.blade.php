<x-layouts.app title="Dashboard Admin">
    <section class="py-6">
        <h1 class="text-3xl font-black text-white">Dashboard Admin / Kasir</h1>
        <p class="mt-2 text-slate-300">Pantau booking, status pembayaran, dan validasi pelanggan datang.</p>

        <div class="mt-6 grid gap-4 sm:grid-cols-3">
            <div class="rounded-3xl bg-emerald-400 p-5 text-slate-950"><p class="text-sm font-bold">Booking Aktif Hari Ini</p><p class="text-4xl font-black">{{ $activeToday }}</p></div>
            <div class="rounded-3xl bg-amber-300 p-5 text-slate-950"><p class="text-sm font-bold">Menunggu Pembayaran</p><p class="text-4xl font-black">{{ $pendingCount }}</p></div>
            <div class="rounded-3xl bg-red-300 p-5 text-slate-950"><p class="text-sm font-bold">Dibatalkan</p><p class="text-4xl font-black">{{ $cancelledCount }}</p></div>
        </div>

        <div class="mt-8 overflow-hidden rounded-3xl border border-white/10 bg-white/5">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-slate-900 text-slate-300">
                        <tr>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Lapangan</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Jam</th>
                            <th class="px-4 py-3">Durasi</th>
                            <th class="px-4 py-3">Bayar</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @forelse ($bookings as $booking)
                            <tr>
                                <td class="px-4 py-3 font-semibold text-white">{{ $booking->customer_name }}</td>
                                <td class="px-4 py-3">{{ $booking->field_name }}</td>
                                <td class="px-4 py-3">{{ $booking->booking_date->format('d/m/Y') }}</td>
                                <td class="px-4 py-3">{{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }}</td>
                                <td class="px-4 py-3">{{ $booking->duration_hours }} jam</td>
                                <td class="px-4 py-3">{{ $booking->payment_method ?? '-' }}</td>
                                <td class="px-4 py-3"><span class="rounded-full bg-white/10 px-3 py-1 text-xs font-bold">{{ $booking->status }}</span></td>
                                <td class="px-4 py-3"><a class="font-bold text-emerald-300 hover:text-emerald-200" href="{{ route('admin.bookings.show', $booking) }}">Detail</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="px-4 py-8 text-center text-slate-400">Belum ada booking.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</x-layouts.app>
