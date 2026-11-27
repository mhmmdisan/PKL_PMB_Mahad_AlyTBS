@component('mail::message')
# Kepada, {{ $nama }}

Selamat! Pendaftaran mahasantri baru **Ma'had Aly TBS Kudus** anda telah berhasil. Berikut informasi terkait biaya
pendaftaran mahasantri baru dan akun PMB anda.

{{-- Kotak pembayaran --}}
## Biaya Pendaftaran Mahasantri Baru

<table style="width:100%; border: 1px solid #b9b9b9; border-radius: 5px; padding: 15px;">
    <tr>
        <td><strong>Biaya Pendaftaran</strong></td>
        <td>: <strong>Rp. 250.000,-</strong></td>
    </tr>
    <tr>
        <td><strong>Infaq Kemahasantrian</strong></td>
        <td>: <strong>Rp. 100.000,-</strong></td>
    </tr>
    <tr>
        <td><strong>Uang Gedung</strong></td>
        <td>: <strong>Rp. {{ $biaya_uang_gedung }} (Bagi Pendaftar {{ $alumni_tbs }})</strong></td>
    </tr>
    <tr>
        <td><strong>Uang UKT Semester</strong></td>
        <td>: <strong>Rp. 800.000,-</strong></td>
    </tr>
    <tr>
        <td><strong>No. Bank BSI</strong></td>
        <td>: <strong>5894258970 a.n. Ma'had Aly Tasywiquth</strong></td>
    </tr>
    <tr>
        <td><strong>Tempat Pembayaran</strong></td>
        <td>
            <ul>
                <li>Bank Syariah Indonesia (BSI)</li>
            </ul>
        </td>
    </tr>
</table>

<small><em>Silahkan lakukan pembayaran biaya pendaftaran dengan nominal yang tertera. Kemudian kirim bukti pembayaran ke
        nomor 0857 4054 5860.</em></small>
{{-- End Kotak pembayaran --}}

<!-- {{-- Kotak akun --}}
### Akun PMB Anda


{{--  <table style="width:100%; border: 1px solid #b9b9b9; border-radius: 5px; padding: 15px;">
    <tr>
        <td><strong>Email</strong></td>
        <td>: {{ $email }}</td>
    </tr>
    <tr>
        <td><strong>Password</strong></td>
        <td>: {{ $password }}</td>
    </tr>
</table>  --}}

{{--  <small><em>Silakan gunakan kredensial ini untuk login ke sistem.</em></small>  --}}

@component('mail::button', ['url' => 'http://example.com/login'])
Login Sekarang
@endcomponent

{{-- End Kotak akun --}} -->

{{-- Kotak peringatan --}}
@component('mail::panel', ['bg_color' => '#ffcccc'])
### **⚠ PERHATIAN!!**
Waspada terhadap segala macam bentuk penipuan yang mengatasnamakan **Ma'had Aly TBS Kudus**.
@endcomponent
{{-- End Kotak peringatan --}}

Terima kasih,
{{ config('app.name') }}
@endcomponent