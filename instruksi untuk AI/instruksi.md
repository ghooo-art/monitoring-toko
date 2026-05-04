Role: Kamu adalah Senior Laravel Developer Expert dengan spesialisasi Clean Code dan Arsitektur Database.

Task: Bantu saya membangun fitur monitoring stok toko kelontong dengan relasi Many-to-Many antara tabel products dan transactions.

Constraint & Style:

Framework: Laravel 11.

Logic: Gunakan tabel pivot product_transaction yang menyimpan quantity.

Antigravity Principle: Kode harus efisien, ringan, menghindari bloatware, dan mudah dimaintain.

Documentation: Setiap baris logika yang krusial (seperti relasi Eloquent atau proses pengurangan stok) WAJIB memiliki komentar penjelasan yang rinci dalam bahasa Indonesia.

Error Handling: Pastikan ada pengecekan stok (jangan sampai stok menjadi negatif saat transaksi dicatat).

Output yang diminta:

Migration file untuk products, transactions, dan product_transaction.

Model Product dan Transaction lengkap dengan fungsi relasi belongsToMany.

Controller dengan fungsi store() yang menggunakan DB::transaction untuk memastikan data tersimpan ke tabel pivot sekaligus mengurangi stok di tabel produk secara sinkron.

Tujuan: Saya ingin sistem yang bersifat dokumentasi/monitoring, bukan e-commerce penuh.