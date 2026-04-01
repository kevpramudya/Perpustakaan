<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-blue-800 leading-tight">
            {{ __('Manajemen Kategori') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-md rounded-lg border-t-4 border-blue-500">
                <form action="{{ route('kategori.store') }}" method="POST" class="mb-6 flex gap-2">
                    @csrf
                    <input type="text" name="NamaKategori" placeholder="Nama Kategori Baru" 
                        class="border-blue-200 focus:border-blue-500 focus:ring focus:ring-blue-200 rounded shadow-sm w-full transition" required>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded font-semibold transition">
                        Tambah
                    </button>
                </form>

                <table class="w-full border-collapse border border-blue-100">
                    <thead>
                        <tr class="bg-blue-50 text-blue-900">
                            <th class="border border-blue-100 p-3 text-left">Nama Kategori</th>
                            <th class="border border-blue-100 p-3 text-center w-32">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kategori as $k)
                        <tr class="hover:bg-blue-50/50 transition">
                            <td class="border border-blue-100 p-3">{{ $k->NamaKategori }}</td>
                            <td class="border border-blue-100 p-3 text-center">
                                <form action="{{ route('kategori.destroy', $k->KategoriID) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button class="text-rose-500 hover:text-rose-700 font-medium transition">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>