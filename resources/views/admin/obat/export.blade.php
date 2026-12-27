<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Data Obat</title>

    @if ($printPdf ?? false)
        @include('admin.template.pdf', [
            'orientation' => 'portrait',
        ])
    @else
        @include('admin.template.excel')
    @endif
</head>

<body>
    <table border="1">
        <thead>
            <tr>
                <th style="font-weight: bold; text-align: center;">No</th>
                <th style="font-weight: bold; text-align: center;">Nama Obat</th>
                <th style="font-weight: bold; text-align: center;">Kemasan</th>
                <th style="font-weight: bold; text-align: center;">Harga</th>
                <th style="font-weight: bold; text-align: center;">Stok</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($obats as $index => $obat)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $obat->nama_obat }}</td>
                    <td>{{ $obat->kemasan }}</td>
                    <td>{{ $obat->harga }}</td>
                    <td>{{ $obat->stok }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
