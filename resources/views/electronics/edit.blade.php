<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ auth()->user()->isManager() ? 'Edit Barang Elektronik' : 'Update Stok Barang' }}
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

                {{-- Info Staff --}}
                @if(auth()->user()->isStaff())
                    <div class="mb-4 bg-blue-50 border border-blue-300 text-blue-700 px-4 py-3 rounded">
                        ℹ️ Sebagai <strong>Staff</strong>, Anda hanya dapat mengubah <strong>Stok</strong>.
                    </div>
                @endif

                <form method="POST" action="{{ route('electronics.update', $electronic) }}">
                    @csrf
                    @method('PUT')

                    {{-- Nama Barang --}}
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Nama Barang @if(auth()->user()->isManager()) <span class="text-red-500">*</span> @endif
                        </label>
                        <input type="text" name="nama_barang"
                               value="{{ old('nama_barang', $electronic->nama_barang) }}"
                               {{ auth()->user()->isStaff() ? 'disabled' : '' }}
                               class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400
                                      {{ auth()->user()->isStaff() ? 'bg-gray-100 cursor-not-allowed' : '' }}
                                      @error('nama_barang') border-red-500 @enderror">
                        @error('nama_barang')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Brand --}}
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Brand @if(auth()->user()->isManager()) <span class="text-red-500">*</span> @endif
                        </label>
                        <input type="text" name="brand"
                               value="{{ old('brand', $electronic->brand) }}"
                               {{ auth()->user()->isStaff() ? 'disabled' : '' }}
                               class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400
                                      {{ auth()->user()->isStaff() ? 'bg-gray-100 cursor-not-allowed' : '' }}
                                      @error('brand') border-red-500 @enderror">
                        @error('brand')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Stok --}}
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Stok <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="stok"
                               value="{{ old('stok', $electronic->stok) }}" min="0"
                               class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 @error('stok') border-red-500 @enderror">
                        @error('stok')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Harga --}}
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Harga (Rp) @if(auth()->user()->isManager()) <span class="text-red-500">*</span> @endif
                        </label>
                        <input type="number" name="harga" min="0" step="0.01"
                               value="{{ old('harga', $electronic->harga) }}"
                               {{ auth()->user()->isStaff() ? 'disabled' : '' }}
                               class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400
                                      {{ auth()->user()->isStaff() ? 'bg-gray-100 cursor-not-allowed' : '' }}
                                      @error('harga') border-red-500 @enderror">
                        @error('harga')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Buttons --}}
                    <div class="flex gap-3">
                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded">
                            Perbarui
                        </button>
                        <a href="{{ route('electronics.index') }}"
                           class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2 px-6 rounded">
                            Batal
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>