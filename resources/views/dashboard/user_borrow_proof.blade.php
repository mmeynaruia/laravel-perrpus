<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Peminjaman Buku - BOR-D-BOOK</title>
    <!-- Use Tailwind CSS for simplicity in layout formatting -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Times New Roman', Times, serif; }
        @media print {
            body { background: white; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .no-print { display: none; }
        }
    </style>
</head>
<body class="bg-slate-100 text-black py-10 flex justify-center">

    <!-- Action Bar (Not Printed) -->
    <div class="fixed top-4 right-4 no-print flex gap-2">
        <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-lg flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            Cetak Dokumen
        </button>
        <button onclick="window.close()" class="bg-slate-600 hover:bg-slate-700 text-white font-bold py-2 px-4 rounded-lg shadow-lg">Tutup</button>
    </div>

    <!-- Paper Container -->
    <div class="bg-white w-[210mm] min-h-[297mm] p-[20mm] shadow-2xl relative border border-slate-200">
        
        <!-- Header -->
        <div class="text-center border-b-[3px] border-black pb-4 mb-8">
            <h1 class="text-3xl font-extrabold uppercase tracking-wider mb-2">BOR-D-BOOK PERPUSTAKAAN</h1>
            <p class="text-sm">Jln. Buku Bacaan No. 123, Kota Pintar, Indonesia</p>
            <p class="text-sm">Telp: (021) 1234567 | Email: layanan@bordbook.com</p>
        </div>

        <!-- Title -->
        <div class="text-center mb-10">
            <h2 class="text-xl font-bold uppercase underline decoration-2 underline-offset-4">BUKTI PERSETUJUAN PEMINJAMAN BUKU</h2>
            <p class="text-sm mt-2">No. Rekam: BDB/PJM/{{ date('Y/m') }}/{{ str_pad($loan->id, 5, '0', STR_PAD_LEFT) }}</p>
        </div>

        <!-- Content -->
        <div class="mb-4">
            <p class="mb-4">Dengan ini menyatakan bahwa anggota perpustakaan di bawah ini:</p>
            
            <table class="w-full mb-6 text-left">
                <tr>
                    <td class="w-1/4 py-1.5 font-semibold">Nama Peminjam</td>
                    <td class="w-[5%] text-center">:</td>
                    <td class="w-[70%]">{{ $loan->user->name }}</td>
                </tr>
                <tr>
                    <td class="py-1.5 font-semibold">Email Utama</td>
                    <td class="text-center">:</td>
                    <td>{{ $loan->user->email }}</td>
                </tr>
            </table>

            <p class="mb-4">Telah diberikan persetujuan untuk meminjam buku sebagai berikut:</p>

            <table class="w-full mb-8 border-collapse border border-slate-800">
                <thead>
                    <tr class="bg-slate-100 uppercase text-xs font-bold leading-normal border-b border-slate-800">
                        <th class="py-3 px-4 text-left border-r border-slate-800">Detail Buku</th>
                        <th class="py-3 px-4 text-center border-r border-slate-800">Kuantitas</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    <tr class="border-b border-slate-800">
                        <td class="py-4 px-4 border-r border-slate-800">
                            <span class="font-bold text-base block mb-1">{{ $loan->book->title }}</span>
                            <span class="block">Penulis: {{ $loan->book->author }}</span>
                            <span class="block">Penerbit: {{ $loan->book->publisher }} ({{ $loan->book->year }})</span>
                        </td>
                        <td class="py-4 px-4 text-center border-r border-slate-800 align-middle">
                            <span class="text-lg font-bold">{{ $loan->jumlah }}</span> Buku
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="bg-slate-50 p-4 border border-slate-300 rounded mb-8">
                <h3 class="font-bold mb-2">Periode Peminjaman Aktif:</h3>
                <div class="flex flex-col gap-1 text-sm">
                    <p><strong>Tanggal Disetujui:</strong> {{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->translatedFormat('l, d F Y') }}</p>
                    <p class="text-red-700"><strong>Batas Waktu Pengembalian (Maks 7 Hari):</strong> {{ \Carbon\Carbon::parse($loan->tanggal_kembali)->translatedFormat('l, d F Y') }}</p>
                </div>
            </div>

            <p class="text-sm leading-relaxed mb-12 italic text-justify">
                <strong>Catatan Penting:</strong> Dokumen ini wajib disimpan secara digital atau dicetak sebagai bukti penyewaan buku yang sah. Peminjam diharapkan mengembalikan fisik buku dalam kondisi baik sesuai batas waktu yang ditetapkan di atas. Denda ketelatan dapat diberlakukan sesuai aturan perpustakaan.
            </p>
        </div>

        <!-- Signatures -->
        <div class="flex justify-between items-end mt-20 pt-10">
            <div class="text-center w-1/3">
                <p class="mb-16">Peminjam,</p>
                <div class="border-b border-slate-800 w-3/4 mx-auto font-bold">{{ mb_strtoupper($loan->user->name) }}</div>
            </div>
            <div class="text-center w-1/3">
                <p class="mb-1">Kota Pustaka, {{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d-m-Y') }}</p>
                <p class="mb-16">Petugas Perpustakaan,</p>
                <div class="border-b border-slate-800 w-3/4 mx-auto font-bold">( ........................................ )</div>
            </div>
        </div>

        <div class="absolute bottom-[20mm] left-[20mm] text-xs text-slate-400">
            * Generated automatically by BOR-D-BOOK System on {{ \Carbon\Carbon::now()->format('Y-m-d H:i') }}
        </div>
    </div>
</body>
</html>
