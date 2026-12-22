@extends('layouts.admin')

@section('title', 'Detail Pendaftar')
@section('page-heading', 'Detail Pendaftar')

@push('styles')
<style>
.admin-content:has(.approval-page),.admin-content:has(.approval-detail-page){width:100%;max-width:none;margin:0;padding:22px 24px 30px}.approval-page,.approval-detail-page{color:#172b4d}.approval-page h1,.approval-detail-page h1{font-size:23px;font-weight:750;letter-spacing:-.5px;color:#172b4d}.approval-page .admin-intro,.approval-detail-page .admin-intro{font-size:12px;color:#718096;line-height:1.6}
.approval-page .admin-section,.approval-detail-page .admin-section{background:#fff;border:1px solid #e2e9f5;border-radius:15px;padding:20px;margin-top:16px;box-shadow:0 5px 18px #162b5208}.approval-page label{font-size:11px!important;font-weight:700!important;color:#526078!important}.approval-page input,.approval-page select{min-height:40px;padding:10px 12px!important;border:1px solid #dce3ee!important;border-radius:9px!important;background:#fff!important;color:#334155!important;font-size:12px!important}.approval-page select{background-color:#edf3ff!important;color:#244a9b!important}.approval-page table{border-collapse:separate!important;border-spacing:0!important;min-width:800px}.approval-page th{background:#f3f6fc!important;color:#526783;font-size:10px}.approval-page td,.approval-page th{padding:12px!important}.approval-page tbody tr:hover{background:#f8faff}
.approval-detail-page .approval-hero{display:flex;align-items:center;gap:16px;flex-wrap:wrap;padding:25px;border-radius:18px;background:linear-gradient(115deg,#122b68,#214b9d 62%,#3972ce);color:#fff;box-shadow:0 10px 24px #17357f1f}.approval-detail-page .approval-avatar{width:76px;height:76px;display:grid;place-items:center;flex:0 0 76px;border:2px solid #ffffff70;border-radius:50%;background:#ffffff20;font-size:25px;font-weight:800}.approval-detail-page .approval-hero h1{color:#fff;margin:0 0 6px;font-size:22px}.approval-detail-page .approval-hero p{margin:0;color:#dce8ff;font-size:12px}.approval-detail-page .admin-section>div[style*='grid-template-columns']{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px}.approval-detail-page .admin-section>div[style*='grid-template-columns']>div{padding:13px;border:1px solid #edf1f7;border-radius:11px;background:#fbfcff;min-width:0}.approval-detail-page .admin-section>div[style*='grid-template-columns'] p{font-size:10px;color:#8996aa;margin:0 0 6px}.approval-detail-page .admin-section>div[style*='grid-template-columns'] strong{font-size:12px;color:#2b3b55;overflow-wrap:anywhere}.approval-detail-page .approval-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px}.approval-detail-page .approval-item{padding:13px;border:1px solid #edf1f7;border-radius:11px;background:#fbfcff;min-width:0}.approval-detail-page .approval-item label{display:block;font-size:10px;color:#8996aa;margin-bottom:6px}.approval-detail-page .approval-item strong{font-size:12px;color:#2b3b55;overflow-wrap:anywhere}.approval-detail-page .approval-detail-head{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:18px}.approval-detail-page .approval-detail-head>a{padding:10px 14px;border:1px solid #dce4ef;border-radius:9px;color:#425574;background:#fff;font-size:12px}
@media(max-width:700px){.admin-content:has(.approval-page),.admin-content:has(.approval-detail-page){padding:14px!important}.approval-page .admin-section,.approval-detail-page .admin-section{padding:14px}.approval-detail-page .approval-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:450px){.approval-detail-page .approval-grid{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
<div class="approval-detail-page">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:20px">
        <div>
            <h1 style="margin:0">Detail Pendaftar</h1>
            <p class="admin-intro" style="margin-bottom:0">Periksa informasi siswa sebelum memproses pendaftaran.</p>
        </div>
        <a href="{{ route('admin.siswa.approval.index') }}" style="padding:10px 14px;border:1px solid #cbd5e1;border-radius:8px;color:#334155">Kembali ke daftar</a>
    </div>

    @if (session('success'))
        <p style="padding:12px;background:#dcfce7;color:#166534;border-radius:8px;margin-bottom:16px">{{ session('success') }}</p>
    @endif
    @if ($errors->any())
        <div style="padding:12px;background:#fee2e2;color:#991b1b;border-radius:8px;margin-bottom:16px">
            @foreach ($errors->all() as $error)<p style="margin:0 0 4px">{{ $error }}</p>@endforeach
        </div>
    @endif

    <div class="admin-section" style="margin-top:0">
        <h2 style="font-size:17px;margin-bottom:16px">Informasi Akun</h2>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:18px">
            <div><p>Nama lengkap</p><strong>{{ $user->siswa?->nama_lengkap ?? '-' }}</strong></div>
            <div><p>Email</p><strong>{{ $user->email }}</strong></div>
            <div><p>NISN</p><strong>{{ $user->siswa?->nisn ?? '-' }}</strong></div>
            <div><p>Nomor telepon</p><strong>{{ $user->siswa?->no_telepon ?? '-' }}</strong></div>
            <div><p>Status pendaftaran</p>
                @if ($user->status === 'approved')
                    <span style="display:inline-block;padding:5px 9px;border-radius:999px;background:#dcfce7;color:#166534;font-size:12px">Disetujui</span>
                @elseif ($user->status === 'rejected')
                    <span style="display:inline-block;padding:5px 9px;border-radius:999px;background:#fee2e2;color:#991b1b;font-size:12px">Ditolak</span>
                @else
                    <span style="display:inline-block;padding:5px 9px;border-radius:999px;background:#fef3c7;color:#92400e;font-size:12px">Menunggu</span>
                @endif
            </div>
        </div>
    </div>

    <div class="admin-section">
        <h2 style="font-size:17px;margin-bottom:16px">Informasi Data Sekolah dan PKL</h2>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:18px">
            <div><p>Tempat lahir</p><strong>{{ $user->siswa?->tempat_lahir ?? '-' }}</strong></div>
            <div><p>Tanggal lahir</p><strong>{{ $user->siswa?->tanggal_lahir?->format('d-m-Y') ?? '-' }}</strong></div>
            <div><p>Jenis kelamin</p><strong>{{ $user->siswa?->jenis_kelamin ?? '-' }}</strong></div>
            <div><p>Sekolah</p><strong>{{ $user->siswa?->sekolah?->nama_sekolah ?? '-' }}</strong></div>
            <div><p>Alamat sekolah</p><strong>{{ $user->siswa?->sekolah?->alamat ?? '-' }}</strong></div>
            <div><p>Kelas</p><strong>{{ $user->siswa?->kelas?->nama_kelas ?? '-' }}</strong></div>
            <div><p>Jurusan</p><strong>{{ $user->siswa?->jurusan?->nama_jurusan ?? '-' }}</strong></div>
            <div><p>Tanggal mulai PKL</p><strong>{{ $user->siswa?->tanggal_mulai_pkl?->format('d-m-Y') ?? '-' }}</strong></div>
            <div><p>Tanggal selesai PKL</p><strong>{{ $user->siswa?->tanggal_selesai_pkl?->format('d-m-Y') ?? '-' }}</strong></div>
        </div>
    </div>

    @if ($user->status === 'rejected' && $user->alasan_penolakan)
        <div class="admin-section">
            <h2 style="font-size:17px;margin-bottom:8px">Alasan Penolakan</h2>
            <p>{{ $user->alasan_penolakan }}</p>
        </div>
    @endif

    @if ($user->status === 'pending')
        <div class="admin-section" style="display:flex;gap:12px;align-items:center;flex-wrap:wrap">
            <form method="POST" action="{{ route('admin.siswa.approval.approve', $user) }}" onsubmit="return confirm('Yakin ingin menyetujui pendaftaran siswa ini?')">
                @csrf
                @method('PATCH')
                <button type="submit" style="padding:10px 15px;background:#15803d;color:#fff;border:0;border-radius:8px;cursor:pointer">Setujui pendaftaran</button>
            </form>
            <span style="color:#64748b;font-size:13px">Jika ditolak, isi alasan penolakan di bawah ini.</span>
        </div>

        <div class="admin-section" id="tolak">
            <h2 style="font-size:17px;margin-bottom:8px">Tolak Pendaftaran</h2>
            <p style="margin-bottom:14px">Alasan akan disimpan bersama status pendaftaran sebagai catatan admin.</p>
            <form method="POST" action="{{ route('admin.siswa.approval.reject', $user) }}" onsubmit="return confirm('Yakin ingin menolak pendaftaran ini? Pastikan alasan sudah benar.')">
                @csrf
                @method('PATCH')
                <label for="alasan_penolakan" style="display:block;font-size:13px;font-weight:600;margin-bottom:7px">Alasan penolakan <span style="color:#b91c1c">*</span></label>
                <textarea id="alasan_penolakan" name="alasan_penolakan" required minlength="5" maxlength="1000" rows="4" placeholder="Contoh: Data sekolah belum sesuai, silakan periksa kembali informasi yang diisi." style="width:100%;box-sizing:border-box;padding:12px;border:1px solid #cbd5e1;border-radius:8px;font:inherit;resize:vertical">{{ old('alasan_penolakan') }}</textarea>
                <button type="submit" style="margin-top:12px;padding:10px 15px;background:#b91c1c;color:#fff;border:0;border-radius:8px;cursor:pointer">Konfirmasi penolakan</button>
            </form>
        </div>
    @endif
</div>
@endsection
