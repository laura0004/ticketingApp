<x-app-layout>
    <div class="container mx-auto p-6 max-w-4xl">
        <a href="{{ route('admin.events.index') }}" class="text-gray-600 mb-4 inline-block">&larr; Kembali</a>
        
        <div class="bg-white p-6 rounded shadow border">
            <h2 class="text-xl font-bold mb-6">Tambah Event Baru</h2>

            <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="block text-sm font-medium">Judul Event <span class="text-red-500">*</span></label>
                        <input type="text" name="judul" class="w-full border p-2 rounded" required>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-medium">Kategori <span class="text-red-500">*</span></label>
                        <select name="kategori_id" class="w-full border p-2 rounded" required>
                            @foreach($kategoris as $k)
                                <option value="{{ $k->id }}">{{ $k->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-medium">Lokasi <span class="text-red-500">*</span></label>
                        <input type="text" name="lokasi" class="w-full border p-2 rounded" required>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-medium">Tanggal & Waktu <span class="text-red-500">*</span></label>
                        <input type="datetime-local" name="tanggal_waktu" class="w-full border p-2 rounded" required>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium">Deskripsi <span class="text-red-500">*</span></label>
                    <textarea name="deskripsi" rows="4" class="w-full border p-2 rounded" required></textarea>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium">Gambar Event</label>
                    <input type="file" name="gambar" class="w-full border p-2 rounded">
                </div>

                <div class="border-t pt-4">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold">Manajemen Tiket</h3>
                        <button type="button" id="add-ticket" class="bg-green-600 text-white px-3 py-1 rounded text-sm">+ Tambah Tiket</button>
                    </div>
                    
                    <div id="ticket-container" class="space-y-4">
                        <div class="grid grid-cols-3 gap-4 border p-4 rounded bg-gray-50 relative">
                            <div>
                                <label class="text-xs font-semibold">Tipe Tiket</label>
                                <select name="tikets[0][tipe]" class="w-full border p-1 rounded">
                                    <option value="reguler">Reguler</option>
                                    <option value="premium">Premium</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-xs font-semibold">Harga</label>
                                <input type="number" name="tikets[0][harga]" value="0" class="w-full border p-1 rounded" min="0">
                            </div>
                            <div>
                                <label class="text-xs font-semibold">Stok</label>
                                <input type="number" name="tikets[0][stok]" value="10" class="w-full border p-1 rounded" min="0">
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white p-3 rounded font-bold">Simpan Event</button>
            </form>
        </div>
    </div>

    <script>
        let ticketIndex = 1;
        document.getElementById('add-ticket').addEventListener('click', function() {
            let container = document.getElementById('ticket-container');
            let html = `
                <div class="grid grid-cols-3 gap-4 border p-4 rounded bg-gray-50 relative Dynamic-row">
                    <div>
                        <label class="text-xs font-semibold">Tipe Tiket</label>
                        <select name="tikets[\${ticketIndex}][tipe]" class="w-full border p-1 rounded">
                            <option value="reguler">Reguler</option>
                            <option value="premium">Premium</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-semibold">Harga</label>
                        <input type="number" name="tikets[\${ticketIndex}][harga]" value="0" class="w-full border p-1 rounded" min="0">
                    </div>
                    <div>
                        <label class="text-xs font-semibold">Stok</label>
                        <input type="number" name="tikets[\${ticketIndex}][stok]" value="10" class="w-full border p-1 rounded" min="0">
                    </div>
                    <button type="button" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs remove-btn">x</button>
                </div>`;
            container.insertAdjacentHTML('beforeend', html);
            ticketIndex++;
        });

        document.getElementById('ticket-container').addEventListener('click', function(e) {
            if(e.target.classList.contains('remove-btn')) {
                e.target.parentElement.remove();
            }
        });
    </script>
</x-app-layout>