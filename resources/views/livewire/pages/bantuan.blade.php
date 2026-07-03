<div class="py-12 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white dark:bg-zinc-900 rounded-3xl p-8 border border-gray-100 dark:border-zinc-700 shadow-sm">

        <h1 class="text-3xl font-black text-gray-900 dark:text-white mb-6">Bantuan</h1>

        <div class="prose dark:prose-invert max-w-none space-y-6 text-gray-700 dark:text-zinc-300 leading-relaxed">

            <h2 class="text-xl font-bold text-gray-900 dark:text-white">Cara Berbelanja</h2>
            <ol class="list-decimal pl-6 space-y-2">
                <li><strong>Pilih Produk</strong> — Jelajahi katalog kami di halaman <a href="{{ route('catalog') }}" class="text-green-700 dark:text-green-400 hover:underline">Produk</a>.</li>
                <li><strong>Masukkan ke Keranjang</strong> — Klik tombol <em>"+ Keranjang"</em> pada produk yang diinginkan.</li>
                <li><strong>Checkout</strong> — Buka <a href="{{ route('cart') }}" class="text-green-700 dark:text-green-400 hover:underline">Keranjang</a> dan klik <em>"Checkout"</em>.</li>
                <li><strong>Isi Alamat & Pilih Kurir</strong> — Lengkapi alamat pengiriman dan pilih jasa kurir.</li>
                <li><strong>Bayar</strong> — Klik <em>"Bayar Sekarang"</em> dan selesaikan pembayaran melalui Midtrans (transfer bank, GoPay, dll).</li>
                <li><strong>Pantau Pesanan</strong> — Status pesanan dapat dilihat di halaman <a href="{{ route('orders.index') }}" class="text-green-700 dark:text-green-400 hover:underline">Pesanan Saya</a>.</li>
            </ol>

            <h2 class="text-xl font-bold text-gray-900 dark:text-white mt-8">Metode Pembayaran</h2>
            <p>Kami menerima pembayaran melalui <strong>Midtrans</strong> yang mendukung:</p>
            <ul class="list-disc pl-6 space-y-1">
                <li>Transfer Bank (BCA, BNI, BRI, Mandiri)</li>
                <li>GoPay, OVO, Dana, ShopeePay</li>
                <li>Kartu Kredit / Debit</li>
                <li>Alfamart / Indomaret</li>
            </ul>

            <h2 class="text-xl font-bold text-gray-900 dark:text-white mt-8">Pengiriman</h2>
            <ul class="list-disc pl-6 space-y-2">
                <li><strong>Kurir tersedia:</strong> JNE, POS Indonesia, TIKI.</li>
                <li><strong>Estimasi pengiriman:</strong> 2-5 hari kerja tergantung lokasi.</li>
                <li><strong>Nomor resi</strong> akan dikirimkan setelah pesanan diproses oleh admin.</li>
                <li>Untuk hewan ternak hidup, pengiriman menggunakan armada khusus — hubungi kami untuk detail.</li>
            </ul>

            <h2 class="text-xl font-bold text-gray-900 dark:text-white mt-8">Pertanyaan Umum</h2>

            <div class="space-y-4 mt-4">
                <div class="bg-gray-50 dark:bg-zinc-800 rounded-2xl p-5">
                    <h3 class="font-bold text-gray-900 dark:text-white mb-1">Apakah hewan ternak dijamin sehat?</h3>
                    <p class="text-sm text-gray-600 dark:text-zinc-400">Ya. Semua hewan telah melalui pemeriksaan kesehatan dan bebas PMK serta penyakit lainnya. Sertifikat kesehatan disertakan.</p>
                </div>
                <div class="bg-gray-50 dark:bg-zinc-800 rounded-2xl p-5">
                    <h3 class="font-bold text-gray-900 dark:text-white mb-1">Bagaimana jika produk rusak saat pengiriman?</h3>
                    <p class="text-sm text-gray-600 dark:text-zinc-400">Kami mengganti 100% produk yang rusak selama ada bukti foto/video saat unpacking. Hubungi kami segera.</p>
                </div>
                <div class="bg-gray-50 dark:bg-zinc-800 rounded-2xl p-5">
                    <h3 class="font-bold text-gray-900 dark:text-white mb-1">Apakah bisa COD (Bayar di Tempat)?</h3>
                    <p class="text-sm text-gray-600 dark:text-zinc-400">Untuk saat ini pembayaran dilakukan di muka melalui Midtrans. Kami sedang mempertimbangkan opsi COD untuk area tertentu.</p>
                </div>
                <div class="bg-gray-50 dark:bg-zinc-800 rounded-2xl p-5">
                    <h3 class="font-bold text-gray-900 dark:text-white mb-1">Berapa minimal pembelian?</h3>
                    <p class="text-sm text-gray-600 dark:text-zinc-400">Tidak ada minimal pembelian. Anda dapat membeli satuan maupun grosir sesuai kebutuhan.</p>
                </div>
            </div>

            <h2 class="text-xl font-bold text-gray-900 dark:text-white mt-8">Kontak Kami</h2>
            <div class="bg-gray-50 dark:bg-zinc-800 rounded-2xl p-6 space-y-3 mt-4">
                <div class="flex items-center gap-3">
                    <span class="text-xl">📍</span>
                    <span class="text-gray-800 dark:text-zinc-200">Jl. H. Amin I No.90, Lenteng Agung, Jagakarsa, Jakarta Selatan 12610</span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-xl">📞</span>
                    <span class="text-gray-800 dark:text-zinc-200">+62 8567288694</span>
                </div>
                <div class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-pink-500 shrink-0"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                    <a href="https://instagram.com/mandiriutamafarm" target="_blank" rel="noopener"
                       class="text-green-700 dark:text-green-400 font-medium hover:underline">@mandiriutamafarm</a>
                </div>
            </div>

        </div>

    </div>
</div>
