<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi Validasi Akun UMKM</title>
</head>
<body style="margin: 0; padding: 0; background-color: #F8F9FA; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #212529;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding: 30px 15px;">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 580px; background-color: #FFFFFF; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(56, 0, 10, 0.08);">
                    <tr>
                        <td style="background-color: #38000A; padding: 24px 30px; text-align: center;">
                            <h2 style="margin: 0; color: #FFFFFF; font-size: 20px; letter-spacing: 0.5px;">
                                SIG-Katalog <span style="color: #FFA896;">Batik Pesindon</span>
                            </h2>
                            <p style="margin: 6px 0 0; color: #FFA896; font-size: 13px;">
                                Paguyuban Pengrajin Kampung Batik Pesindon Pekalongan
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 32px 30px;">
                            <p style="margin: 0 0 16px; font-size: 15px;">
                                Halo, <strong>{{ $user->name }}</strong>
                            </p>

                            @if($status === 'approved')
                                <div style="background-color: #E8F5E9; border-left: 4px solid #2E7D32; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px;">
                                    <strong style="color: #1B5E20; font-size: 14px;">Selamat! Pendaftaran Akun UMKM Anda Telah Disetujui</strong>
                                </div>

                                <p style="margin: 0 0 16px; font-size: 14px; line-height: 1.6; color: #495057;">
                                    Pengurus Paguyuban Kampung Batik Pesindon telah memvalidasi pendaftaran toko Anda:
                                </p>

                                <table width="100%" cellpadding="8" cellspacing="0" style="background-color: #F8F9FA; border-radius: 8px; margin-bottom: 22px; font-size: 14px;">
                                    <tr>
                                        <td width="35%" style="color: #6C757D;">Nama Toko</td>
                                        <td style="font-weight: bold; color: #38000A;">{{ $user->umkmProfile->nama_toko ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td style="color: #6C757D;">Email Login</td>
                                        <td style="font-weight: bold;">{{ $user->email }}</td>
                                    </tr>
                                </table>

                                <p style="margin: 0 0 24px; font-size: 14px; line-height: 1.6; color: #495057;">
                                    Akun Anda kini sudah aktif. Silakan masuk ke dashboard UMKM untuk menentukan titik koordinat lokasi toko pada peta SIG dan mengunggah katalog produk batik Anda.
                                </p>

                                <div style="text-align: center; margin-bottom: 24px;">
                                    <a href="{{ route('login') }}" style="display: inline-block; background-color: #CD1C18; color: #FFFFFF; text-decoration: none; font-weight: bold; padding: 12px 28px; border-radius: 8px; font-size: 14px;">
                                        Login ke Dashboard UMKM
                                    </a>
                                </div>
                            @else
                                <div style="background-color: #FFEBEE; border-left: 4px solid #C62828; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px;">
                                    <strong style="color: #B71C1C; font-size: 14px;">Pemberitahuan Status Pendaftaran UMKM</strong>
                                </div>

                                <p style="margin: 0 0 16px; font-size: 14px; line-height: 1.6; color: #495057;">
                                    Mohon maaf, pendaftaran akun untuk usaha <strong>{{ $user->umkmProfile->nama_toko ?? '-' }}</strong> belum dapat disetujui oleh Pengurus Paguyuban Kampung Batik Pesindon karena data belum memenuhi kriteria keanggotaan.
                                </p>

                                <p style="margin: 0 0 16px; font-size: 14px; line-height: 1.6; color: #495057;">
                                    Silakan hubungi pengurus paguyuban secara langsung apabila memerlukan informasi lebih lanjut atau ingin mengajukan verifikasi ulang.
                                </p>
                            @endif

                            <hr style="border: none; border-top: 1px solid #E9ECEF; margin: 24px 0;">
                            <p style="margin: 0; font-size: 12px; color: #6C757D; text-align: center;">
                                Email ini dikirim otomatis oleh sistem SIG-Katalog UMKM Batik Pesindon Pekalongan.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>