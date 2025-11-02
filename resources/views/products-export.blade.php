@php
    use Carbon\Carbon;
    
    // Format periode di view
    $startDate = $products->min('created_at');
    $endDate = $products->max('created_at');
    $formattedStart = $startDate ? Carbon::parse($startDate)->translatedFormat('d F Y') : '-';
    $formattedEnd = $endDate ? Carbon::parse($endDate)->translatedFormat('d F Y') : '-';
    
    // Encode logo ke base64 untuk JPG
    $logoPath = public_path('images/logo.png');
    $logoBase64 = '';
    if (file_exists($logoPath)) {
        $imageData = base64_encode(file_get_contents($logoPath));
        $logoBase64 = 'data:image/png;base64,' . $imageData;
    }
@endphp

<div style="font-family:sans-serif; margin:32px; font-size:12px;">
    {{-- Header --}}
    <div style="text-align:center; margin-bottom:16px; position:relative;">
        @if(isset($isJPG) && $isJPG)
            {{-- JPG pakai base64 --}}
            @if($logoBase64)
                <img src="{{ $logoBase64 }}" alt="Logo" style="position:absolute; left:-5px; top:-5px; width:75px;">
            @endif
        @else
            {{-- PDF pakai path lokal --}}
            <img src="file://{{ public_path('images/logo.png') }}" alt="Logo" style="position:absolute; left:-5px; top:-5px; width:75px;">
        @endif

        <h2 style="font-weight:bold; text-transform:uppercase; margin:0;">PT CONNECTECH INDONESIA</h2>
        <h3 style="font-weight:bold; margin:4px 0;">Rekap Mutasi Stok Bulanan</h3>
        <p style="margin-top:8px;">Periode: {{ $formattedStart }} - {{ $formattedEnd }}</p>
    </div>

    {{-- Tabel --}}
    <table style="width:100%; border-collapse:collapse; border:1px solid #000; margin-top:16px;">
        <thead>
            <tr>
                <th style="border:1px solid #000; padding:6px; background:#cce0ff;">Name</th>
                <th style="border:1px solid #000; padding:6px; background:#cce0ff;">Unit</th>
                <th style="border:1px solid #000; padding:6px; background:#cce0ff;">Category</th>
                <th style="border:1px solid #000; padding:6px; background:#cce0ff;">Description</th>
                <th style="border:1px solid #000; padding:6px; background:#cce0ff;">Stock</th>
                <th style="border:1px solid #000; padding:6px; background:#cce0ff;">Supplier</th>
                <th style="border:1px solid #000; padding:6px; background:#cce0ff;">Tanggal Masuk</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $p)
            <tr>
                <td style="border:1px solid #000; padding:6px;">{{ $p->product_name }}</td>
                <td style="border:1px solid #000; padding:6px;">{{ $p->unit }}</td>
                <td style="border:1px solid #000; padding:6px;">{{ $p->type }}</td>
                <td style="border:1px solid #000; padding:6px;">{{ $p->information }}</td>
                <td style="border:1px solid #000; padding:6px; text-align:center;">{{ $p->qty }}</td>
                <td style="border:1px solid #000; padding:6px;">{{ $p->producer }}</td>
                <td style="border:1px solid #000; padding:6px;">{{ $p->created_at->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Catatan --}}
    <p style="font-size:11px; margin-top:12px;">
        * Data ini bersifat rahasia. Tanggal cetak: {{ now()->format('d F Y, H:i') }}
    </p>

    {{-- Tanda tangan --}}
    <div style="text-align:right; margin-top:40px;">
        <p style="margin-bottom:6px;">Diketahui,</p>
        <p style="margin-bottom:6px;">Kepala Logistik</p>
        <div style="height:80px;"></div>
        <p style="margin-top:4px;">Afifah Fadilah</p>
    </div>
</div>