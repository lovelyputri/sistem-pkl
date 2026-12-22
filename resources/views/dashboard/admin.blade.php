@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-heading', 'Dashboard')

@section('content')
<div class="dashboard-admin">
    <div class="dashboard-heading">
        <div>
            <h1>Dashboard</h1>
            <p>Selamat datang kembali, {{ auth()->user()->nama_akun ?: 'Admin' }}!</p>
        </div>
        <span class="dashboard-date">{{ $tanggalDashboard }}</span>
    </div>

    <section class="dashboard-stats">
        <article class="stat-card">
            <span class="stat-icon blue">♙</span>
            <div><small>Total Siswa Aktif</small><strong>{{ number_format($totalSiswa, 0, ',', '.') }}</strong><span class="stat-note">Siswa dalam periode PKL</span></div>
        </article>
        <article class="stat-card">
            <span class="stat-icon green">♧</span>
            <div><small>Guru Pembimbing</small><strong>{{ number_format($totalGuru, 0, ',', '.') }}</strong><span class="stat-note">Terdaftar di sistem</span></div>
        </article>
        <article class="stat-card">
            <span class="stat-icon purple">▣</span>
            <div><small>Presensi Hari Ini</small><strong>{{ number_format($absensiHariIni, 0, ',', '.') }}</strong><span class="stat-note">Presensi tercatat</span></div>
        </article>
        <article class="stat-card">
            <span class="stat-icon orange">◷</span>
            <div><small>Menunggu Approval</small><strong>{{ number_format($siswaPending, 0, ',', '.') }}</strong><span class="stat-note">Pendaftaran siswa</span></div>
        </article>
    </section>

    <section class="dashboard-main-grid">
        <article class="dashboard-panel">
            <div class="panel-heading">
                <div><h2>Ringkasan Presensi</h2><p>Status kehadiran siswa hari ini</p></div>
                <a href="{{ route('admin.absensi.index') }}">Lihat detail →</a>
            </div>
            <div class="attendance-summary">
                <div class="attendance-total"><strong>{{ $absensiHariIni }}</strong><span>Total presensi</span></div>
                <div class="attendance-list">
                    <div><span><i class="dot green-dot"></i>Hadir</span><strong>{{ $jumlahHadir }}</strong></div>
                    <div><span><i class="dot orange-dot"></i>Terlambat</span><strong>{{ $jumlahTerlambat }}</strong></div>
                    <div><span><i class="dot blue-dot"></i>Izin</span><strong>{{ $jumlahIzin }}</strong></div>
                    <div><span><i class="dot yellow-dot"></i>Sakit</span><strong>{{ $jumlahSakit }}</strong></div>
                    <div><span><i class="dot red-dot"></i>Alpa</span><strong>{{ $jumlahAlpa }}</strong></div>
                </div>
            </div>
            <div class="panel-note">Rekap presensi tanggal {{ now()->format('d/m/Y') }}</div>
        </article>

        <article class="dashboard-panel">
            <div class="panel-heading">
                <div><h2>Monitoring Jurnal</h2><p>Pengisian jurnal harian siswa</p></div>
                <a href="{{ route('admin.jurnal.index') }}">Lihat detail →</a>
            </div>
            <div class="journal-summary">
                <div class="journal-percent">{{ $persentaseJurnal }}<small>%</small></div>
                <div class="journal-info"><strong>{{ number_format($siswaIsiJurnal, 0, ',', '.') }} siswa mengisi</strong><span>{{ number_format($jurnalBelumIsi, 0, ',', '.') }} siswa belum mengisi</span></div>
            </div>
            <div class="progress-track"><span style="width: {{ $persentaseJurnal }}%"></span></div>
            <div class="progress-caption"><span>Progress hari ini</span><strong>{{ $persentaseJurnal }}%</strong></div>
        </article>
    </section>

    <section class="dashboard-lists-grid">
        <article class="dashboard-panel">
            <div class="panel-heading"><div><h2>Siswa Terbaru</h2><p>Peserta PKL yang baru terdaftar</p></div><a href="{{ route('admin.siswa.index') }}">Lihat semua →</a></div>
            @if($siswaTerbaru->isNotEmpty())
            <div class="table-wrap"><table>
                <thead><tr><th>Nama Siswa</th><th>Sekolah</th><th>Mulai PKL</th><th>Guru Pembimbing</th></tr></thead>
                <tbody>@foreach($siswaTerbaru as $siswa)<tr>
                    <td><div class="student-name">
                    @if($siswa->foto_profil)<img src="{{ asset('storage/'.$siswa->foto_profil) }}" alt="" onerror="this.style.display='none'">@else<span class="avatar-fallback">{{ strtoupper(substr($siswa->nama_lengkap, 0, 1)) }}</span>@endif
                    <strong>{{ $siswa->nama_lengkap }}</strong></div></td>
                    <td>{{ $siswa->nama_sekolah ?: '—' }}</td>
                    <td>{{ $siswa->tanggal_mulai_pkl ? \Carbon\Carbon::parse($siswa->tanggal_mulai_pkl)->format('d M Y') : 'Belum diatur' }}</td>
                    <td>{{ $siswa->nama_guru ?: 'Belum ditugaskan' }}</td>
                </tr>@endforeach</tbody>
            </table></div>
            @else<div class="empty-state">Belum ada data siswa aktif.</div>@endif
        </article>

        <article class="dashboard-panel activity-panel">
            <div class="panel-heading"><div><h2>Aktivitas Terbaru</h2><p>Update presensi dan jurnal siswa</p></div></div>
            @forelse($aktivitasTerbaru as $aktivitas)
            <div class="activity-item">
                <span class="activity-mark {{ $aktivitas['jenis'] === 'absensi' ? 'activity-green' : 'activity-purple' }}">{{ $aktivitas['jenis'] === 'absensi' ? '✓' : '▤' }}</span>
                <div><strong>{{ $aktivitas['judul'] }}</strong><p>{{ $aktivitas['deskripsi'] }}</p><small>{{ \Carbon\Carbon::parse($aktivitas['waktu'])->format('H:i') }} WIB</small></div>
            </div>
            @empty<div class="empty-state">Belum ada aktivitas hari ini.</div>@endforelse
        </article>
    </section>

    <section class="dashboard-shortcuts">
        <a href="{{ route('admin.siswa.index') }}"><span class="shortcut-icon blue">♙</span><span><strong>Kelola Siswa</strong><small>Data peserta PKL</small></span><b>→</b></a>
        <a href="{{ route('admin.guru.index') }}"><span class="shortcut-icon green">♧</span><span><strong>Guru Pembimbing</strong><small>Data guru</small></span><b>→</b></a>
        <a href="{{ route('admin.absensi.index') }}"><span class="shortcut-icon purple">▣</span><span><strong>Data Absensi</strong><small>Monitoring kehadiran</small></span><b>→</b></a>
        <a href="{{ route('admin.jurnal.index') }}"><span class="shortcut-icon orange">▤</span><span><strong>Jurnal Harian</strong><small>Monitoring kegiatan</small></span><b>→</b></a>
    </section>
