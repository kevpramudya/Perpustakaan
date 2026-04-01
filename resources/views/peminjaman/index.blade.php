<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-blue-800 leading-tight">
            {{ __('Laporan & Konfirmasi Peminjaman') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg p-6 border-t-4 border-blue-500">
                <table class="w-full border-collapse border border-blue-100">
                    <thead>
                        <tr class="bg-blue-50">
                            <th class="border border-blue-100 p-3 text-blue-900">Peminjam</th>
                            <th class="border border-blue-100 p-3 text-blue-900">Buku</th>
                            <th class="border border-blue-100 p-3 text-blue-900">Tgl Pinjam</th>
                            <th class="border border-blue-100 p-3 text-blue-900">Tgl Kembali</th>
                            <th class="border border-blue-100 p-3 text-blue-900">Status</th>
                            <th class="border border-blue-100 p-3 text-blue-900">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-blue-50">
                        @foreach($peminjaman as $p)
                            <tr class="hover:bg-blue-50/50 transition">
                                <td class="border border-blue-100 p-3">{{ $p->user->Username }}</td>
                                <td class="border border-blue-100 p-3">{{ $p->buku->Judul }}</td>
                                <td class="border border-blue-100 p-3 text-center">{{ $p->TanggalPeminjaman }}</td>
                                <td class="border border-blue-100 p-3 text-center">{{ $p->TanggalPengembalian }}</td>
                                <td class="border border-blue-100 p-3 text-center">
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $p->StatusPeminjaman == 'Dipinjam' ? 'bg-amber-100 text-amber-700' : 'bg-blue-100 text-blue-700' }}">
                                        {{ $p->StatusPeminjaman }}
                                    </span>
                                </td>
                                <td class="border border-blue-100 p-3 text-center">
                                    @if($p->StatusPeminjaman == 'Dipinjam')
                                        <form action="{{ route('peminjaman.konfirmasi', $p->PeminjamanID) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-1.5 rounded shadow-sm text-xs transition">
                                                Konfirmasi Kembali
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-blue-400 text-xs italic font-medium">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>