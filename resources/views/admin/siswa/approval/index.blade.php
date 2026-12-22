@extends('layouts.admin')

@section('title', 'Persetujuan Siswa')
@section('page-heading', 'Persetujuan Siswa')

@push('styles')
<style>
.admin-content:has(.approval-page),.admin-content:has(.approval-detail-page){width:100%;max-width:none;margin:0;padding:22px 24px 30px}.approval-page,.approval-detail-page{color:#172b4d}.approval-page h1,.approval-detail-page h1{font-size:23px;font-weight:750;letter-spacing:-.5px;color:#172b4d}.approval-page .admin-intro,.approval-detail-page .admin-intro{font-size:12px;color:#718096;line-height:1.6}
.approval-page .admin-section,.approval-detail-page .admin-section{background:#fff;border:1px solid #e2e9f5;border-radius:15px;padding:20px;margin-top:16px;box-shadow:0 5px 18px #162b5208}.approval-page label{font-size:11px!important;font-weight:700!important;color:#526078!important}.approval-page input,.approval-page select{min-height:40px;padding:10px 12px!important;border:1px solid #dce3ee!important;border-radius:9px!important;background:#fff!important;color:#334155!important;font-size:12px!important}.approval-page select{background-color:#edf3ff!important;color:#244a9b!important}.approval-page table{border-collapse:separate!important;border-spacing:0!important;min-width:800px}.approval-page th{background:#f3f6fc!important;color:#526783;font-size:10px}.approval-page td,.approval-page th{padding:12px!important}.approval-page tbody tr:hover{background:#f8faff}
.approval-detail-page .approval-hero{display:flex;align-items:center;gap:16px;flex-wrap:wrap;padding:25px;border-radius:18px;background:linear-gradient(115deg,#122b68,#214b9d 62%,#3972ce);color:#fff;box-shadow:0 10px 24px #17357f1f}.approval-detail-page .approval-avatar{width:76px;height:76px;display:grid;place-items:center;flex:0 0 76px;border:2px solid #ffffff70;border-radius:50%;background:#ffffff20;font-size:25px;font-weight:800}.approval-detail-page .approval-hero h1{color:#fff;margin:0 0 6px;font-size:22px}.approval-detail-page .approval-hero p{margin:0;color:#dce8ff;font-size:12px}.approval-detail-page .approval-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px}.approval-detail-page .approval-item{padding:13px;border:1px solid #edf1f7;border-radius:11px;background:#fbfcff;min-width:0}.approval-detail-page .approval-item label{display:block;font-size:10px;color:#8996aa;margin-bottom:6px}.approval-detail-page .approval-item strong{font-size:12px;color:#2b3b55;overflow-wrap:anywhere}.approval-detail-page .approval-detail-head{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:18px}.approval-detail-page .approval-detail-head>a{padding:10px 14px;border:1px solid #dce4ef;border-radius:9px;color:#425574;background:#fff;font-size:12px}
@media(max-width:700px){.admin-content:has(.approval-page),.admin-content:has(.approval-detail-page){padding:14px!important}.approval-page .admin-section,.approval-detail-page .admin-section{padding:14px}.approval-detail-page .approval-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:450px){.approval-detail-page .approval-grid{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
<div class="approval-page">
    <h1>Persetujuan Pendaftaran Siswa</h1>
    <p class="admin-intro">Periksa data pendaftar, lihat detailnya, lalu tentukan status pendaftaran.</p>

    @if (session('success'))
        <p style="padding:12px;background:#dcfce7;color:#166534;border-radius:8px;margin-bottom:16px">{{ session('success') }}</p>
    @endif
    @if (session('info'))
        <p style="padding:12px;background:#e0f2fe;color:#075985;border-radius:8px;margin-bottom:16px">{{ session('info') }}</p>
    @endif
    @if ($errors->any())
        <div style="padding:12px;background:#fee2e2;color:#991b1b;border-radius:8px;margin-bottom:16px">
            @foreach ($errors->all() as $error)<p style="margin:0 0 4px">{{ $error }}</p>@endforeach
        </div>
    @endif

    <div class="admin-section">
        <form method="GET" action="{{ route('admin.siswa.approval.index') }}" style="display:flex;gap:12px;align-items:end;flex-wrap:wrap;margin-bottom:20px">
            <div style="flex:1;min-width:220px">
                <label for="cari" style="display:block;font-size:13px;font-weight:600;color:#334155;margin-bottom:7px">Cari siswa</label>
                <input id="cari" name="cari" type="search" value="{{ $cari }}" placeholder="Nama, email, atau NISN..." style="width:100%;box-sizing:border-box;padding:11px 12px;border:1px solid #cbd5e1;border-radius:8px">
            </div>
            <div style="min-width:180px">
                <label for="status" style="display:block;font-size:13px;font-weight:600;color:#334155;margin-bottom:7px">Status pendaftaran</label>
                <select id="status" name="status" style="width:100%;padding:11px 12px;border:1px solid #cbd5e1;border-radius:8px;background:#fff">
                    <option value="" @selected($status === '')>Semua status</option>
                    <option value="pending" @selected($status === 'pending')>Menunggu</option>
                    <option value="approved" @selected($status === 'approved')>Disetujui</option>
                    <option value="rejected" @selected($status === 'rejected')>Ditolak</option>
                </select>
            </div>
            <button type="submit" style="padding:11px 16px;background:#17357f;color:#fff;border:0;border-radius:8px;cursor:pointer">Terapkan</button>
            @if ($cari !== '' || $status !== '')
                <a href="{{ route('admin.siswa.approval.index') }}" style="padding:11px 14px;color:#475569;text-decoration:none;border:1px solid #cbd5e1;border-radius:8px">Reset</a>
            @endif
        </form>

        <p style="margin:0 0 12px;color:#64748b;font-size:13px">Menampilkan {{ $pendaftar->firstItem() ?? 0 }}–{{ $pendaftar->lastItem() ?? 0 }} dari {{ $pendaftar->total() }} pendaftar</p>

        <div style="overflow-x:auto">
            <table style="width:100%;border-collapse:collapse;min-width:980px">
                <thead><tr style="background:#f8fafc;text-align:left">
                    <th style="padding:12px;width:55px">No.</th><th style="padding:12px">Nama</th><th style="padding:12px">Email</th><th style="padding:12px">NISN</th><th style="padding:12px">Sekolah</th><th style="padding:12px">Status</th><th style="padding:12px">Aksi</th>
                </tr></thead>
                <tbody>
                @forelse ($pendaftar as $user)
                    <tr style="border-top:1px solid #e5eaf2">
                        <td style="padding:12px;color:#64748b">{{ $pendaftar->firstItem() + $loop->index }}</td>
                        <td style="padding:12px">{{ $user->siswa?->nama_lengkap ?? 'Data siswa belum tersedia' }}</td>
                        <td style="padding:12px">{{ $user->email }}</td>
                        <td style="padding:12px">{{ $user->siswa?->nisn ?? '-' }}</td>
                        <td style="padding:12px">{{ $user->siswa?->sekolah?->nama_sekolah ?? '-' }}</td>
                        <td style="padding:12px">
                            @if ($user->status === 'approved')
                                <span style="display:inline-block;padding:5px 9px;border-radius:999px;background:#dcfce7;color:#166534;font-size:12px">Disetujui</span>
                            @elseif ($user->status === 'rejected')
                                <span style="display:inline-block;padding:5px 9px;border-radius:999px;background:#fee2e2;color:#991b1b;font-size:12px">Ditolak</span>
                            @else
                                <span style="display:inline-block;padding:5px 9px;border-radius:999px;background:#fef3c7;color:#92400e;font-size:12px">Menunggu</span>
                            @endif
                        </td>
                        <td style="padding:12px;white-space:nowrap">
                            <a href="{{ route('admin.siswa.approval.show', $user) }}" style="display:inline-block;padding:7px 10px;border:1px solid #cbd5e1;border-radius:6px;color:#334155;font-size:12px">Detail</a>
                            @if ($user->status === 'pending')
                                <form method="POST" action="{{ route('admin.siswa.approval.approve', $user) }}" style="display:inline" onsubmit="return confirm('Yakin ingin menyetujui pendaftaran siswa ini?')">
                                    @csrf @method('PATCH')
                                    <button type="submit" style="padding:7px 10px;background:#dcfce7;color:#166534;border:0;border-radius:6px;cursor:pointer">Setujui</button>
                                </form>
                                <a href="{{ route('admin.siswa.approval.show', $user) }}#tolak" style="display:inline-block;padding:7px 10px;background:#fee2e2;color:#991b1b;border-radius:6px;font-size:12px">Tolak</a>
                            @else
                                <span style="color:#64748b;font-size:12px;margin-left:5px">Sudah diproses</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="padding:24px;text-align:center;color:#64748b">Tidak ada pendaftar yang cocok dengan pencarian atau filter ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div style="margin-top:16px">{{ $pendaftar->links() }}</div>
    </div>
</div>
@endsection