</div>
@endsection

@push('styles')
<style>
.dashboard-admin{width:100%;min-width:0;color:#1e293b}
.admin-content:has(.dashboard-admin){padding:22px 26px 30px!important;max-width:none}
.dashboard-admin *{box-sizing:border-box}
.dashboard-heading{display:flex;align-items:center;justify-content:space-between;gap:15px;margin-bottom:20px}
.dashboard-heading h1{font-size:23px;font-weight:700;letter-spacing:-.5px;margin:0;color:#172033}
.dashboard-heading p{font-size:12px;color:#64748b;margin:6px 0 0}
.dashboard-date{font-size:11px;color:#475569;background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:10px 13px;white-space:nowrap}
.dashboard-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px}
.stat-card{display:flex;align-items:center;gap:13px;padding:17px;background:#fff;border:1px solid #e5eaf2;border-radius:10px;min-width:0}
.stat-icon,.shortcut-icon{width:43px;height:43px;flex:0 0 43px;border-radius:10px;display:grid;place-items:center;font-size:21px;font-weight:700}
.blue{background:#eaf1ff;color:#3265cc}.green{background:#e9f7ef;color:#28824c}.purple{background:#f0edff;color:#7251c8}.orange{background:#fff1e5;color:#d87925}
.stat-card>div{display:flex;flex-direction:column;gap:4px;min-width:0}
.stat-card small{font-size:10px;color:#64748b}
.stat-card strong{font-size:24px;line-height:1.2;color:#172b55;font-weight:700}
.stat-note{font-size:9px;color:#94a3b8}
.dashboard-main-grid,.dashboard-lists-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:16px}
.dashboard-panel{min-width:0;background:#fff;border:1px solid #e5eaf2;border-radius:10px;padding:19px}
.panel-heading{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:17px}
.panel-heading h2{font-size:14px;font-weight:700;margin:0;color:#1e2d4a}
.panel-heading p{font-size:10px;color:#8793a5;margin:5px 0 0}
.panel-heading>a{font-size:10px;font-weight:600;color:#3265cc;white-space:nowrap}
.attendance-summary{display:flex;align-items:center;gap:28px;padding:10px 4px 17px}
.attendance-total{width:110px;height:110px;flex:0 0 110px;border:10px solid #eaf1ff;border-radius:50%;display:flex;flex-direction:column;align-items:center;justify-content:center}
.attendance-total strong{font-size:25px;color:#244d9e}.attendance-total span{font-size:9px;color:#7c8ba5}
.attendance-list{flex:1;display:grid;gap:11px}
.attendance-list>div{display:flex;justify-content:space-between;align-items:center;font-size:11px;color:#475569}
.attendance-list>div span{display:flex;align-items:center;gap:8px}.attendance-list strong{color:#1e293b}
.dot{width:8px;height:8px;border-radius:50%;display:inline-block}.green-dot{background:#27965a}.orange-dot{background:#ed9c35}.blue-dot{background:#4778dc}.yellow-dot{background:#e4b33e}.red-dot{background:#dc5555}
.panel-note{padding-top:11px;border-top:1px solid #edf0f5;font-size:9px;color:#94a3b8}
.journal-summary{display:flex;align-items:center;gap:17px;padding:10px 2px 20px}
.journal-percent{font-size:40px;font-weight:700;letter-spacing:-1px;color:#2f61c6}.journal-percent small{font-size:18px}
.journal-info{display:flex;flex-direction:column;gap:6px}.journal-info strong{font-size:11px;color:#334155}.journal-info span{font-size:10px;color:#8793a5}
.progress-track{height:8px;border-radius:10px;background:#edf1f7;overflow:hidden}.progress-track span{display:block;height:100%;background:#3970dc;border-radius:10px}
.progress-caption{display:flex;justify-content:space-between;margin-top:8px;font-size:9px;color:#94a3b8}.progress-caption strong{color:#4169bb}
.dashboard-lists-grid .dashboard-panel{padding-bottom:12px}
.table-wrap{overflow-x:auto;width:100%}
.dashboard-admin table{width:100%;border-collapse:collapse;white-space:nowrap}
.dashboard-admin th{text-align:left;font-size:9px;font-weight:600;color:#8490a3;background:#f8fafc;padding:11px 9px}
.dashboard-admin td{font-size:10px;color:#475569;padding:12px 9px;border-bottom:1px solid #edf1f5}
.dashboard-admin tbody tr:last-child td{border-bottom:0}
.student-name{display:flex;align-items:center;gap:8px}.student-name img,.avatar-fallback{width:27px;height:27px;border-radius:50%;object-fit:cover;background:#eaf1ff;color:#3265cc;display:grid;place-items:center;font-size:10px;font-weight:700}
.student-name strong{font-size:10px;font-weight:600;color:#334155}
.activity-item{display:flex;gap:11px;padding:12px 0;border-bottom:1px solid #edf1f5}.activity-item:last-child{border-bottom:0}
.activity-mark{width:28px;height:28px;flex:0 0 28px;border-radius:8px;display:grid;place-items:center;font-size:12px;font-weight:700}
.activity-green{background:#e9f7ef;color:#27824b}.activity-purple{background:#f0edff;color:#7251c8}
.activity-item>div{min-width:0}.activity-item strong{font-size:10px;color:#334155;font-weight:600}.activity-item p{font-size:10px;color:#7b8799;margin:4px 0}.activity-item small{font-size:9px;color:#a0a9b8}
.empty-state{font-size:11px;color:#94a3b8;text-align:center;padding:25px 10px}
.dashboard-shortcuts{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin-top:16px}
.dashboard-shortcuts>a{display:flex;align-items:center;gap:10px;background:#fff;border:1px solid #e5eaf2;border-radius:9px;padding:13px;text-decoration:none}
.dashboard-shortcuts>a>span:nth-child(2){display:flex;flex-direction:column;gap:4px;min-width:0}.dashboard-shortcuts strong{font-size:10px;color:#334155}.dashboard-shortcuts small{font-size:9px;color:#94a3b8}.dashboard-shortcuts b{margin-left:auto;color:#7890b9;font-size:15px}
.shortcut-icon{width:34px;height:34px;flex-basis:34px;font-size:17px;border-radius:8px}
@media(max-width:1100px){.dashboard-stats{grid-template-columns:repeat(2,minmax(0,1fr))}.dashboard-shortcuts{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:760px){.admin-content:has(.dashboard-admin){padding:17px 15px!important}.dashboard-main-grid,.dashboard-lists-grid{grid-template-columns:1fr}.dashboard-heading h1{font-size:21px}.dashboard-panel{padding:15px}.dashboard-stats{gap:10px}.stat-card{padding:13px;gap:10px}.stat-icon{width:36px;height:36px;flex-basis:36px}.stat-card strong{font-size:21px}}
@media(max-width:480px){.dashboard-heading{align-items:flex-start;flex-direction:column}.dashboard-date{font-size:10px}.dashboard-stats{grid-template-columns:1fr 1fr}.stat-card{align-items:flex-start;flex-direction:column}.stat-card strong{font-size:20px}.attendance-summary{gap:15px}.attendance-total{width:85px;height:85px;flex-basis:85px;border-width:8px}.dashboard-shortcuts{grid-template-columns:1fr 1fr}}
</style>
@endpush
