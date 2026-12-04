<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Bulk Surat PKL</title>
    @include('surat._styles_pengantar')
</head>

<body>

    @foreach ($data as $item)
        @php
            $noSurat = \App\Models\SuratPengantar::generateNomorSurat();
        @endphp

        @include('surat._body_pengantar', [
            'pengajuan' => $item,
            'noSurat' => $noSurat,
        ])

        @if (!$loop->last)
            <div style="page-break-after: always;"></div>
        @endif
    @endforeach

</body>

</html>
