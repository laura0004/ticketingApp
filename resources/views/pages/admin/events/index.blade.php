<x-app-layout>
    <div class="container mx-auto p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Manajemen Event</h1>
            <a href="{{ route('admin.events.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Tambah Event</a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 text-red-800 p-4 rounded mb-4">{{ session('error') }}</div>
        @endif

        <form action="{{ route('admin.events.index') }}" method="GET" class="grid grid-cols-4 gap-4 mb-6 bg-gray-50 p-4 rounded">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul/lokasi..." class="border p-2 rounded">
            <select name="kategori_id" class="border p-2 rounded">
                <option value="">Semua Kategori</option>
                @foreach($kategoris as $k)
                    <option value="{{ $k->id }}" {{ request('kategori_id') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                @endforeach
            </select>
            <select name="sort" class="border p-2 rounded">
                <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>Waktu (Terdekat)</option>
                <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>Waktu (Terlama)</option>
            </select>
            <div class="flex gap-2">
                <button type="submit" class="bg-gray-700 text-white px-4 py-2 rounded">Filter</button>
                <a href="{{ route('admin.events.index') }}" class="bg-gray-300 text-black px-4 py-2 rounded">Reset</a>
            </div>
        </form>

        <table class="w-full bg-white border rounded">
            <thead>
                <tr class="bg-gray-100 border-b">
                    <th class="p-3 text-left">Gambar</th>
                    <th class="p-3 text-left">Judul</th>
                    <th class="p-3 text-left">Kategori</th>
                    <th class="p-3 text-left">Tanggal</th>
                    <th class="p-3 text-left">Lokasi</th>
                    <th class="p-3 text-left">Status</th>
                    <th class="p-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($events as $event)
                <tr class="border-b">
                    <td class="p-3"><img src="{{ $event->image_url }}" class="w-16 h-16 object-cover rounded"></td>
                    <td class="p-3 font-semibold">{{ $event->judul }}</td>
                    <td class="p-3">{{ $event->kategori->nama ?? '-' }}</td>
                    <td class="p-3">{{ \Carbon\Carbon::parse($event->tanggal_waktu)->format('d M Y, H:i') }}</td>
                    <td class="p-3">{{ $event->lokasi }}</td>
                    <td class="p-3">
                        <span class="px-2 py-1 rounded text-xs text-white font-bold {{ $event->status == 'Upcoming' ? 'bg-blue-500' : ($event->status == 'Ongoing' ? 'bg-green-500' : 'bg-gray-500') }}">
                            {{ $event->status }}
                        </span>
                    </td>
                    <td class="p-3 flex gap-2">
                        <a href="{{ route('admin.events.edit', $event->id) }}" class="text-yellow-600 font-medium">Edit</a>
                        <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 font-medium">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $events->links() }}
        </div>
    </div>
</x-app-layout>