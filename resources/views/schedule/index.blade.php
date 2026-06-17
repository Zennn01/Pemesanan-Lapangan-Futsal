<x-layouts.app title="Jadwal Lapangan">
    <section class="py-6">
        <h1 class="text-3xl font-black text-white">Jadwal Lapangan</h1>
        <p class="mt-2 text-slate-300">Pilih slot kosong untuk 3 hari ke depan. Slot abu-abu sudah dibooking aktif dan tidak bisa dipilih.</p>

        <div class="mt-6 flex flex-wrap gap-3">
            @foreach ($allowedDates as $date => $label)
                <a href="{{ route('schedule.index', ['date' => $date]) }}" class="rounded-2xl px-4 py-3 text-sm font-bold {{ $selectedDate === $date ? 'bg-emerald-400 text-slate-950' : 'bg-white/10 text-slate-200 hover:bg-white/15' }}">
                    {{ $label }}<br><span class="text-xs font-medium opacity-80">{{ \Carbon\Carbon::parse($date)->translatedFormat('d M Y') }}</span>
                </a>
            @endforeach
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-2">
            @foreach ($fields as $field)
                <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
                    <h2 class="text-xl font-bold text-white">{{ $field }}</h2>
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        @foreach ($slots as $slot)
                            @php($isBooked = $bookedSlots->has($field.'|'.$slot['start']))
                            @if ($isBooked)
                                <button disabled class="rounded-2xl bg-slate-700/70 p-4 text-left text-slate-400 opacity-70 cursor-not-allowed" aria-label="{{ $field }} {{ $slot['start'] }} sudah dibooking">
                                    <span class="block font-bold">{{ $slot['start'] }} - {{ $slot['end'] }}</span>
                                    <span class="text-sm">Sudah Dibooking</span>
                                </button>
                            @else
                                <a href="{{ route('bookings.create', ['date' => $selectedDate, 'field' => $field, 'start' => $slot['start']]) }}" class="rounded-2xl border border-emerald-400/30 bg-emerald-400/10 p-4 text-left text-emerald-100 hover:bg-emerald-400 hover:text-slate-950">
                                    <span class="block font-bold">{{ $slot['start'] }} - {{ $slot['end'] }}</span>
                                    <span class="text-sm">Tersedia</span>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</x-layouts.app>
