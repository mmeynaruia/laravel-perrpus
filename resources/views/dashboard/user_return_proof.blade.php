<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pengembalian Buku - BOR-D-BOOK</title>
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
        <button onclick="window.print()" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg shadow-lg flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            Cetak Dokumen
        </button>
        <button onclick="window.close()" class="bg-slate-600 hover:bg-slate-700 text-white font-bold py-2 px-4 rounded-lg shadow-lg">Tutup</button>
    </div>

    <!-- Paper Container -->
    <div class="bg-white w-[210mm] min-h-[297mm] p-[20mm] shadow-2xl relative border border-slate-200">
        
        <!-- Header -->
        <div class="text-center border-b-[3px] border-black pb-4 mb-8">
            <h1 class="text-3xl font-extrabold uppercase tracking-wider mb-2 text-green-800">BOR-D-BOOK PERPUSTAKAAN</h1>
            <p class="text-sm">Jln. Buku Bacaan No. 123, Kota Pintar, Indonesia</p>
            <p class="text-sm">Telp: (021) 1234567 | Email: layanan@bordbook.com</p>
        </div>

        <!-- Title -->
        <div class="text-center mb-10">
            <h2 class="text-xl font-bold uppercase underline decoration-2 underline-offset-4">SURAT BUKTI PENGEMBALIAN BUKU</h2>
            <p class="text-sm mt-2">No. Arsip: BDB/KMB/{{ date('Y/m') }}/{{ str_pad($loan->id, 5, '0', STR_PAD_LEFT) }}</p>
        </div>

        <!-- Content -->
        <div class="mb-4">
            <p class="mb-4 text-justify">Pada hari ini, tanggal {{ \Carbon\Carbon::parse($loan->updated_at)->translatedFormat('l, d F Y') }}, telah diterima penyerahan buku dari anggota perpustakaan di bawah ini:</p>
            
            <table class="w-full mb-6 mt-4 text-left border border-slate-300 rounded p-4 block bg-slate-50 border-collapse">
                <tbody>
                    <tr class="border-b border-slate-200">
                        <td class="w-1/4 py-3 px-4 font-semibold">Nama Peminjam</td>
                        <td class="w-[5%] text-center">:</td>
                        <td class="w-[70%] px-4 font-bold">{{ $loan->user->name }}</td>
                    </tr>
                    <tr>
                        <td class="py-3 px-4 font-semibold">Email Utama</td>
                        <td class="text-center">:</td>
                        <td class="px-4">{{ $loan->user->email }}</td>
                    </tr>
                </tbody>
            </table>

            <p class="mb-4 font-bold">Rincian Buku yang Dikembalikan:</p>

            <table class="w-full mb-8 border-collapse border border-slate-800">
                <thead>
                    <tr class="bg-slate-100 uppercase text-xs font-bold leading-normal border-b border-slate-800">
                        <th class="py-3 px-4 text-left border-r border-slate-800">Judul Buku</th>
                        <th class="py-3 px-4 text-center border-r border-slate-800">Kuantitas</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    <tr class="border-b border-slate-800">
                        <td class="py-4 px-4 border-r border-slate-800">
                            <span class="font-bold text-base block mb-1">{{ $loan->book->title }}</span>
                            <span class="block">Karya: {{ $loan->book->author }}</span>
                            <span class="block italic text-slate-600 mt-2">Penerbit: {{ $loan->book->publisher }} ({{ $loan->book->year }})</span>
                        </td>
                        <td class="py-4 px-4 text-center border-r border-slate-800 align-middle">
                            <span class="text-lg font-bold">{{ $loan->jumlah }}</span> Buku
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="bg-green-50/50 p-4 border-l-4 border-green-600 rounded mb-8">
                <h3 class="font-bold text-green-800 mb-1">Status: Selesai (Clear)</h3>
                <p class="text-sm text-green-900">
                    Buku di atas telah dikembalikan secara utuh pada tanggal <strong>{{ \Carbon\Carbon::parse($loan->updated_at)->format('d-m-Y') }}</strong> dan tercatat masuk ke dalam sistem inventaris perpustakaan (Penambahan Stok Berhasil). 
                </p>
                <p class="text-sm mt-2 text-green-800 italic">Peminjam tidak lagi memiliki kewajiban atas tanggungan buku ini di sistem penyewaan kami.</p>
            </div>

        </div>

        <!-- Signatures -->
        <div class="flex justify-between items-end mt-24 pt-10">
            <div class="text-center w-1/3">
                <p class="mb-1">Telah Diterima Oleh:</p>
                <div class="h-24 flex items-end justify-center">
                    <div class="border-b-[1.5px] border-slate-800 w-3/4 mx-auto font-bold uppercase flex justify-center pb-1">
                        <!-- Space for real stamp/signature -->
                            ( Petugas Perpustakaan )
                    </div>
                </div>
            </div>
            <div class="text-center w-1/3">
                <p class="mb-1">Diserahkan Oleh:</p>
                <div class="h-24 flex items-end justify-center">
                    <div class="border-b-[1.5px] border-slate-800 w-3/4 mx-auto font-bold uppercase flex justify-center pb-1">
                        {{ mb_strtoupper($loan->user->name) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="absolute bottom-[20mm] left-[20mm] text-xs text-slate-400">
            * Generated automatically by BOR-D-BOOK System on {{ \Carbon\Carbon::now()->format('Y-m-d H:i') }}.
            <br>
            Reference #{{ md5($loan->id . $loan->updated_at) }}
        </div>
    </div>
</body>
</html>
