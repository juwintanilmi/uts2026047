<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Daftar Barang Elektronik
            </h2>
            @can('electronics.create')
                <a href="{{ route('electronics.create') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">
                    + Tambah Barang
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Alert Success --}}
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                {{-- Search --}}
                <form method="GET" action="{{ route('electronics.index') }}" class="flex gap-2 mb-6">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari nama barang atau brand..."
                           class="border border-gray-300 rounded px-4 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded font-semibold">
                        Cari
                    </button>
                    @if(request('search'))
                        <a href="{{ route('electronics.index') }}"
                           class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded font-semibold">
                            Reset
                        </a>
                    @endif
                </form>

                {{-- Table --}}
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-800 text-white">
                        <tr>
                            <th class="px-4 py-3">#</th>
                            <th class="px-4 py-3">Nama Barang</th>
                            <th class="px-4 py-3">Brand</th>
                            <th class="px-4 py-3">Stok</th>
                            <th class="px-4 py-3">Harga</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($electronics as $index => $item)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $electronics->firstItem() + $index }}</td>
                            <td class="px-4 py-3 font-semibold">{{ $item->nama_barang }}</td>
                            <td class="px-4 py-3">{{ $item->brand }}</td>
                            <td class="px-4 py-3 {{ $item->stok <= 5 ? 'text-red-600 font-bold' : 'text-green-600 font-bold' }}">
                                {{ $item->stok }} unit
                                @if($item->stok <= 5) ⚠️ @endif
                            </td>
                            <td class="px-4 py-3 text-blue-600 font-semibold">
                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    <a href="{{ route('electronics.show', $item) }}"
                                       class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-3 py-1 rounded text-xs font-semibold">
                                        Detail
                                    </a>
                                    <a href="{{ route('electronics.edit', $item) }}"
                                       class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-xs font-semibold">
                                        {{ auth()->user()->isManager() ? 'Edit' : 'Update Stok' }}
                                    </a>
                                    @can('electronics.delete')
                                    <form method="POST" action="{{ route('electronics.destroy', $item) }}"
                                          onsubmit="return confirm('Hapus barang ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs font-semibold">
                                            Hapus
                                        </button>
                                    </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-gray-400">
                                Tidak ada data elektronik ditemukan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- Pagination --}}
                <div class="mt-4">
                    {{ $electronics->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>