<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $pengajuanSurat->getJenisSuratLabel() }}</title>
    <style>
        @page {
            margin: 20mm;
        }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            line-height: 1.4;
            font-size: 12pt;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 3px solid #000;
            padding-bottom: 8px;
        }
        .header h2 {
            margin: 3px 0;
            font-size: 14pt;
        }
        .header p {
            margin: 3px 0;
            font-size: 11pt;
        }
        .nomor {
            text-align: center;
            margin: 15px 0;
        }
        .content {
            margin: 15px 0;
            text-align: justify;
        }
        .content p {
            margin: 8px 0;
        }
        .data-table {
            margin: 15px 0 15px 50px;
        }
        .data-table tr td {
            padding: 3px;
            vertical-align: top;
        }
        .ttd {
            margin-top: 30px;
            float: right;
            text-align: center;
            width: 200px;
        }
        .ttd p {
            margin: 5px 0;
        }
        .ttd-space {
            height: 60px;
        }
        .clear {
            clear: both;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>PEMERINTAH DAERAH</h2>
        <h2>RT/RW</h2>
        <p>Alamat: [Alamat RT/RW]</p>
    </div>

    <div class="nomor">
        <strong>{{ strtoupper($pengajuanSurat->getJenisSuratLabel()) }}</strong><br>
        Nomor: {{ $pengajuanSurat->nomor_surat }}
    </div>

    <div class="content">
        <p>Yang bertanda tangan di bawah ini, Ketua RT/RW, menerangkan bahwa:</p>

        <table class="data-table">
            <tr>
                <td width="150">Nama</td>
                <td width="20">:</td>
                <td>{{ $pengajuanSurat->user->name }}</td>
            </tr>
            <tr>
                <td>NIK</td>
                <td>:</td>
                <td>{{ $pengajuanSurat->user->nik ?? '-' }}</td>
            </tr>
            <tr>
                <td>No. KK</td>
                <td>:</td>
                <td>{{ $pengajuanSurat->user->no_kk ?? '-' }}</td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td>{{ $pengajuanSurat->user->alamat ?? '-' }}</td>
            </tr>
            <tr>
                <td>Keperluan</td>
                <td>:</td>
                <td>{{ $pengajuanSurat->keperluan }}</td>
            </tr>
        </table>

        @if($pengajuanSurat->jenis_surat == 'domisili')
        <p>Adalah benar warga yang berdomisili di wilayah RT/RW kami.</p>
        @elseif($pengajuanSurat->jenis_surat == 'pengantar')
        <p>Surat ini dibuat sebagai pengantar untuk keperluan yang bersangkutan.</p>
        @else
        <p>Surat keterangan ini dibuat untuk keperluan yang bersangkutan.</p>
        @endif

        <p>Demikian surat ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.</p>
    </div>

    <div class="ttd">
        <p>{{ $pengajuanSurat->tanggal_disetujui->format('d F Y') }}</p>
        <p>Ketua RT/RW</p>
        <div class="ttd-space"></div>
        <p><strong>{{ $pengajuanSurat->approver->name }}</strong></p>
    </div>
    
    <div class="clear"></div>
</body>
</html>
