@props([
    'event',
])

<div {{ $attributes->merge(['class' => 'bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-100 flex flex-col justify-between group']) }}>
    <div>
        <!-- Event Banner Image -->
        <div class="relative h-48 overflow-hidden bg-[#d8ede2]">
            <img src="{{ $event->banner_url }}" 
                 alt="{{ $event->nama_event }}" 
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            
            <span class="absolute top-3 right-3 bg-[#164a3a] text-white text-xs font-bold px-3 py-1 rounded-full shadow-md">
                {{ $event->organizer->nama_organizer ?? 'Organizer' }}
            </span>
        </div>

        <!-- Event Info Body -->
        <div class="p-6">
            <div class="flex items-center text-xs font-semibold text-[#059669] mb-2 gap-2">
                <span>{{ $event->lokasi }}</span>
                <span>•</span>
                <span>{{ \Carbon\Carbon::parse($event->tanggal_mulai)->format('d M Y') }}</span>
            </div>

            <h3 class="font-extrabold text-xl text-gray-900 mb-3 group-hover:text-[#164a3a] transition-colors">
                {{ $event->nama_event }}
            </h3>

            <p class="text-gray-600 text-sm mb-4 line-clamp-2 leading-relaxed">
                {{ $event->deskripsi }}
            </p>

            <!-- Categories Badges -->
            <div class="flex flex-wrap gap-1.5 mb-4">
                @foreach ($event->categories as $cat)
                    <x-trailhub-badge type="category">
                        {{ $cat->nama_kategori }} ({{ $cat->jarak }}K)
                    </x-trailhub-badge>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Footer Details & Action Button -->
    <div class="px-6 pb-6 pt-3 border-t border-gray-100 flex items-center justify-between">
        <div>
            <span class="text-xs text-gray-400 block font-medium">Mulai dari</span>
            <span class="text-lg font-black text-[#164a3a]">
                Rp {{ number_format($event->categories->min('harga') ?? 0, 0, ',', '.') }}
            </span>
        </div>

        <a href="{{ route('events.show', $event) }}">
            <x-trailhub-button variant="secondary" size="sm">
                Lihat Detail
            </x-trailhub-button>
        </a>
    </div>
</div>
