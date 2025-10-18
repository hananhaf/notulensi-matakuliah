<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notulensi - {{ $notulensi->judul }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .title {
            font-size: 24px;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 10px;
        }
        .info-grid {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        .info-row {
            display: table-row;
        }
        .info-label {
            display: table-cell;
            width: 120px;
            font-weight: bold;
            padding: 5px 0;
        }
        .info-value {
            display: table-cell;
            padding: 5px 0;
        }
        .content {
            margin-top: 30px;
        }
        .content-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #1e40af;
        }
        .content-text {
            white-space: pre-wrap;
            line-height: 1.8;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #e5e7eb;
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">{{ $notulensi->judul }}</div>
        
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Mata Kuliah:</div>
                <div class="info-value">{{ $notulensi->jadwal->mataKuliah->nama_matkul }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Dosen:</div>
                <div class="info-value">{{ $notulensi->jadwal->mataKuliah->nama_dosen }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Hari:</div>
                <div class="info-value">{{ $notulensi->jadwal->hari }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Waktu:</div>
                <div class="info-value">{{ $notulensi->jadwal->waktu }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Ruangan:</div>
                <div class="info-value">{{ $notulensi->jadwal->ruangan }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Tanggal:</div>
                <div class="info-value">{{ $notulensi->tanggal_formatted }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">SKS:</div>
                <div class="info-value">{{ $notulensi->jadwal->mataKuliah->sks }} SKS</div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="content-title">Isi Notulensi</div>
        <div class="content-text">{{ $notulensi->isi }}</div>
    </div>

    <div class="footer">
        <p>Dibuat pada: {{ $notulensi->created_at->format('d F Y H:i') }}</p>
        <p>Sistem Notulensi Perkuliahan</p>
    </div>
</body>
</html>
