@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="mb-6">
        @if(auth()->user()->role !== 'participant')
            <h1 class="text-3xl font-bold text-gray-900">Senarai Permohonan</h1>
        @else
            <h1 class="text-3xl font-bold text-gray-900">Permohonan Saya</h1>
        @endif
    </div>

    @if ($permohonan->count() > 0)
        <div class="grid grid-cols-1 gap-4">
            @foreach ($permohonan as $item)
                <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow">
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h2 class="text-xl font-semibold text-gray-900">{{ $item->tajuk_cadangan }}</h2>
                                <p class="text-sm text-gray-600">{{ $item->nama_syarikat }}</p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-sm font-medium
                                @if($item->status === 'Draf') bg-gray-100 text-gray-800
                                @elseif($item->status === 'Baru') bg-blue-100 text-blue-800
                                @elseif($item->status === 'Sedang Diproses') bg-yellow-100 text-yellow-800
                                @elseif($item->status === 'Menunggu Pengesahan') bg-orange-100 text-orange-800
                                @elseif($item->status === 'Menunggu Kelulusan') bg-purple-100 text-purple-800
                                @elseif($item->status === 'Diluluskan') bg-green-100 text-green-800
                                @elseif($item->status === 'Ditolak') bg-red-100 text-red-800
                                @elseif($item->status === 'Ditolak (Pembetulan)') bg-red-100 text-red-800
                                @elseif($item->status === 'Menunggu Dokumen Perjanjian') bg-indigo-100 text-indigo-800
                                @elseif($item->status === 'Menunggu Surat Tawaran MKN') bg-purple-100 text-purple-800
                                @elseif($item->status === 'Semakan Perjanjian') bg-amber-100 text-amber-800
                                @elseif($item->status === 'Selesai Perjanjian') bg-green-100 text-green-800
                                @else bg-gray-100 text-gray-800
                                @endif
                            ">
                                {{ $item->status }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-4 text-sm mb-4">
                            <div>
                                <p class="text-gray-600">No. Pendaftaran</p>
                                <p class="font-medium">{{ $item->no_pendaftaran_syarikat }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600">Tahap TRL</p>
                                <p class="font-medium">{{ $item->tahap_trl_label }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600">Perlukan Geran</p>
                                <p class="font-medium">{{ $item->perlukan_geran ? 'Ya' : 'Tidak' }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600">Tarikh Dikemukakan</p>
                                <p class="font-medium">{{ $item->created_at->format('d/m/Y') }}</p>
                            </div>
                        </div>

                        <div class="flex gap-2">
                            <a href="{{ route('permohonan.show', $item->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm">
                                Lihat Butiran
                            </a>
                            @if ($item->status === 'Draf')
                                <a href="{{ route('permohonan.edit', $item->id) }}" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 text-sm">
                                    Kemaskini
                                </a>
                            @endif
                            <a href="{{ route('permohonan.status', $item->id) }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm">
                                Status
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $permohonan->links() }}
        </div>
    @else
        <div class="bg-white rounded-lg shadow p-8 text-center">
            <p class="text-gray-600 mb-4">Tiada permohonan ditemui</p>

        </div>
    @endif

 @if (auth()->user()->role == 'participant' && $permohonan->count() === 0)
    <div class="mt-6">
        <a href="{{ route('permohonan.create') }}" class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium inline-block">
            + Permohonan Baru
        </a>
    </div>
@endif
</div>
@endsection
