<x-app-layout>
    <div class="container mx-auto p-6 max-w-4xl">
        <a href="{{ route('admin.events.index') }}" class="text-gray-600 mb-4 inline-block">&larr; Kembali</a>
        
        @if($hasSales)
            <div class="bg-yellow-100 text-yellow-800 p-4 rounded mb-4 font-semibold shadow-sm">
                Peringatan: Event ini sudah memiliki penjualan tiket. Beberapa field tidak dapat diubah.
            </div>
        @endif

        <div class="bg-white p-6 rounded shadow border">
            <h2 class="text-xl font-bold mb-6">Edit Event</h2>

            <form action="{{ route('admin.events.update', $event->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf @method('PUT')
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="block text-sm font-medium">Judul Event</label>
                        <input type="text" name="judul" value="{{ $event->judul }}" class="w-full border p-2 rounded" required>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-medium">Kategori</label>
                        <select name="kategori_id" class="w-full border p-2 rounded" required>
                            @foreach($kategoris as$k)
                                <option value="{{ $k->id }}" {{ $event->kategori_id == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-medium">Lokasi</label>
                        <input type="text" name="lokasi" value="{{ $event->lokasi }}" class="w-full border p-2 rounded" required>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-medium">Tanggal & Waktu @if($hasSales) <span class="text-red-500">(Terkunci)</span> @endif</label>
                        <input type="datetime-local" name="tanggal_waktu" value="{{ date('Y-m-d\TH:i', strtotime($event->tanggal_waktu)) }}" class="w-full border p-2 rounded bg-base-100" {{ $hasSales ? 'readonly' : '' }} required>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium">Deskripsi</label>
                    <textarea name="deskripsi" rows="4" class="w-full border p-2 rounded" required>{{ $event->deskripsi }}</textarea>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium">Gambar (Kosongkan jika tidak ingin diubah)</label>
                    <input type="file" name="gambar" class="w-full border p-2 rounded">
                    <div class="mt-2">
                        <p class="text-xs text-gray-500">Gambar Saat Ini:</p>
                        <img src="{{ $event->image_url }}" class="w-32 h-32 object