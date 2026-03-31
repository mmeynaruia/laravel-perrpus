<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Peminjaman - {{ $reportDate }}</title>
    <style>
        /* Base styles for screen and print */
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f3f4f6; /* Visible on screen */
            color: #111827;
        }

        .report-container {
            max-width: 21cm; /* A4 width */
            min-height: 29.7cm; /* A4 height */
            margin: 2rem auto;
            background-color: #ffffff;
            padding: 2cm;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            box-sizing: border-box;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 1.5rem;
            margin-bottom: 2rem;
        }

        .header h1 {
            font-size: 24px;
            font-weight: bold;
            margin: 0 0 0.5rem 0;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #ea580c; /* Orange 600 */
        }

        .header p {
            margin: 0;
            color: #4b5563;
            font-size: 14px;
        }

        .meta-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            font-size: 13px;
        }

        .meta-info div {
            font-weight: bold;
            color: #374151;
        }

        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            margin-bottom: 2rem;
        }

        th, td {
            border: 1px solid #d1d5db;
            padding: 10px 8px;
            text-align: left;
        }

        th {
            background-color: #f9fafb;
            font-weight: bold;
            color: #374151;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.05em;
        }

        tr:nth-child(even) {
            background-color: #fcfcfc;
        }

        /* Status Colors for Print clarity */
        .status {
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
        }
        .status-dipinjam { color: #2563eb; }
        .status-dikembalikan { color: #16a34a; }
        .status-ditolak { color: #dc2626; }
        .status-pending { color: #ca8a04; }

        .footer {
            margin-top: 4rem;
            display: flex;
            justify-content: flex-end;
            font-size: 13px;
        }

        .signature-box {
            text-align: center;
            width: 200px;
        }

        .signature-line {
            margin-top: 60px;
            border-top: 1px solid #111827;
            padding-top: 5px;
            font-weight: bold;
        }

        /* Controls only visible on screen */
        .no-print {
            text-align: center;
            margin: 1rem 0;
        }

        .print-button {
            background-color: #ea580c;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .print-button:hover { background-color: #c2410c; }
        .back-button {
            text-decoration: none;
            color: #ea580c;
            font-weight: bold;
            margin-right: 15px;
            font-size: 14px;
        }

        /* Essential Print Overrides */
        @media print {
            body {
                background-color: #ffffff;
            }
            .report-container {
                margin: 0;
                padding: 0;
                box-shadow: none;
                width: 100%;
                max-width: none;
            }
            .no-print {
                display: none !important;
            }
            @page {
                size: A4;
                margin: 2cm;
            }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <a href="{{ route('dashboard.petugas') }}" class="back-button">&larr; Kembali ke Dashboard</a>
        <button onclick="window.print()" class="print-button">Buka Dialog Print / PDF</button>
    </div>

    <div class="report-container">
        <!-- Header -->
        <div class="header">
            <h1>Laporan Peminjaman Perpustakaan</h1>
            <p>Data Peminjaman Buku Bulan {{ $reportDate }}</p>
        </div>

        <!-- Meta Information -->
        <div class="meta-info">
            <div>Periode: {{ $reportDate }}</div>
            <div>Dicetak Tanggal: {{ \Carbon\Carbon::now()->format('d M Y, H:i') }}</div>
        </div>

        <!-- Data Table -->
        <table>
            <thead>
                <tr>
                    <th style="width: 5%; text-align: center;">No</th>
                    <th style="width: 15%;">Tgl Pinjam</th>
                    <th style="width: 25%;">Nama Peminjam</th>
                    <th style="width: 30%;">Judul Buku</th>
                    <th style="width: 8%; text-align: center;">Qty</th>
                    <th style="width: 17%;">Status / Kembali</th>
                </tr>
            </thead>
            <tbody>
                @forelse($loans as $index => $loan)
                    <tr>
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td>{{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d/m/Y') }}</td>
                        <td>
                            <strong>{{ $loan->user->name }}</strong><br>
                            <span style="font-size: 10px; color: #6b7280;">{{ $loan->user->email }}</span>
                        </td>
                        <td>{{ $loan->book->title }}</td>
                        <td style="text-align: center;">{{ $loan->jumlah }}</td>
                        <td>
                            <span class="status status-{{ $loan->status }}">{{ $loan->status }}</span>
                            @if($loan->status === 'dikembalikan')
                                <div style="font-size: 10px; margin-top: 4px; color: #4b5563;">
                                    {{ \Carbon\Carbon::parse($loan->updated_at)->format('d/m/Y') }}
                                </div>
                            @elseif($loan->status === 'dipinjam')
                                <div style="font-size: 10px; margin-top: 4px; color: #dc2626;">
                                    Jatuh Tempo: {{ \Carbon\Carbon::parse($loan->tanggal_kembali)->format('d/m/Y') }}
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 20px; font-style: italic; color: #6b7280;">
                            Tidak ada data peminjaman di bulan ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Footer / Signature -->
        <div class="footer">
            <div class="signature-box">
                <div>Petugas Perpustakaan,</div>
                <div class="signature-line">{{ auth()->user()->name ?? 'Administrator' }}</div>
            </div>
        </div>
    </div>

    <script>
        // Optional: Auto-trigger print dialog when page loads
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
