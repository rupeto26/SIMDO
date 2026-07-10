# 01 PROJECT VISION

# 1. Latar Belakang

Saat ini setiap jenis surat biasanya dibuat dengan kode yang berbeda.
Akibatnya setiap ada Surat Tugas baru, Nota Dinas baru, atau Berita Acara baru, programmer harus mengubah source code.

SIMDO menghilangkan pendekatan tersebut.

Aplikasi tidak mengenal jenis surat.

Aplikasi hanya mengenal Template.

# 2. Visi

Membangun sebuah Dynamic Document Engine yang mampu menghasilkan berbagai dokumen dinas menggunakan template DOCX tanpa mengubah source code.

# 3. Misi

- Seluruh dokumen berasal dari Template Studio.
- Seluruh data berasal dari Master Data.
- Seluruh form dibangun otomatis dari metadata template.
- Word mengikuti template 100%.
- PDF berasal dari hasil Word.

# 4. Permasalahan Saat Ini

- Banyak hardcode.
- Sulit menambah jenis surat.
- Format sering berubah.
- Font dan margin sering berbeda.
- Maintenance mahal.

# 5. Solusi

Menggunakan Template Studio.

Admin cukup mengunggah template DOCX kemudian melakukan mapping placeholder.

Generator membaca metadata dan membangun form secara otomatis.

# 6. Prinsip Desain

1. Template Driven.
2. Metadata Driven.
3. Tidak ada hardcode jenis surat.
4. Generator hanya mengganti placeholder.
5. Style selalu mengikuti template.

# 7. Ruang Lingkup Batch Berikutnya

- ERD
- Master Data
- Template Studio
- Placeholder Engine
- Document Engine
- Dynamic Form
- Word Engine
- PDF Engine
