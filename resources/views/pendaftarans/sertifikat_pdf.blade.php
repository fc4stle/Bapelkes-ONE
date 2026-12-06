<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sertifikat - {{ $pendaftaran->pelatihan->nama }}</title>
    <style>
        @page {
            margin: 0;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            margin: 0;
            padding: 0;
            background: #fff;
        }
        .sertifikat {
            /* dompdf tidak menghitung box-sizing: ukuran dikurangi padding dan bingkai agar pas satu halaman A4 landscape */
            width: 267mm;
            height: 178mm;
            padding: 40px;
            box-sizing: border-box;
            position: relative;
            background: #F5F1E8;
            border: 20px solid #004858;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            font-size: 28px;
            color: #12292F;
            margin: 0;
            letter-spacing: 2px;
        }
        .header h2 {
            font-size: 36px;
            color: #004858;
            margin: 10px 0;
            text-transform: uppercase;
        }
        .content {
            text-align: center;
            margin: 40px 0;
        }
        .content p {
            font-size: 16px;
            color: #5B6B70;
            line-height: 1.8;
        }
        .nama-peserta {
            font-size: 32px;
            font-weight: bold;
            color: #12292F;
            margin: 20px 0;
            border-bottom: 2px solid #004858;
            display: inline-block;
            padding-bottom: 10px;
        }
        .pelatihan {
            font-size: 22px;
            font-weight: bold;
            color: #004858;
            margin: 15px 0;
        }
        .footer {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 50px;
            padding: 0 40px;
        }
        .footer .kode {
            font-size: 10px;
            color: #94a3b8;
            font-family: monospace;
        }
        .footer .tanggal {
            font-size: 12px;
            color: #64748b;
        }
        .stempel {
            text-align: center;
            opacity: 0.6;
        }
        .stempel p {
            font-size: 12px;
            color: #004858;
            margin: 0;
        }
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 100px;
            color: rgba(122, 31, 43, 0.03);
            pointer-events: none;
            font-weight: bold;
        }
        .footer-note {
            font-size: 9px;
            color: #64748b;
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="sertifikat">
        <div class="watermark">CONTOH</div>
        <div class="header">
            <h1>JOGJAKES</h1>
            <h2>Sertifikat Penyelesaian</h2>
            <p style="color: #64748b; font-size: 14px;">Health Training Center - Yogyakarta</p>
        </div>
        <div class="content">
            <p>Diberikan kepada:</p>
            <div class="nama-peserta">{{ $pendaftaran->data_diri['nama'] ?? '-' }}</div>
            <p>telah berhasil menyelesaikan pelatihan</p>
            <div class="pelatihan">{{ $pendaftaran->pelatihan->nama }}</div>
            <p>
                diselenggarakan pada tanggal
                <strong>{{ $pendaftaran->pelatihan->tanggal_mulai->translatedFormat('d M Y') }}</strong>
                sampai
                <strong>{{ $pendaftaran->pelatihan->tanggal_selesai->translatedFormat('d M Y') }}</strong>
                di {{ $pendaftaran->pelatihan->lokasi }}
            </p>
        </div>
        <div class="footer">
            <div class="kode">
                <p>No. Sertifikat: {{ $pendaftaran->kode_sertifikat }}</p>
                <p>Verifikasi: {{ url('/verify/' . $pendaftaran->kode_sertifikat) }}</p>
            </div>
            <div class="stempel">
                <p>__________</p>
                <p style="font-size: 11px; margin-top: 5px;">Kepala (simulasi)</p>
            </div>
            <div class="tanggal">
                <p>Diterbitkan: {{ $pendaftaran->sertifikat_generated_at->translatedFormat('d M Y') }}</p>
            </div>
        </div>
        <div class="footer-note">
            Dokumen simulasi proyek akademik UNY, bukan sertifikat resmi.
        </div>
    </div>
</body>
</html>
