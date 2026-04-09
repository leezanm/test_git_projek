@extends('layouts.app')

@section('title', 'Modul Perjanjian - SP3-POC PQC')
@section('page_title', 'Modul Perjanjian')

@section('content')
@php
    $participantDocs = $documents->where('required_uploader', 'participant');

    $participantUploaded = $participantDocs->filter(fn ($doc) => $doc->hasUpload())->count();
    $participantTotal = $participantDocs->count();

    $allParticipantUploaded = $participantTotal > 0 && $participantUploaded === $participantTotal;
    $participantSubmitted = !is_null($permohonan->perjanjian_submitted_at);

    $uploadedCount = $documents->filter(fn ($doc) => $doc->hasUpload())->count();
    $verifiedCount = $documents->where('verification_status', 'lulus')->count();
    $rejectedCount = $documents->where('verification_status', 'tolak')->count();

    $progressPercent = $participantTotal > 0 ? round(($participantUploaded / $participantTotal) * 100) : 0;
@endphp

<div class="container mx-auto px-4 py-6 space-y-6">
    <div class="rounded-2xl bg-gradient-to-r from-slate-800 to-slate-700 text-white p-6 shadow-md border border-slate-600/40">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1 class="text-3xl font-bold">Modul Perjanjian</h1>
                <p class="text-slate-200 mt-1">{{ $permohonan->tajuk_cadangan }} • {{ $permohonan->nama_syarikat }}</p>
                <div class="mt-3 inline-flex items-center px-3 py-1 rounded-full text-sm bg-white/15 border border-white/25">
                    Status permohonan semasa: <span class="font-semibold ml-1">{{ $permohonan->status }}</span>
                </div>
            </div>
            <a href="{{ route('permohonan.show', $permohonan->id) }}" class="inline-flex items-center justify-center px-4 py-2 bg-white text-slate-800 rounded-lg hover:bg-slate-100 font-medium">
                Kembali ke Permohonan
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-red-800">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-600">Jumlah Dokumen</p>
            <p class="text-2xl font-bold text-gray-900">{{ $documents->count() }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-600">Dokumen Dimuat Naik</p>
            <p class="text-2xl font-bold text-gray-900">{{ $uploadedCount }}/{{ $documents->count() }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-600">Lulus Semakan</p>
            <p class="text-2xl font-bold text-gray-900">{{ $verifiedCount }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-600">Ditolak</p>
            <p class="text-2xl font-bold text-gray-900">{{ $rejectedCount }}</p>
        </div>
    </div>

    @if (!$isStaff)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="w-full">
                    <p class="text-sm text-gray-600 mb-1">Progress Dokumen Peserta</p>
                    <p class="font-semibold text-gray-900">{{ $participantUploaded }}/{{ $participantTotal }} dokumen lengkap</p>
                    <div class="mt-3 w-full h-2.5 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-indigo-600 to-indigo-500" style="width: {{ $progressPercent }}%"></div>
                    </div>
                </div>

                <div class="lg:w-96">
                    @if ($participantSubmitted)
                        <div class="px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                            Dokumen peserta telah dihantar pada {{ $permohonan->perjanjian_submitted_at?->format('d/m/Y H:i') }}.
                        </div>
                    @else
                        <form action="{{ route('perjanjian.submit', $permohonan->id) }}" method="POST" class="space-y-2">
                            @csrf
                            <button type="submit" class="w-full px-4 py-3 rounded-lg text-white font-semibold {{ $allParticipantUploaded ? 'bg-indigo-600 hover:bg-indigo-700' : 'bg-amber-600 hover:bg-amber-700' }}">
                                Hantar Dokumen
                            </button>
                            @if ($allParticipantUploaded)
                                <p class="text-xs text-gray-500">Semua dokumen lengkap. Klik butang ini untuk penghantaran rasmi.</p>
                            @else
                                <p class="text-xs text-amber-700">Sebahagian dokumen masih belum dimuat naik. Sistem akan semak kekurangan jika anda cuba hantar.</p>
                            @endif
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <div class="space-y-6">
        <div>
            <h2 class="text-xl font-bold text-gray-900 mb-3">Dokumen Peserta</h2>
            <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
                @foreach ($participantDocs as $doc)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h3 class="font-semibold text-gray-900">{{ $doc->document_name }}</h3>
                                <p class="text-xs text-gray-500 mt-1">Uploader: Peserta</p>
                            </div>
                            <div>
                                @if (!$doc->uploaded_file_path)
                                    <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700">Belum Muat Naik</span>
                                @elseif ($doc->verification_status === 'lulus')
                                    <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">Lulus</span>
                                @elseif ($doc->verification_status === 'tolak')
                                    <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">Ditolak</span>
                                @else
                                    <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-700">Dalam Semakan</span>
                                @endif
                            </div>
                        </div>

                        @if ($doc->uploaded_at)
                            <p class="text-xs text-gray-500 mt-2">Dimuat naik: {{ $doc->uploaded_at->format('d/m/Y H:i') }}</p>
                        @endif

                        @if ($doc->verification_note)
                            <div class="mt-2 p-2 rounded-lg bg-red-50 border border-red-100 text-xs text-red-700">
                                Catatan semakan: {{ $doc->verification_note }}
                            </div>
                        @endif

                        <div class="mt-4 flex flex-wrap gap-2">
                            @if ($doc->template_filename)
                                <a href="{{ route('perjanjian.template.download', [$permohonan->id, $doc->id]) }}" class="px-3 py-2 text-xs font-medium rounded-lg bg-sky-600 text-white hover:bg-sky-700">
                                    Muat Turun Template
                                </a>
                            @endif

                            @if ($doc->uploaded_file_path)
                                <a target="_blank" href="{{ route('perjanjian.document.preview', [$permohonan->id, $doc->id]) }}" class="px-3 py-2 text-xs font-medium rounded-lg bg-violet-600 text-white hover:bg-violet-700">
                                    Preview
                                </a>
                                <a href="{{ route('perjanjian.document.download', [$permohonan->id, $doc->id]) }}" class="px-3 py-2 text-xs font-medium rounded-lg bg-emerald-600 text-white hover:bg-emerald-700">
                                    Muat Turun
                                </a>
                            @endif
                        </div>

                        @if (!$isStaff)
                            <form action="{{ route('perjanjian.upload', [$permohonan->id, $doc->id]) }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-2 border-t pt-4">
                                @csrf
                                <input type="file" name="file" accept="application/pdf" required class="block w-full text-xs border border-gray-300 rounded p-2">
                                <button type="submit" class="w-full px-3 py-2 rounded-lg bg-gray-900 text-white hover:bg-black text-sm font-medium">
                                    {{ $doc->uploaded_file_path ? 'Muat Naik Semula PDF' : 'Muat Naik PDF' }}
                                </button>
                            </form>
                        @endif

                        @if ($isStaff && $doc->uploaded_file_path)
                            <form action="{{ route('perjanjian.verify', [$permohonan->id, $doc->id]) }}" method="POST" class="mt-4 space-y-2 border-t pt-4">
                                @csrf
                                @method('PATCH')
                                <textarea name="verification_note" rows="2" placeholder="Catatan (wajib jika tolak)" class="w-full text-xs border border-gray-300 rounded p-2"></textarea>
                                <div class="grid grid-cols-2 gap-2">
                                    <button type="submit" name="action" value="lulus" class="px-2 py-2 bg-emerald-600 text-white rounded hover:bg-emerald-700 text-xs">Lulus</button>
                                    <button type="submit" name="action" value="tolak" class="px-2 py-2 bg-red-600 text-white rounded hover:bg-red-700 text-xs">Tolak</button>
                                </div>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</div>
@endsection
