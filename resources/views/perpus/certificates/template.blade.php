<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sertifikat Library Class</title>

 @php
        
    $numberTop        = $setting->number_top ?? 1.5;
    $numberRight      = $setting->number_right ?? 2;
    $numberFontSize   = $setting->number_font_size ?? 12;

    $nameTop          = $setting->name_top ?? 10.5;
    $nameLeft         = $setting->name_left ?? 14.85;
    $nameFontSize     = $setting->name_font_size ?? 34;

    $descTop          = $setting->description_top ?? 12.5;
    $descLeft         = $setting->description_left ?? 14.85;
    $descWidth        = $setting->description_width ?? 80;
    $descFontSize     = $setting->description_font_size ?? 14;

@endphp

    <style>

        @page {
            size: A4 landscape;
            margin: 0;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: "Times New Roman", serif;
        }

        .certificate {
            position: relative;
            width: 29.7cm;
            height: 21cm;
        }

        .bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 29.7cm;
            height: 21cm;
            z-index: 1;
        }

        .certificate-number {
            position: absolute;
            top: {{ $numberTop }}cm;
            right: {{ $numberRight }}cm;
            font-size: {{ $numberFontSize }}px;
            z-index: 2;
        }

        /*
            Catatan: centering di sini SENGAJA tidak pakai
            "left:50%; transform:translateX(-50%)" karena dompdf
            tidak mendukung CSS transform dengan baik (hasilnya
            teks jadi nempel ke kiri, bukan center). Sebagai
            gantinya dipakai "left:0; width:100%; text-align:center"
            yang didukung penuh oleh dompdf.
        */
        .student-name {

    position:absolute;

    top: {{ $nameTop }}cm;

    left: {{ $nameLeft }}cm;

    width: 100%;

    margin-left:-14.85cm;

}

        /*
            Untuk deskripsi (lebar terbatas sesuai description_width),
            dipakai teknik "left:50%; margin-left:-(width/2)" yang juga
            aman untuk dompdf (margin didukung penuh, transform tidak).
        */
     .description {

    position:absolute;

    top: {{ $descTop }}cm;

    left: {{ $descLeft }}cm;

    width: {{ $descWidth }}%;


    font-size: {{ $descFontSize }}px;

    text-align:center;
    z-index:2;

    line-height:1.5;

}
    </style>
</head>

<body>

<div class="certificate">

    {{-- Background Sertifikat --}}
 @php
    $background = ($setting && $setting->template_path)
        ? storage_path('app/public/' . $setting->template_path)
        : public_path('images/certificates.png');
@endphp

<img
    src="{{ $background }}"
    class="bg"
    alt="Background Sertifikat">
    {{-- Nomor Sertifikat --}}
    <div class="certificate-number">
        No. Sertifikat: {{ $certificate_number }}
    </div>

    {{-- Nama Mahasiswa --}}
    <div class="student-name">
        {{ $student->name }}
    </div>

    {{-- Deskripsi --}}
    <div class="description">
        Telah mengikuti Library Class pada tanggal tersebut<br>
        {{ $student->faculty->name ?? '' }}
    </div>

</div>

</body>
</html>
