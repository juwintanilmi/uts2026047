<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Barang Elektronik
            </h2>
            <a href="{{ route('electronics.index') }}"
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2 px-4 rounded">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <table class="w-full text-sm">
                    <tbody>
                        <tr class="border-b">
                            <td class="py-3 font-semibold text-gray-500 w-1/3">ID</td>
                            <td class="py-3">{{ $electronic->id }}</td>
                        </tr>
                        <tr class="border-b">
                            <td class="py-3 font-semibold text-gray-500">Nama Barang</td>
                            <td class="py-3 font-bold">{{ $electronic->nama_barang }}</td>
                        </tr>
                        <tr class="border-b">
                            <td class="py-3 font-semibold text-gray-500">Brand</td>
                            <td class="py-3">{{ $electronic->brand }}</td>
                        </tr>
                        <tr class="border-b">
                            <td class="py-3 font-semibold text-gray-500">Stok</td>
                            <td class="py-3 font-bold {{ $electronic->stok <= 5 ? 'text-red-600' : 'text-green-600' }}">
                                {{ $electronic->stok }} unit
                                @if($electronic->stok <= 5) ⚠️ @endif
                            </td>
                        </tr>
                        <tr class="border-b">
                            <td class="py-3 font-semibold text-gray-500">Harga</td>
                            <td class="py-3 font-bold text-blue-600">
                                Rp {{ number_format($electronic->harga, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <td class="py-3 font-semibold text-gray-500">Ditambahkan</td>
                            <td class="py-3">{{ $electronic->created_at->format('d M Y, H:i') }}</td>
                        </tr>
                    </tbody>
                </table>

                <div class="flex gap-3 mt-6">
                    <a href="{{ route('electronics.edit', $electronic) }}"
                       class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded">
                        {{ auth()->user()->isManager() ? 'Edit' : 'Update Stok' }}
                    </a>
                    @can('electronics.delete')
                    <form method="POST" action="{{ route('electronics.destroy', $electronic) }}"
                          onsubmit="return confirm('Hapus barang ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-6 rounded">
                            Hapus
                        </button>
                    </form>
                    @endcan
                </div>

            </div>
        </div>
    </div>
</x-app-layout>