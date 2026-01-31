<!DOCTYPE html>
<html>
<head>
    <title>Laporan Arsip Surat</title>
    <style>
        body { font-family: sans-serif; }
        
        /* KOP SURAT */
        .header { text-align: center; margin-bottom: 20px; }
        .logo { width: 70px; height: auto; position: absolute; top: 0; }
        .logo-kiri { left: 0; }
        .logo-kanan { right: 0; }
        
        .header h2, .header h3, .header p { margin: 0; }
        .header h2 { font-size: 18px; text-transform: uppercase; }
        .header h3 { font-size: 14px; font-weight: normal; margin-top: 5px; }
        .header p { font-size: 12px; font-style: italic; margin-top: 5px; }
        
        /* GARIS BAWAH KOP */
        .garis { border-top: 3px solid black; margin-top: 10px; margin-bottom: 2px; }
        .garis-tipis { border-top: 1px solid black; margin-bottom: 20px; }

        /* TABEL DATA */
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; text-align: center; }
        
        /* TANDA TANGAN */
        .ttd-container { width: 100%; margin-top: 50px; }
        .ttd-box { width: 30%; float: right; text-align: center; }
    </style>
</head>
<body>

    <div class="header">
        <img src="{{ public_path('img/kubar.png') }}" class="logo logo-kiri">
        <img src="{{ public_path('img/pupr.png') }}" class="logo logo-kanan">
        
        <h2>Pemerintah Kabupaten Kutai Barat</h2>
        <h2>Dinas Pekerjaan Umum dan Penataan Ruang</h2>
        <h3>Jl. Sendawar Raya, Pusat Perkantoran Pemkab Kutai Barat</h3>
        <p>Email: dinaspupr@kutaibarat.go.id | Website: pupr.kutaibarat.go.id</p>
    </div>

    <div class="garis"></div>
    <div class="garis-tipis"></div>

    <h3 style="text-align: center; margin-bottom: 20px;">LAPORAN ARSIP SURAT MASUK</h3>

    <table>
        <thead>
            <tr>
                <th style="width: 5%">No</th>
                <th style="width: 20%">Nomor Surat</th>
                <th style="width: 20%">Pengirim</th>
                <th style="width: 30%">Perihal</th>
                <th style="width: 15%">Tanggal Surat</th>
                <th style="width: 10%">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($surat as $key => $s)
            <tr>
                <td style="text-align: center;">{{ $key + 1 }}</td>
                <td>{{ $s->no_surat }}</td>
                <td>{{ $s->pengirim }}</td>
                <td>{{ $s->perihal }}</td>
                <td>{{ date('d-m-Y', strtotime($s->tgl_surat)) }}</td>
                <td style="text-align: center;">{{ $s->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="ttd-container">
        <div class="ttd-box">
            <p>Sendawar, {{ date('d F Y') }}</p>
            <p>Kepala Dinas,</p>
            <br><br><br>
            <p><strong><u>PILIP, S.T.,M.Si</u></strong></p>
            <p>NIP.19691124 200003 1 005</p>
        </div>
    </div>

</body>
</html>