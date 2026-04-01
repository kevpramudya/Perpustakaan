<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-blue-800 leading-tight">
            {{ __('Pendataan Buku') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-blue-100 border border-blue-300 text-blue-700 px-4 py-3 rounded relative">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg p-6 border-t-4 border-blue-500">
                <div class="flex justify-between items-center mb-6">
                    <a href="{{ route('buku.create') }}"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded shadow transition">
                        + Tambah Buku
                    </a>
                </div>

                <table class="w-full border-collapse border border-blue-100">
                    <thead>
                        <tr class="bg-blue-50 text-blue-900">
                            <th class="border border-blue-100 p-3">Judul</th>
                            <th class="border border-blue-100 p-3">Penulis</th>
                            <th class="border border-blue-100 p-3">Penerbit</th>
                            <th class="border border-blue-100 p-3">Tahun Terbit</th>
                            <th class="border border-blue-100 p-3">Kategori</th>
                            <th class="border border-blue-100 p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($buku as $b)
                            <tr class="hover:bg-blue-50/50 transition">
                                <td class="border border-blue-100 p-3">{{ $b->Judul }}</td>
                                <td class="border border-blue-100 p-3">{{ $b->Penulis }}</td>
                                <td class="border border-blue-100 p-3">{{ $b->Penerbit }}</td>
                                <td class="border border-blue-100 p-3 text-center">{{ $b->TahunTerbit }}</td>
                                <td class="border border-blue-100 p-3">
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($b->kategori as $kat)
                                            <span class="inline-block bg-blue-100 text-blue-800 text-[10px] font-bold px-2 py-0.5 rounded-full border border-blue-200">
                                                {{ $kat->NamaKategori }}
                                            </span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="border border-blue-100 p-3">
                                    <div class="flex justify-center items-center gap-2">
                                        @if(auth()->user()->role != 'peminjam')
                                            <a href="{{ route('buku.edit', $b->BukuID) }}"
                                                class="bg-amber-500 hover:bg-amber-600 text-white px-3 py-1 rounded text-xs transition shadow-sm">
                                                Edit
                                            </a>

                                            <form action="{{ route('buku.destroy', $b->BukuID) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                    class="bg-rose-500 hover:bg-rose-600 text-white px-3 py-1 rounded text-xs transition shadow-sm">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif

                                        @if(auth()->user()->role == 'peminjam')
                                            <form action="{{ route('pinjam.buku', $b->BukuID) }}" method="POST">
                                                @csrf
                                                <button type="submit"
                                                    class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs transition shadow-sm">
                                                    Pinjam Buku
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>