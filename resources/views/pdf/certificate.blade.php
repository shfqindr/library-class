<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <title>Sertifikat Library Class</title>

    <style>

        @page {
            size: A4 landscape;
            margin:0;
        }


        body {

            margin:0;
            padding:0;

            font-family:"Times New Roman", serif;

        }


        .certificate {

            position:relative;

            width:29.7cm;

            height:21cm;

            overflow:hidden;

        }


        .bg {

            position:absolute;

            top:0;
            left:0;

            width:29.7cm;
            height:21cm;

            z-index:1;

        }


        .layer {

            position:absolute;

            z-index:2;

        }


    </style>

</head>


<body>


<div class="certificate">


@php

/*
|--------------------------------------------------------------------------
| Background Template
|--------------------------------------------------------------------------
*/

$background = ($setting && $setting->template_path)

    ? storage_path(
        'app/public/'.$setting->template_path
      )

    : public_path(
        'images/certificates.png'
      );



/*
|--------------------------------------------------------------------------
| Default Layout
|--------------------------------------------------------------------------
*/

$numberTop =
$setting->number_top ?? 1.5;


$numberRight =
$setting->number_right ?? 2;


$numberFont =
$setting->number_font_size ?? 12;



$nameTop =
$setting->name_top ?? 10.5;


$nameLeft =
$setting->name_left ?? 14.85;


$nameFont =
$setting->name_font_size ?? 34;



$descriptionTop =
$setting->description_top ?? 12.5;


$descriptionLeft =
$setting->description_left ?? 14.85;


$descriptionWidth =
$setting->description_width ?? 80;


$descriptionFont =
$setting->description_font_size ?? 14;


@endphp



{{-- BACKGROUND --}}

<img
    src="{{ $background }}"
    class="bg">



{{-- NOMOR SERTIFIKAT --}}

<div
class="layer"

style="
top:{{ $numberTop }}cm;
right:{{ $numberRight }}cm;
font-size:{{ $numberFont }}px;
">

No. Sertifikat:
{{ $certificate_number ?? '-' }}

</div>




{{-- NAMA MAHASISWA --}}

<div

class="layer"

style="
top:{{ $nameTop }}cm;
left:{{ $nameLeft }}cm;
font-size:{{ $nameFont }}px;

transform:translateX(-50%);

font-weight:bold;

text-transform:uppercase;

white-space:nowrap;

">

{{ $student->name }}

</div>




{{-- DESKRIPSI --}}

<div

class="layer"

style="
top:{{ $descriptionTop }}cm;
left:{{ $descriptionLeft }}cm;

width:{{ $descriptionWidth }}%;

font-size:{{ $descriptionFont }}px;

transform:translateX(-50%);

text-align:center;

line-height:1.5;

">

Telah dinyatakan <strong>LULUS</strong>
mengikuti Library Class

<br>

{{ $student->faculty->name ?? '' }}


</div>



</div>


</body>

</html>