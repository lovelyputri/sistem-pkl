@extends('layouts.admin')

@push('styles')
<style>
/* Consistent admin monitoring pages */
.admin-content:has(.admin-monitoring-page){width:100%;max-width:none;margin:0;padding:22px 24px 30px}
.admin-monitoring-page{color:#172b4d}.admin-monitoring-page h1{font-size:23px;font-weight:750;letter-spacing:-.5px;color:#172b4d}.admin-monitoring-page .admin-intro{font-size:12px;line-height:1.6;color:#718096}
.admin-monitoring-page .admin-cards{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:13px;margin:18px 0}.admin-monitoring-page .admin-card{border:1px solid #e5eaf2;border-radius:12px;background:#fff;box-shadow:0 3px 12px #162b5206;padding:16px}.admin-monitoring-page .admin-card-label{font-size:10px;color:#7b8799;font-weight:650}.admin-monitoring-page .admin-card-number{font-size:23px;color:#1b3157;font-weight:800;margin-top:5px}
.admin-monitoring-page .admin-section{background:#fff;border:1px solid #e2e9f5;border-radius:14px;padding:20px;margin:16px 0;box-shadow:0 4px 18px #162b5208}.admin-monitoring-page .admin-section h2{font-size:14px;color:#1b3157;font-weight:750}.admin-monitoring-page label{color:#526078;font-weight:700}.admin-monitoring-page input,.admin-monitoring-page select{min-height:39px;padding:9px 11px!important;border:1px solid #dce3ee!important;border-radius:9px!important;background:#fff!important;color:#334155!important;font-size:11px!important}.admin-monitoring-page select{background-color:#edf3ff!important;color:#244a9b!important}.admin-monitoring-page table{border-collapse:separate!important;border-spacing:0!important;min-width:760px}.admin-monitoring-page th{background:#f3f6fc!important;color:#526783;font-size:10px;font-weight:750;letter-spacing:.25px;border-bottom:1px solid #e5eaf2!important}.admin-monitoring-page td{font-size:12px;color:#334155}.admin-monitoring-page th,.admin-monitoring-page td{padding:12px!important}.admin-monitoring-page tbody tr:hover{background:#f8faff}
.admin-monitoring-page .admin-logout{min-height:38px;padding:10px 13px!important;border-radius:9px!important;background:#17357f!important;color:#fff!important;border:0!important;font-size:11px!important}
@media(max-width:700px){.admin-content:has(.admin-monitoring-page){padding:14px!important}.admin-monitoring-page .admin-cards{grid-template-columns:repeat(2,minmax(0,1fr))}.admin-monitoring-page .admin-section{padding:14px}}
</style>
@endpush

@section('title', 'Jurnal Harian')
@section('page-heading', 'Jurnal Harian')

@section('content')
<div class="admin-monitoring-page">
<h1>Jurnal Harian Siswa</h1>
<p class="admin-intro">Lihat catatan kegiatan PKL yang dikirim siswa.</p>
<form method="GET" class="admin-section" style="display:flex;gap:12px;flex-wrap:wrap;align-items:end">
    <label style="font-size:12px">Tanggal<input type="date" name="tanggal" value="{{ request('tanggal') }}" style="display:block;padding:10px;border:1px solid #d9e1ef;border-radius:7px;margin-top:5px"></label>
    <label style="font-size:12px">Nama siswa<input type="search" name="siswa" value="{{ request('siswa') }}" placeholder="Cari siswa..." style="display:block;padding:10px;border:1px solid #d9e1ef;border-radius:7px;margin-top:5px"></label>
    <button class="admin-logout" type="submit">Filter</button>
    <a class="admin-logout" href="{{ route('admin.jurnal.index') }}">Reset</a>
</form>
<div class="admin-section" style="overflow-x:auto">
<table style="width:100%;border-collapse:collapse;font-size:13px">
<thead><tr><th style="text-align:left;padding:12px;border-bottom:1px solid #e5eaf2">Foto Jurnal</th><th style="text-align:left;padding:12px;border-bottom:1px solid #e5eaf2">Tanggal</th><th style="text-align:left;padding:12px;border-bottom:1px solid #e5eaf2">Siswa</th><th style="text-align:left;padding:12px;border-bottom:1px solid #e5eaf2">Judul</th><th style="text-align:left;padding:12px;border-bottom:1px solid #e5eaf2">Kegiatan</th><th style="text-align:left;padding:12px;border-bottom:1px solid #e5eaf2">Keterangan</th><th style="text-align:left;padding:12px;border-bottom:1px solid #e5eaf2">Aksi</th></tr></thead>
<tbody>
@forelse($jurnals as $jurnal)
<tr><td style="padding:12px;border-bottom:1px solid #eef1f6;min-width:90px">@if($jurnal->image)<a href="{{ asset('storage/'.$jurnal->image) }}" target="_blank" rel="noopener"><img src="{{ asset('storage/'.$jurnal->image) }}" alt="Foto jurnal {{ $jurnal->judul }}" loading="lazy" style="width:76px;height:58px;object-fit:cover;border-radius:9px;border:1px solid #dce5f5;display:block"></a>@else<span style="color:#94a3b8">Tidak ada foto</span>@endif</td><td style="padding:12px;border-bottom:1px solid #eef1f6">{{ optional($jurnal->tanggal)->format('d-m-Y') }}</td><td style="padding:12px;border-bottom:1px solid #eef1f6">{{ $jurnal->siswa->nama_lengkap ?? 'Siswa dihapus' }}</td><td style="padding:12px;border-bottom:1px solid #eef1f6">{{ $jurnal->judul }}</td><td style="padding:12px;border-bottom:1px solid #eef1f6">{{ $jurnal->kegiatan }}</td><td style="padding:12px;border-bottom:1px solid #eef1f6">{{ $jurnal->keterangan ?: '-' }}</td><td style="padding:12px;border-bottom:1px solid #eef1f6"><a href="{{ route('admin.jurnal.show', $jurnal) }}">Detail</a></td></tr>
@empty<tr><td colspan="7" style="padding:18px;text-align:center;color:#64748b">Belum ada jurnal yang sesuai.</td></tr>@endforelse
</tbody></table>
<div style="margin-top:16px">{{ $jurnals->links() }}</div>
</div>
</div>
@endsection
