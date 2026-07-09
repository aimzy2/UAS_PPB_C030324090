@extends('admin.layouts.app')
@section('title', 'Detail Pendaftar')
@section('page-title', 'Detail Pendaftar')

@section('content')
<div class="space-y-6 fade-in" x-data="{ activeTab: 'profile', showModal: false, modalAction: '' }">

    {{-- ========== HEADER BAR ========== --}}
    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-gray-100 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.pendaftar.index') }}" class="p-2 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-600 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-indigo-400 to-purple-500 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/20">
                        <span class="text-white text-lg font-bold">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">{{ $user->profile?->nama ?? $user->name }}</h3>
                        <div class="flex items-center gap-2 text-sm text-gray-500">
                            <span class="font-mono text-xs text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded">{{ $user->profile?->no_pendaftaran ?? '-' }}</span>
                            <span>·</span>
                            <span>{{ $user->email }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3">
                {{-- Current Status Badge --}}
                @php $st = $user->profile?->status_verifikasi ?? 'menunggu'; @endphp
                @if($st === 'menunggu')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-sm font-semibold bg-amber-100 text-amber-700">
                        <span class="w-2 h-2 bg-amber-500 rounded-full animate-pulse"></span> Menunggu Verifikasi
                    </span>
                @elseif($st === 'diverifikasi')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-sm font-semibold bg-emerald-100 text-emerald-700">
                        <span class="w-2 h-2 bg-emerald-500 rounded-full"></span> Diverifikasi
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-sm font-semibold bg-red-100 text-red-700">
                        <span class="w-2 h-2 bg-red-500 rounded-full"></span> Ditolak
                    </span>
                @endif

                {{-- Action Buttons --}}
                <button @click="modalAction = 'diverifikasi'; showModal = true"
                        class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-xl transition shadow-sm flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Verifikasi
                </button>
                <button @click="modalAction = 'ditolak'; showModal = true"
                        class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-xl transition shadow-sm flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    Tolak
                </button>
            </div>
        </div>

        @if($user->profile?->catatan_verifikasi)
            <div class="mt-4 px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-600">
                <span class="font-semibold text-gray-700">Catatan:</span> {{ $user->profile->catatan_verifikasi }}
            </div>
        @endif
    </div>

    {{-- ========== TAB NAVIGATION ========== --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex border-b border-gray-100 overflow-x-auto">
            @foreach(['profile' => 'Data Diri', 'alamat' => 'Alamat', 'ortu' => 'Orang Tua', 'sekolah' => 'Sekolah', 'biaya' => 'Biaya Hidup'] as $key => $label)
            <button @click="activeTab = '{{ $key }}'"
                    :class="activeTab === '{{ $key }}'
                        ? 'border-indigo-500 text-indigo-600 bg-indigo-50/50'
                        : 'border-transparent text-gray-500 hover:text-gray-700 hover:bg-gray-50'"
                    class="flex-shrink-0 px-5 py-3 text-sm font-medium border-b-2 transition-all duration-200">
                {{ $label }}
            </button>
            @endforeach
        </div>

        <div class="p-5 sm:p-6">
            {{-- TAB: Profile --}}
            <div x-show="activeTab === 'profile'" x-transition>
                @if($user->profile)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4">
                    @foreach([
                        'NISN' => $user->profile->nisn,
                        'NIK' => $user->profile->nik,
                        'Nama Lengkap' => $user->profile->nama,
                        'NPWP' => $user->profile->npwp,
                        'Tempat Lahir' => $user->profile->tempat_lahir,
                        'Tanggal Lahir' => $user->profile->tanggal_lahir?->format('d F Y'),
                        'Agama' => $user->profile->agama,
                        'Jenis Kelamin' => $user->profile->jenis_kelamin === 'L' ? 'Laki-laki' : ($user->profile->jenis_kelamin === 'P' ? 'Perempuan' : null),
                        'Golongan Darah' => $user->profile->golongan_darah,
                        'No. HP' => $user->profile->no_hp,
                    ] as $label => $value)
                    <div class="flex flex-col py-2 border-b border-gray-50">
                        <span class="text-xs font-medium text-gray-400 uppercase tracking-wider mb-0.5">{{ $label }}</span>
                        <span class="text-sm font-medium text-gray-800">{{ $value ?? '—' }}</span>
                    </div>
                    @endforeach
                </div>
                @else
                    @include('admin.pendaftar._empty', ['tab' => 'Data Diri'])
                @endif
            </div>

            {{-- TAB: Alamat --}}
            <div x-show="activeTab === 'alamat'" x-transition>
                @if($user->alamat)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4">
                    @foreach([
                        'Alamat Lengkap' => $user->alamat->alamat_lengkap,
                        'RT/RW' => $user->alamat->rt_rw,
                        'Kecamatan' => $user->alamat->kecamatan,
                        'Kabupaten/Kota' => $user->alamat->kabupaten_kota,
                        'Provinsi' => $user->alamat->provinsi,
                        'Kode Pos' => $user->alamat->kode_pos,
                    ] as $label => $value)
                    <div class="flex flex-col py-2 border-b border-gray-50">
                        <span class="text-xs font-medium text-gray-400 uppercase tracking-wider mb-0.5">{{ $label }}</span>
                        <span class="text-sm font-medium text-gray-800">{{ $value ?? '—' }}</span>
                    </div>
                    @endforeach
                </div>
                @else
                    @include('admin.pendaftar._empty', ['tab' => 'Alamat'])
                @endif
            </div>

            {{-- TAB: Orang Tua --}}
            <div x-show="activeTab === 'ortu'" x-transition>
                @if($user->ortu)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4">
                    @foreach([
                        'Nama Ayah' => $user->ortu->nama_ayah,
                        'Nama Ibu' => $user->ortu->nama_ibu,
                        'Pekerjaan Ayah' => $user->ortu->pekerjaan_ayah,
                        'Pekerjaan Ibu' => $user->ortu->pekerjaan_ibu,
                        'Penghasilan' => $user->ortu->penghasilan ? 'Rp ' . number_format($user->ortu->penghasilan, 0, ',', '.') : null,
                        'No. HP Wali' => $user->ortu->no_hp_wali,
                    ] as $label => $value)
                    <div class="flex flex-col py-2 border-b border-gray-50">
                        <span class="text-xs font-medium text-gray-400 uppercase tracking-wider mb-0.5">{{ $label }}</span>
                        <span class="text-sm font-medium text-gray-800">{{ $value ?? '—' }}</span>
                    </div>
                    @endforeach
                </div>
                @else
                    @include('admin.pendaftar._empty', ['tab' => 'Orang Tua'])
                @endif
            </div>

            {{-- TAB: Sekolah --}}
            <div x-show="activeTab === 'sekolah'" x-transition>
                @if($user->sekolah)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4">
                    @foreach([
                        'Asal Sekolah' => $user->sekolah->asal_sekolah,
                        'Jurusan' => $user->sekolah->jurusan,
                        'Tahun Lulus' => $user->sekolah->tahun_lulus,
                        'Nilai Rata-rata' => $user->sekolah->nilai_rata_rata,
                    ] as $label => $value)
                    <div class="flex flex-col py-2 border-b border-gray-50">
                        <span class="text-xs font-medium text-gray-400 uppercase tracking-wider mb-0.5">{{ $label }}</span>
                        <span class="text-sm font-medium text-gray-800">{{ $value ?? '—' }}</span>
                    </div>
                    @endforeach
                </div>
                @else
                    @include('admin.pendaftar._empty', ['tab' => 'Sekolah'])
                @endif
            </div>

            {{-- TAB: Biaya --}}
            <div x-show="activeTab === 'biaya'" x-transition>
                @if($user->biaya)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4">
                    @foreach([
                        'Rencana Tinggal' => ucfirst(str_replace('_', ' ', $user->biaya->rencana_tinggal ?? '')),
                        'Estimasi Biaya' => $user->biaya->estimasi_biaya ? 'Rp ' . number_format($user->biaya->estimasi_biaya, 0, ',', '.') : null,
                    ] as $label => $value)
                    <div class="flex flex-col py-2 border-b border-gray-50">
                        <span class="text-xs font-medium text-gray-400 uppercase tracking-wider mb-0.5">{{ $label }}</span>
                        <span class="text-sm font-medium text-gray-800">{{ $value ?? '—' }}</span>
                    </div>
                    @endforeach
                </div>
                @else
                    @include('admin.pendaftar._empty', ['tab' => 'Biaya Hidup'])
                @endif
            </div>
        </div>
    </div>

    {{-- ========== VERIFICATION MODAL ========== --}}
    <div x-show="showModal" x-transition.opacity class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4" @click.self="showModal = false">
        <div x-show="showModal" x-transition
             class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6" @click.stop>
            <div class="flex items-center gap-3 mb-4">
                <div :class="modalAction === 'diverifikasi' ? 'bg-emerald-100' : 'bg-red-100'" class="w-10 h-10 rounded-xl flex items-center justify-center">
                    <template x-if="modalAction === 'diverifikasi'">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    </template>
                    <template x-if="modalAction === 'ditolak'">
                        <svg class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </template>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-800" x-text="modalAction === 'diverifikasi' ? 'Verifikasi Pendaftar' : 'Tolak Pendaftar'"></h3>
                    <p class="text-sm text-gray-500">{{ $user->profile?->nama ?? $user->name }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.pendaftar.verifikasi', $user) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" x-bind:value="modalAction">

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Catatan <span class="text-gray-400 font-normal">(opsional)</span></label>
                    <textarea name="catatan" rows="3"
                              class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:border-indigo-500 transition resize-none"
                              placeholder="Tambahkan catatan untuk pendaftar..."></textarea>
                </div>

                <div class="flex gap-3">
                    <button type="button" @click="showModal = false"
                            class="flex-1 px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-xl transition">
                        Batal
                    </button>
                    <button type="submit"
                            :class="modalAction === 'diverifikasi'
                                ? 'bg-emerald-600 hover:bg-emerald-700 shadow-emerald-500/30'
                                : 'bg-red-600 hover:bg-red-700 shadow-red-500/30'"
                            class="flex-1 px-4 py-2.5 text-white text-sm font-semibold rounded-xl transition shadow-lg">
                        <span x-text="modalAction === 'diverifikasi' ? 'Ya, Verifikasi' : 'Ya, Tolak'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
