<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="container p-4 mx-auto">
        <div class="overflow-x-auto">

            {{-- Notifikasi sukses atau error --}}
            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-50 p-4 text-green-500">
                    {{ session('success') }}
                </div>
            @elseif(session('error'))
                <div class="mb-4 rounded-lg bg-red-50 p-4 text-red-500">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Form Pencarian --}}
            <form method="GET" action="{{ route('product-index') }}" class="mb-4 flex items-center">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk..."
                    class="w-1/4 rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                <button type="submit"
                    class="ml-2 rounded-lg bg-green-500 px-4 py-2 text-white shadow-lg hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                    Cari</button>
            </form>


            {{-- Tombol tambah produk --}}
            <a href="{{ route('product-create') }}">
                <button
                    class="px-6 py-4 text-white bg-green-500 border border-green-500 rounded-lg shadow-lg hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                    Add product data
                </button>
            </a>
            {{-- Tombol export file produk --}}
            <a href="{{ route('product-export-excel') }}">
                <button
                    class="px-6 py-4 text-white bg-green-500 border border-green-500 rounded-lg shadow-lg hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                    Export ke Excel
                </button>
            </a>
            <a href="{{ route('product-export-pdf') }}">
                <button
                    class="px-6 py-4 text-white bg-green-500 border border-green-500 rounded-lg shadow-lg hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                    Export ke PDF
                </button>
            </a>
            <a href="{{ route('product-export-jpg') }}">
                <button
                    class="px-6 py-4 text-white bg-green-500 border border-green-500 rounded-lg shadow-lg hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                    Export ke JPG
                </button>
            </a>

            <table class="min-w-full border border-collapse border-gray-200">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">ID</th>
                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">
                            <div class="flex items-center justify-between">
                                Product Name
                                <form method="GET" class="inline">
                                    <input type="hidden" name="sort_column" value="product_name">
                                    <div class="relative inline-block">
                                        <select name="sort_direction"
                                            onchange="
                                            if(this.value === '') { 
                                                this.form.sort_column.value = ''; // kosongkan sort_column kalau ⇅
                                            } else {
                                                this.form.sort_column.value = 'product_name'; // set sort_column kalau ↑/↓
                                            }
                                            this.form.submit();
                                            "
                                            class="rounded border border-gray-300 text-xs pl-4 pr-6 py-1 focus:outline-none focus:ring-1.5 focus:ring-green-400 
                                                    bg-white cursor-pointer appearance-none [&::-ms-expand]:hidden">
                                            <option value="">⇅</option>
                                            <option value="asc"
                                                {{ $sortColumn === 'product_name' && $sortDirection === 'asc' ? 'selected' : '' }}>
                                                ↑</option>
                                            <option value="desc"
                                                {{ $sortColumn === 'product_name' && $sortDirection === 'desc' ? 'selected' : '' }}>
                                                ↓</option>
                                        </select>
                                    </div>
                                </form>
                            </div>
                        </th>
                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">
                            <div class="flex items-center justify-between">
                                Unit
                                <form method="GET" class="inline">
                                    <input type="hidden" name="sort_column" value="unit">
                                    <div class="relative inline-block">
                                        <select name="sort_direction"
                                            onchange="
                                            if(this.value === '') { 
                                                this.form.sort_column.value = ''; // kosongkan sort_column kalau ⇅
                                            } else {
                                                this.form.sort_column.value = 'unit'; // set sort_column kalau ↑/↓
                                            }
                                            this.form.submit();
                                            "
                                            class="rounded border border-gray-300 text-xs pl-4 pr-6 py-1 focus:outline-none focus:ring-1.5 focus:ring-green-400 
                                                    bg-white cursor-pointer appearance-none [&::-ms-expand]:hidden">
                                            <option value="">⇅</option>
                                            <option value="asc"
                                                {{ $sortColumn === 'unit' && $sortDirection === 'asc' ? 'selected' : '' }}>
                                                ↑</option>
                                            <option value="desc"
                                                {{ $sortColumn === 'unit' && $sortDirection === 'desc' ? 'selected' : '' }}>
                                                ↓</option>
                                        </select>
                                    </div>
                                </form>
                            </div>
                        </th>
                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">
                            <div class="flex items-center justify-between">
                                Type
                                <form method="GET" class="inline">
                                    <input type="hidden" name="sort_column" value="type">
                                    <div class="relative inline-block">
                                        <select name="sort_direction"
                                            onchange="
                                            if(this.value === '') { 
                                                this.form.sort_column.value = ''; // kosongkan sort_column kalau ⇅
                                            } else {
                                                this.form.sort_column.value = 'type'; // set sort_column kalau ↑/↓
                                            }
                                            this.form.submit();
                                            "
                                            class="rounded border border-gray-300 text-xs pl-4 pr-6 py-1 focus:outline-none focus:ring-1.5 focus:ring-green-400 
                                                    bg-white cursor-pointer appearance-none [&::-ms-expand]:hidden">
                                            <option value="">⇅</option>
                                            <option value="asc"
                                                {{ $sortColumn === 'type' && $sortDirection === 'asc' ? 'selected' : '' }}>
                                                ↑</option>
                                            <option value="desc"
                                                {{ $sortColumn === 'type' && $sortDirection === 'desc' ? 'selected' : '' }}>
                                                ↓</option>
                                        </select>
                                    </div>
                                </form>
                            </div>
                        </th>
                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">
                            <div class="flex items-center justify-between">
                                information
                                <form method="GET" class="inline">
                                    <input type="hidden" name="sort_column" value="information">
                                    <div class="relative inline-block">
                                        <select name="sort_direction"
                                            onchange="
                                            if(this.value === '') { 
                                                this.form.sort_column.value = ''; // kosongkan sort_column kalau ⇅
                                            } else {
                                                this.form.sort_column.value = 'information'; // set sort_column kalau ↑/↓
                                            }
                                            this.form.submit();
                                            "
                                            class="rounded border border-gray-300 text-xs pl-4 pr-6 py-1 focus:outline-none focus:ring-1.5 focus:ring-green-400 
                                            bg-white cursor-pointer appearance-none [&::-ms-expand]:hidden">
                                            <option value="">⇅</option>
                                            <option value="asc"
                                                {{ $sortColumn === 'information' && $sortDirection === 'asc' ? 'selected' : '' }}>
                                                ↑</option>
                                            <option value="desc"
                                                {{ $sortColumn === 'information' && $sortDirection === 'desc' ? 'selected' : '' }}>
                                                ↓</option>
                                        </select>
                                    </div>
                                </form>
                            </div>
                        </th>
                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">
                            <div class="flex items-center justify-between">
                                qty
                                <form method="GET" class="inline">
                                    <input type="hidden" name="sort_column" value="qty">
                                    <div class="relative inline-block">
                                        <select name="sort_direction"
                                            onchange="
                                            if(this.value === '') { 
                                                this.form.sort_column.value = ''; // kosongkan sort_column kalau ⇅
                                            } else {
                                                this.form.sort_column.value = 'qty'; // set sort_column kalau ↑/↓
                                            }
                                            this.form.submit();
                                            "
                                            class="rounded border border-gray-300 text-xs pl-4 pr-6 py-1 focus:outline-none focus:ring-1.5 focus:ring-green-400 
                                                    bg-white cursor-pointer appearance-none [&::-ms-expand]:hidden">
                                            <option value="">⇅</option>
                                            <option value="asc"
                                                {{ $sortColumn === 'qty' && $sortDirection === 'asc' ? 'selected' : '' }}>
                                                ↑</option>
                                            <option value="desc"
                                                {{ $sortColumn === 'qty' && $sortDirection === 'desc' ? 'selected' : '' }}>
                                                ↓</option>
                                        </select>
                                    </div>
                                </form>
                            </div>
                        </th>
                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">
                            <div class="flex items-center justify-between">
                                producer
                                <form method="GET" class="inline">
                                    <input type="hidden" name="sort_column" value="producer">
                                    <div class="relative inline-block">
                                        <select name="sort_direction"
                                            onchange="
                                            if(this.value === '') { 
                                                this.form.sort_column.value = ''; // kosongkan sort_column kalau ⇅
                                            } else {
                                                this.form.sort_column.value = 'producer'; // set sort_column kalau ↑/↓
                                            }
                                            this.form.submit();
                                            "
                                            class="rounded border border-gray-300 text-xs pl-4 pr-6 py-1 focus:outline-none focus:ring-1.5 focus:ring-green-400 
                                                    bg-white cursor-pointer appearance-none [&::-ms-expand]:hidden">
                                            <option value="">⇅</option>
                                            <option value="asc"
                                                {{ $sortColumn === 'producer' && $sortDirection === 'asc' ? 'selected' : '' }}>
                                                ↑</option>
                                            <option value="desc"
                                                {{ $sortColumn === 'producer' && $sortDirection === 'desc' ? 'selected' : '' }}>
                                                ↓</option>
                                        </select>
                                    </div>
                                </form>
                            </div>
                        </th>
                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">
                            <div class="flex items-center justify-between">
                                supplier
                                <form method="GET" class="inline">
                                    <input type="hidden" name="sort_column" value="suppliers">
                                    <div class="relative inline-block">
                                        <select name="sort_direction"
                                            onchange="
                                            if(this.value === '') { 
                                                this.form.sort_column.value = ''; // kosongkan sort_column kalau ⇅
                                            } else {
                                                this.form.sort_column.value = 'suppliers'; // set sort_column kalau ↑/↓
                                            }
                                            this.form.submit();
                                            "
                                            class="rounded border border-gray-300 text-xs pl-4 pr-6 py-1 focus:outline-none focus:ring-1.5 focus:ring-green-400 
                                                    bg-white cursor-pointer appearance-none [&::-ms-expand]:hidden">
                                            <option value="">⇅</option>
                                            <option value="asc"
                                                {{ $sortColumn === 'suppliers' && $sortDirection === 'asc' ? 'selected' : '' }}>
                                                ↑</option>
                                            <option value="desc"
                                                {{ $sortColumn === 'suppliers' && $sortDirection === 'desc' ? 'selected' : '' }}>
                                                ↓</option>
                                        </select>
                                    </div>
                                </form>
                            </div>
                        </th>
                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $item)
                        <tr class="bg-white">
                            <td class="border border-gray-200 px-4 py-2">{{ $item->id }}</td>
                            <td class="border border-gray-200 px-4 py-2 hover:text-blue-500 hover:underline">
                                <a href="{{ route('product-detail', $item->id) }}">
                                    {{ $item->product_name }}
                                </a>
                            </td>
                            <td class="px-4 py-2 border border-gray-200">{{ $item->unit }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{ $item->type }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{ $item->information }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{ $item->qty }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{ $item->producer }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{ $item->supplier->supplier_name ?? '-' }}</td>
                            <td class="px-4 py-2 border border-gray-200">
                                <a href="{{ route('product-edit', $item->id) }}"
                                    class="px-2 text-blue-600 hover:text-blue-800">Edit</a>
                                <button class="px-2 text-red-600 hover:text-red-800"
                                    onclick="confirmDelete('{{ route('product-deleted', $item->id) }}')">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <p class="mb-4 text-center text-2xl font-bold text-red-600">No Products found</p>
                    @endforelse
                </tbody>
            </table>
            {{-- pagination --}}
            <div class="mt-4">
                {{-- mempertahankan semua query parameter yang aktif, termasuk search, sort_column, dan sort_direction --}}
                {{ $data->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
    <script>
        function confirmDelete(deleteUrl) {
            if (confirm('Apakah Anda yakin ingin menghapus data ini ? ')) {
                // Jika user mengonfirmasi, kita dapat membuat form dan mengirimkan permintaan delete
                let form = document.createElement('form');
                form.method = 'POST';
                form.action = deleteUrl;
                // Tambahkan CSRF token
                let csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '{{ csrf_token() }}';
                form.appendChild(csrfInput);
                // Tambahkan method spoofing untuk DELETE (karena HTML form hanya mendukung GET dan POST) 
                let methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';
                form.appendChild(methodInput);
                // Tambahkan form ke body dan submit
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>

</x-app-layout>
