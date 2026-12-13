<!DOCTYPE html>
<html>
<head>
    <title>Detail Pegawai - {{ $pegawai->nama }}</title>
    <style>
        body { font-family: sans-serif; font-size: 13px; padding: 20px; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .card-table { width: 100%; }
        .card-table td { padding: 10px; vertical-align: top; }
        .foto-box { width: 150px; border: 1px solid #ccc; text-align: center; padding: 5px; }
        .label { font-weight: bold; width: 150px; }
        .titik-dua { width: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>BIODATA INDIVIDU PEGAWAI</h2>
        <h3>SISTEM INFORMASI KEPEGAWAIAN</h3>
    </div>

    <table class="card-table">
        <tr>
            <td>
                <table width="100%">
                    <tr>
                        <td class="label">ID Pegawai</td>
                        <td class="titik-dua">:</td>
                        <td>{{ $pegawai->id_pegawai }}</td>
                    </tr>
                    <tr>
                        <td class="label">NIP / Jabatan</td>
                        <td class="titik-dua">:</td>
                        <td>{{ $pegawai->nip }}</td>
                    </tr>
                    <tr>
                        <td class="label">Nama Lengkap</td>
                        <td class="titik-dua">:</td>
                        <td>{{ $pegawai->nama }}</td>
                    </tr>
                    <tr>
                        <td class="label">Jenis Kelamin</td>
                        <td class="titik-dua">:</td>
                        <td>{{ $pegawai->jk }}</td>
                    </tr>
                    <tr>
                        <td class="label">Alamat</td>
                        <td class="titik-dua">:</td>
                        <td>{{ $pegawai->alamat }}</td>
                    </tr>
                    <tr>
                        <td class="label">No. HP</td>
                        <td class="titik-dua">:</td>
                        <td>{{ $pegawai->no_hp }}</td>
                    </tr>
                    <tr>
                        <td class="label">Email</td>
                        <td class="titik-dua">:</td>
                        <td>{{ $pegawai->email }}</td>
                    </tr>
                    <tr>
                        <td class="label">Status Keaktifan</td>
                        <td class="titik-dua">:</td>
                        <td><strong>{{ $pegawai->keterangan }}</strong></td>
                    </tr>
                </table>
            </td>
            
            <td width="160px">
                <div class="foto-box">
                    @if($pegawai->foto)
                        <img src="{{ public_path('storage/' . $pegawai->foto) }}" width="140px" alt="Foto Pegawai">
                    @else
                        <div style="height: 180px; padding-top: 70px; background: #eee; color: #666;">No Photo</div>
                    @endif
                </div>
            </td>
        </tr>
    </table>
</body>
</html>