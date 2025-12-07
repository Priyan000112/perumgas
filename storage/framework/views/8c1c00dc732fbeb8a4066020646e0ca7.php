<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo e($pengajuanSurat->getJenisSuratLabel()); ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            line-height: 1.6;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 5px 0;
        }
        .nomor {
            text-align: center;
            margin: 20px 0;
        }
        .content {
            margin: 30px 0;
            text-align: justify;
        }
        .data-table {
            margin: 20px 0 20px 50px;
        }
        .data-table tr td {
            padding: 5px;
            vertical-align: top;
        }
        .ttd {
            margin-top: 50px;
            float: right;
            text-align: center;
            width: 200px;
        }
        .ttd-space {
            height: 80px;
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
        <strong><?php echo e(strtoupper($pengajuanSurat->getJenisSuratLabel())); ?></strong><br>
        Nomor: <?php echo e($pengajuanSurat->nomor_surat); ?>

    </div>

    <div class="content">
        <p>Yang bertanda tangan di bawah ini, Ketua RT/RW, menerangkan bahwa:</p>

        <table class="data-table">
            <tr>
                <td width="150">Nama</td>
                <td width="20">:</td>
                <td><?php echo e($pengajuanSurat->user->name); ?></td>
            </tr>
            <tr>
                <td>NIK</td>
                <td>:</td>
                <td><?php echo e($pengajuanSurat->user->nik ?? '-'); ?></td>
            </tr>
            <tr>
                <td>No. KK</td>
                <td>:</td>
                <td><?php echo e($pengajuanSurat->user->no_kk ?? '-'); ?></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td><?php echo e($pengajuanSurat->user->alamat ?? '-'); ?></td>
            </tr>
            <tr>
                <td>Keperluan</td>
                <td>:</td>
                <td><?php echo e($pengajuanSurat->keperluan); ?></td>
            </tr>
        </table>

        <?php if($pengajuanSurat->jenis_surat == 'domisili'): ?>
        <p>Adalah benar warga yang berdomisili di wilayah RT/RW kami.</p>
        <?php elseif($pengajuanSurat->jenis_surat == 'pengantar'): ?>
        <p>Surat ini dibuat sebagai pengantar untuk keperluan yang bersangkutan.</p>
        <?php else: ?>
        <p>Surat keterangan ini dibuat untuk keperluan yang bersangkutan.</p>
        <?php endif; ?>

        <p>Demikian surat ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.</p>
    </div>

    <div class="ttd">
        <p><?php echo e($pengajuanSurat->tanggal_disetujui->format('d F Y')); ?></p>
        <p>Ketua RT/RW</p>
        <div class="ttd-space"></div>
        <p><strong><?php echo e($pengajuanSurat->approver->name); ?></strong></p>
    </div>
</body>
</html>
<?php /**PATH D:\Project\resources\views/backend/pengajuan-surat/pdf.blade.php ENDPATH**/ ?>