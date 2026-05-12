<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penampil Hari Otomatis - PHP Switch</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 400px;
        }
        .hari {
            font-size: 3em;
            font-weight: bold;
            color: #667eea;
            margin: 20px 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }
        .tanggal {
            font-size: 1.2em;
            color: #666;
            margin-bottom: 30px;
        }
        .info {
            background: #f8f9ff;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            border-left: 5px solid #667eea;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📅 Hari Ini</h1>
        
        <?php
        // Mengambil tanggal dan hari saat ini
        $tanggal = date('d F Y');
        $hariInggris = date('l'); // Hari dalam bahasa Inggris
        $jam = date('H:i:s');
        
        // Konversi hari dari Inggris ke Indonesia menggunakan SWITCH
        switch(strtolower($hariInggris)) {
            case 'monday':
                $hariIndonesia = "Senin";
                $warna = "#FF6B6B";
                break;
            case 'tuesday':
                $hariIndonesia = "Selasa";
                $warna = "#4ECDC4";
                break;
            case 'wednesday':
                $hariIndonesia = "Rabu";
                $warna = "#45B7D1";
                break;
            case 'thursday':
                $hariIndonesia = "Kamis";
                $warna = "#96CEB4";
                break;
            case 'friday':
                $hariIndonesia = "Jumat";
                $warna = "#FFEAA7";
                break;
            case 'saturday':
                $hariIndonesia = "Sabtu";
                $warna = "#DDA0DD";
                break;
            case 'sunday':
                $hariIndonesia = "Minggu";
                $warna = "#98D8C8";
                break;
            default:
                $hariIndonesia = "Tidak Diketahui";
                $warna = "#999";
        }
        
        // Konversi bulan ke bahasa Indonesia
        $bulan = date('F');
        switch(strtolower($bulan)) {
            case 'january': $bulanInd = 'Januari'; break;
            case 'february': $bulanInd = 'Februari'; break;
            case 'march': $bulanInd = 'Maret'; break;
            case 'april': $bulanInd = 'April'; break;
            case 'may': $bulanInd = 'Mei'; break;
            case 'june': $bulanInd = 'Juni'; break;
            case 'july': $bulanInd = 'Juli'; break;
            case 'august': $bulanInd = 'Agustus'; break;
            case 'september': $bulanInd = 'September'; break;
            case 'october': $bulanInd = 'Oktober'; break;
            case 'november': $bulanInd = 'November'; break;
            case 'december': $bulanInd = 'Desember'; break;
            default: $bulanInd = date('F');
        }
        
        $tanggalIndonesia = date('d') . ' ' . $bulanInd . ' ' . date('Y');
        ?>
        
        <div class="hari" style="color: <?php echo $warna; ?>">
            <?php echo $hariIndonesia; ?>
        </div>
        
        <div class="tanggal">
            <?php echo $tanggalIndonesia; ?>
        </div>
        
        <div class="info">
            <p><strong>Waktu saat ini:</strong> <?php echo $jam; ?></p>
            <p><em>Hari diambil otomatis dari sistem laptop/server</em></p>
        </div>
    </div>
</body>
</html>