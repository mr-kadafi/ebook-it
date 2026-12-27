(() => {
    const languageKey = 'ebook-it-language';
    const root = document.documentElement;
    const originalText = new WeakMap();
    const originalAttributes = new WeakMap();
    const english = {
        'Login | EBook-IT': 'Sign in | EBook-IT',
        'Katalog Buku | EBook-IT': 'Book Catalog | EBook-IT',
        'Dashboard | EBook-IT Admin': 'Dashboard | EBook-IT Admin',
        'Data Buku | EBook-IT Admin': 'Book Data | EBook-IT Admin',
        'Tambah Buku | EBook-IT': 'Add Book | EBook-IT',
        'Edit Buku | EBook-IT': 'Edit Book | EBook-IT',
        'Data Pengguna | EBook-IT Admin': 'User Management | EBook-IT Admin',
        'Tambah Pengguna | EBook-IT Admin': 'Add User | EBook-IT Admin',
        'Edit Pengguna | EBook-IT Admin': 'Edit User | EBook-IT Admin',
        'Buka atau tutup sidebar': 'Open or close sidebar',
        'EBook-IT Administration': 'EBook-IT Administration',
        'Explore Technology. Expand Your Knowledge.': 'Explore Technology. Expand Your Knowledge.',
        'Home': 'Home',
        'Logout': 'Log out',
        'Dashboard': 'Dashboard',
        'Data Buku': 'Book Data',
        'Data Pengguna': 'User Management',
        'Tambah Buku': 'Add Book',
        'Edit Buku': 'Edit Book',
        'Tambah Pengguna': 'Add User',
        'Edit Pengguna': 'Edit User',
        'Formulir Pengguna Baru': 'New User Form',
        'Formulir Edit Pengguna': 'Edit User Form',
        'Daftar Koleksi Buku': 'Book Collection',
        'Daftar Pengguna': 'User List',
        'Pencarian Buku': 'Search Books',
        'Pencarian Pengguna': 'Search Users',
        'Judul, ISBN, kategori, atau pengarang': 'Title, ISBN, category, or author',
        'Nama, username, atau email': 'Name, username, or email',
        'Kategori': 'Category',
        'Semua Kategori': 'All Categories',
        'Semua Hak Akses': 'All Roles',
        'Hak Akses': 'Role',
        'Pilih kategori buku': 'Select a book category',
        'No.': 'No.',
        'Cover': 'Cover',
        'Cover Buku': 'Book Cover',
        'ISBN': 'ISBN',
        'Judul': 'Title',
        'Judul Buku': 'Book Title',
        'Pengarang': 'Author',
        'Penerbit': 'Publisher',
        'Ukuran Halaman': 'Page Size',
        'Edisi/Cetakan': 'Edition/Printing',
        'Edisi / Cetakan': 'Edition / Printing',
        'Tahun Terbit': 'Publication Year',
        'Aksi': 'Actions',
        'Halaman': 'Page',
        'dari': 'of',
        'buku': 'books',
        'pengguna': 'users',
        'Menampilkan': 'Showing',
        'Maksimal': 'Maximum',
        'data per halaman': 'items per page',
        'Belum ada data buku yang tersedia.': 'No books are available yet.',
        'Tidak ada buku yang cocok dengan pencarian atau filter.': 'No books match your search or filters.',
        'Belum ada data pengguna yang tersedia.': 'No users are available yet.',
        'Tidak ada pengguna yang cocok dengan pencarian atau filter.': 'No users match your search or filters.',
        'Total Buku': 'Total Books',
        'Kategori Buku': 'Book Categories',
        'Total Pengguna': 'Total Users',
        'Administrator': 'Administrator',
        'Pengguna Biasa': 'Regular Users',
        'Pengguna': 'User',
        'Nama Pengguna': 'Name',
        'Username': 'Username',
        'Email': 'Email',
        'Tanggal Dibuat': 'Date Created',
        'Keluar': 'Log out',
        'Kelola Pengguna': 'Manage Users',
        'Informasi Aplikasi': 'Application Information',
        'Nama Aplikasi': 'Application Name',
        'Jenis Aplikasi': 'Application Type',
        'Versi Aplikasi': 'Application Version',
        'Katalog Buku Digital': 'Digital Book Catalog',
        'Akses Cepat': 'Quick Actions',
        'Tambahkan koleksi buku IT': 'Add an IT book to the collection',
        'Kelola akun pengguna aplikasi': 'Manage application user accounts',
        'Lihat Katalog': 'View Catalog',
        'Pratinjau halaman katalog buku': 'Preview the book catalog',
        'Selamat bekerja di panel administrator EBook-IT. Kelola koleksi buku dan pengguna dengan mudah.': 'Welcome to the EBook-IT administration panel. Manage books and users with ease.',
        'EBook-IT merupakan platform katalog buku digital yang berfokus pada bidang Information Technology. Platform ini menyediakan referensi teknologi untuk mahasiswa, pelajar, dan praktisi IT.': 'EBook-IT is a digital book catalog focused on Information Technology. It provides technology references for university students, learners, and IT professionals.',
        'merupakan platform katalog buku digital yang berfokus pada bidang Information Technology. Platform ini menyediakan referensi teknologi untuk mahasiswa, pelajar, dan praktisi IT.': 'is a digital book catalog focused on Information Technology. It provides technology references for university students, learners, and IT professionals.',
        'Informasi Pengguna': 'User Information',
        'Keamanan Akun': 'Account Security',
        'Pengaturan Hak Akses': 'Role Settings',
        'Nama Lengkap': 'Full Name',
        'Alamat Email': 'Email Address',
        'Konfirmasi Password': 'Confirm Password',
        'Konfirmasi Password Baru': 'Confirm New Password',
        'Role Pengguna': 'User Role',
        'Password Baru': 'New Password',
        'Gunakan huruf, angka, titik, garis bawah, atau tanda hubung.': 'Use letters, numbers, periods, underscores, or hyphens.',
        'Password minimal terdiri dari 8 karakter.': 'Password must be at least 8 characters.',
        'Password baru minimal terdiri dari 8 karakter.': 'New password must be at least 8 characters.',
        'Hak akses menentukan menu dan fitur yang dapat digunakan.': 'The role determines which menus and features are available.',
        'Informasi:': 'Information:',
        'Akun pengguna baru akan disimpan ke database EBook-IT. Pastikan data yang dimasukkan sudah benar sebelum menyimpan. Password akan disimpan dalam bentuk hash untuk menjaga keamanan akun.': 'The new user will be saved to the EBook-IT database. Check the details before saving. Passwords are securely stored as hashes.',
        'Perbarui informasi akun dan hak akses pengguna.': 'Update the user account information and role.',
        'Kosongkan kedua kolom password jika tidak ingin mengubah password pengguna.': 'Leave both password fields empty to keep the current password.',
        'Perubahan password hanya dilakukan jika kedua kolom password diisi.': 'The password changes only when both password fields are filled in.',
        'Informasi Buku': 'Book Information',
        'Isi dengan tanda - jika ISBN tidak tersedia.': 'Enter a hyphen if the ISBN is unavailable.',
        'Upload Cover': 'Upload Cover',
        'Pilih gambar': 'Choose image',
        'Belum ada file dipilih': 'No file selected',
        'Belum ada file baru dipilih': 'No new file selected',
        'Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB. Cover bersifat opsional.': 'JPG, JPEG, PNG, or WEBP. Maximum 2 MB. Cover is optional.',
        'Kosongkan jika tidak ingin mengganti cover.': 'Leave empty to keep the current cover.',
        'Hapus Cover': 'Remove Cover',
        'Batalkan Cover Baru': 'Cancel New Cover',
        'Akses Buku Digital': 'Digital Book Access',
        'Link Google Drive': 'Google Drive Link',
        'Masukkan tautan Google Drive yang dapat diakses oleh pengguna.': 'Enter a Google Drive link that users can access.',
        'Pastikan tautan Google Drive dapat diakses oleh pengguna.': 'Make sure users can access the Google Drive link.',
        'Kembali': 'Back',
        'Reset': 'Reset',
        'Simpan Buku': 'Save Book',
        'Simpan Perubahan': 'Save Changes',
        'Simpan Pengguna': 'Save User',
        'Perbarui informasi koleksi buku digital EBook-IT.': 'Update the EBook-IT digital book information.',
        'Tambahkan koleksi buku digital baru ke katalog EBook-IT.': 'Add a new digital book to the EBook-IT catalog.',
        'Nomor ISBN atau - jika tidak tersedia': 'ISBN or - if unavailable',
        'Masukkan judul buku': 'Enter the book title',
        'Nama pengarang': 'Author name',
        'Nama penerbit': 'Publisher name',
        'Contoh: 17 x 24 cm': 'Example: 17 x 24 cm',
        'Contoh: Edisi 1, Cetakan 2': 'Example: Edition 1, Printing 2',
        'Contoh: 2025': 'Example: 2025',
        'Ganti Cover Buku': 'Change Book Cover',
        'Login': 'Sign in',
        'Welcome Back!': 'Welcome Back!',
        'Silakan masuk untuk mengakses koleksi buku Teknologi Informasi.': 'Sign in to access the Information Technology book collection.',
        'Username atau Email': 'Username or Email',
        'Password': 'Password',
        'Masukkan username atau email': 'Enter your username or email',
        'Masukkan password': 'Enter your password',
        'Tampilkan password': 'Show password',
        'Sembunyikan password': 'Hide password',
        'Sign In': 'Sign In',
        'Secure Authentication System': 'Secure Authentication System',
        'All Rights Reserved.': 'All Rights Reserved.',
        'Information Technology E-Book Collection.': 'Information Technology E-Book Collection.',
        'Perpustakaan digital teknologi': 'Digital technology library',
        'Belajar dan temukan inspirasi.': 'Learn and find inspiration.',
        'Jelajahi koleksi': 'Explore the collection',
        'Cari berdasarkan judul, pengarang, penerbit, atau kategori.': 'Search by title, author, publisher, or category.',
        'Cari buku...': 'Search books...',
        'Semua kategori': 'All categories',
        'Hapus filter': 'Clear filters',
        'Buku tidak ditemukan': 'No books found',
        'Coba kata kunci lain atau pilih kategori yang berbeda.': 'Try another search term or choose a different category.',
        'Baca buku': 'Read book',
        'Buku belum tersedia': 'Book unavailable',
        'Halaman sebelumnya': 'Previous page',
        'Halaman berikutnya': 'Next page',
        'Temukan bacaan. Kembangkan pengetahuan.': 'Find something to read. Expand your knowledge.',
        'Gagal memuat data': 'Could not load data',
        'Data hasil tidak ditemukan pada respons server.': 'The server response did not contain the expected results.',
        'Terjadi kesalahan saat memuat data.': 'An error occurred while loading data.',
        'Konfirmasi Logout': 'Confirm log out',
        'Apakah Anda yakin ingin keluar dari EBook-IT?': 'Are you sure you want to log out of EBook-IT?',
        'Ya, Logout': 'Yes, log out',
        'Batal': 'Cancel',
        'Hapus Buku?': 'Delete book?',
        'Hapus Pengguna?': 'Delete user?',
        'Ya, Hapus': 'Yes, delete',
        'Memproses...': 'Processing...',
        'Sedang menghapus data buku.': 'Deleting book...',
        'Sedang menghapus data pengguna.': 'Deleting user...',
        'Berhasil!': 'Success!',
        'Gagal!': 'Failed!',
        'Format tidak valid': 'Invalid format',
        'Gunakan JPG, PNG, atau WEBP.': 'Use JPG, PNG, or WEBP.',
        'Ukuran terlalu besar': 'File too large',
        'Ukuran cover maksimal 2 MB.': 'The cover image must be no larger than 2 MB.',
        'Password Tidak Cocok': 'Passwords do not match',
        'Password tidak cocok': 'Passwords do not match',
        'Password dan konfirmasi password harus sama.': 'The password and confirmation must match.',
        'Password baru dan konfirmasi password harus sama.': 'The new password and confirmation must match.',
        'Password terlalu pendek': 'Password is too short',
        'Password baru harus terdiri dari minimal 8 karakter.': 'The new password must be at least 8 characters.',
        'Simpan Pengguna?': 'Save user?',
        'Simpan perubahan?': 'Save changes?',
        'Pastikan seluruh informasi pengguna sudah benar.': 'Make sure all user information is correct.',
        'Pastikan informasi pengguna sudah benar.': 'Make sure the user information is correct.',
        'Periksa Kembali': 'Review',
        'Sedang menyimpan data pengguna.': 'Saving user...',
        'Gagal menyimpan pengguna.': 'Could not save the user.',
        'Gagal memperbarui pengguna.': 'Could not update the user.',
        'Buku berhasil ditambahkan.': 'Book added successfully.',
        'Data buku berhasil diperbarui.': 'Book updated successfully.',
        'Buku berhasil dihapus.': 'Book deleted successfully.',
        'Gagal menghapus buku.': 'Could not delete the book.',
        'Terjadi kesalahan saat menyimpan buku.': 'An error occurred while saving the book.',
        'Terjadi kesalahan saat memperbarui buku.': 'An error occurred while updating the book.',
        'Terjadi kesalahan saat menyimpan data.': 'An error occurred while saving the data.',
        'Terjadi kesalahan saat memperbarui data.': 'An error occurred while updating the data.',
        'Pengguna berhasil ditambahkan.': 'User added successfully.',
        'Data pengguna berhasil diperbarui.': 'User updated successfully.',
        'Pengguna berhasil dihapus.': 'User deleted successfully.',
        'Gagal menghapus pengguna.': 'Could not delete the user.',
        'Terjadi kesalahan saat menghapus pengguna.': 'An error occurred while deleting the user.',
        'Terjadi kesalahan saat menyimpan pengguna.': 'An error occurred while saving the user.',
        'Terjadi kesalahan saat memperbarui pengguna.': 'An error occurred while updating the user.',
        'ISBN wajib diisi. Gunakan tanda - jika ISBN tidak tersedia.': 'ISBN is required. Enter a hyphen if it is unavailable.',
        'Semua kolom wajib diisi.': 'All fields are required.',
        'Tahun terbit tidak valid.': 'The publication year is invalid.',
        'Link Google Drive tidak valid.': 'The Google Drive link is invalid.',
        'Gunakan link dari Google Drive atau Google Docs.': 'Use a Google Drive or Google Docs link.',
        'Sesi keamanan tidak valid. Silakan muat ulang halaman.': 'The security session is invalid. Please reload the page.',
        'Sesi keamanan tidak valid. Silakan refresh halaman.': 'The security session is invalid. Please refresh the page.',
        'Username atau email sudah digunakan.': 'The username or email is already in use.',
        'Username atau email sudah digunakan pengguna lain.': 'The username or email is already in use by another user.',
        'Username wajib diisi, maksimal 50 karakter, dan hanya boleh menggunakan huruf, angka, titik, garis bawah, atau tanda hubung.': 'Username is required, must be at most 50 characters, and may contain only letters, numbers, periods, underscores, or hyphens.',
        'Nama wajib diisi dan maksimal 100 karakter.': 'Name is required and must be at most 100 characters.',
        'Alamat email tidak valid.': 'The email address is invalid.',
        'Password wajib diisi minimal 8 karakter.': 'Password is required and must be at least 8 characters.',
        'Password baru minimal 8 karakter.': 'The new password must be at least 8 characters.',
        'Role pengguna tidak valid.': 'The user role is invalid.',
        'Login Berhasil!': 'Login successful!',
        'Login Gagal!': 'Login failed!',
        'Memverifikasi Akun': 'Verifying account',
        'Mohon tunggu sebentar...': 'Please wait...',
        'Lanjutkan': 'Continue',
        'Coba Lagi': 'Try again',
        'Username atau password salah.': 'Incorrect username or password.',
        'Server gagal memproses login (HTTP': 'The server could not process the login (HTTP',
        'Ganti bahasa ke English': 'Switch language to English',
        'Aktifkan tema gelap': 'Switch to dark mode',
        'Aktifkan tema terang': 'Switch to light mode',
        'Pengaturan tampilan': 'Display settings',
        'Navigasi halaman buku': 'Book page navigation',
        'Navigasi halaman pengguna': 'User page navigation',
        'Tampilkan konfirmasi password': 'Show password confirmation',
        'Edit pengguna': 'Edit user',
        'Hapus pengguna': 'Delete user',
        'Buka buku': 'Open book',
        'Link Google Drive tidak tersedia': 'Google Drive link unavailable',
        'Cover buku saat ini': 'Current book cover',
        'Preview cover baru': 'New cover preview',
        'Preview cover buku': 'Book cover preview',
        'Perbesar sampul': 'Enlarge cover',
        'Navigasi halaman katalog': 'Catalog page navigation',
        'Pengguna baru akan disimpan ke database EBook-IT.': 'The new user will be saved to the EBook-IT database.',
        'Pilih kategori': 'Choose a category',
        'Tambah koleksi': 'Add to collection',
        'Menyimpan...': 'Saving...',
        'Koleksi Buku': 'Book Collection',
        'Format cover harus JPG, PNG, atau WEBP.': 'The cover must be JPG, PNG, or WEBP.',
        'File yang diunggah bukan gambar yang valid.': 'The uploaded file is not a valid image.',
        'Terjadi kesalahan saat mengunggah cover.': 'An error occurred while uploading the cover.',
        'Folder penyimpanan cover tidak dapat dibuat.': 'The cover storage folder could not be created.',
        'Gagal menyimpan cover buku.': 'Could not save the book cover.',
        'ISBN sudah terdaftar. Gunakan ISBN lain.': 'This ISBN is already registered. Use another ISBN.',
        'ISBN sudah digunakan oleh buku lain.': 'This ISBN is already used by another book.',
        'ID buku tidak valid.': 'The book ID is invalid.',
        'Buku tidak ditemukan.': 'Book not found.',
        'ID pengguna tidak valid.': 'The user ID is invalid.',
        'Pengguna tidak ditemukan.': 'User not found.',
        'Token keamanan tidak valid. Muat ulang halaman.': 'The security token is invalid. Reload the page.',
        'Metode permintaan tidak diizinkan.': 'The request method is not allowed.',
        'Password baru dan konfirmasi password tidak sama.': 'The new password and confirmation do not match.',
        'Tidak dapat mengubah hak akses admin terakhir menjadi user.': 'The last administrator cannot be changed to a regular user.',
        'Anda tidak dapat menurunkan role akun sendiri.': 'You cannot downgrade your own account role.',
        'Anda tidak dapat menghapus akun yang sedang digunakan.': 'You cannot delete the account you are currently using.',
        'Admin terakhir tidak dapat dihapus.': 'The last administrator cannot be deleted.',
        'Login berhasil. Selamat datang!': 'Login successful. Welcome!',
        'Username/email dan password wajib diisi.': 'Username/email and password are required.',
        'Username/email atau password salah.': 'Incorrect username/email or password.',
        'Role akun tidak valid.': 'The account role is invalid.',
        'Kolom': 'Field',
        'Buka Buku': 'Open book',
        'Hapus Buku': 'Delete Book',
        'Hapus Pengguna': 'Delete User'
    };
    const indonesian = {
        'Welcome Back!': 'Selamat Datang Kembali!',
        'Sign In': 'Masuk',
        'Secure Authentication System': 'Sistem Autentikasi Aman',
        'All Rights Reserved.': 'Hak Cipta Dilindungi.',
        'Information Technology E-Book Collection.': 'Koleksi E-Book Teknologi Informasi.',
        'Created by': 'Dibuat oleh',
        'Home': 'Beranda',
        'Explore Technology. Expand Your Knowledge.': 'Jelajahi Teknologi. Perluas Pengetahuanmu.',
        'EBook-IT Administration': 'Administrasi EBook-IT',
        'Logout': 'Keluar'
    };
    const englishToIndonesian = Object.fromEntries(
        Object.entries(english).map(([source, translated]) => [translated, source])
    );
    Object.assign(englishToIndonesian, indonesian);

    let language = localStorage.getItem(languageKey) === 'en' ? 'en' : 'id';

    const dynamicTranslation = (value) => {
        let match = value.match(/^Selamat Datang,\s*(.+)!$/);
        if (match) {
            return `Welcome, ${match[1]}!`;
        }

        match = value.match(/^Halo,\s*(.+)! Selamat (Pagi|Siang|Sore|Malam)\.$/);
        if (match) {
            const period = {
                Pagi: 'morning',
                Siang: 'afternoon',
                Sore: 'afternoon',
                Malam: 'evening'
            }[match[2]];
            return `Hello, ${match[1]}! Good ${period}.`;
        }

        match = value.match(/^Apakah Anda yakin ingin menghapus (buku|pengguna) <strong>(.+)<\/strong>\?$/);
        if (match) {
            const entity = match[1] === 'buku' ? 'book' : 'user';
            return `Are you sure you want to delete the ${entity} <strong>${match[2]}</strong>?`;
        }

        match = value.match(/^Kolom (.+) maksimal (\d+) karakter\.$/);
        if (match) {
            const fieldNames = {
                isbn: 'ISBN',
                judul: 'title',
                kategori: 'category',
                pengarang: 'author',
                penerbit: 'publisher',
                ukuran_halaman: 'page size',
                edisi_cetakan: 'edition/printing'
            };
            return `The ${fieldNames[match[1]] || match[1]} field must be no more than ${match[2]} characters.`;
        }

        match = value.match(/^Server gagal memproses login \(HTTP (\d+)\)\. Silakan coba lagi\.$/);
        if (match) {
            return `The server could not process the login (HTTP ${match[1]}). Please try again.`;
        }

        match = value.match(/^Maksimal (\d+) data per halaman$/);
        if (match) {
            return `Up to ${match[1]} items per page`;
        }

        return null;
    };

    const translateValue = (value) => {
        if (language === 'en') {
            return english[value] || dynamicTranslation(value) || value;
        }
        return englishToIndonesian[value] || value;
    };

    const translateTextNode = (node) => {
        if (!originalText.has(node)) {
            originalText.set(node, node.nodeValue);
        }

        const source = originalText.get(node);
        const match = source.match(/^(\s*)([\s\S]*?)(\s*)$/);
        const content = match[2].replace(/\s+/g, ' ').trim();
        if (!content) {
            return;
        }

        node.nodeValue = match[1] + translateValue(content) + match[3];
    };

    const translateAttributes = (element) => {
        if (element.matches('[data-theme-toggle], [data-language-toggle]')) {
            return;
        }

        ['placeholder', 'title', 'aria-label', 'alt'].forEach((attribute) => {
            if (!element.hasAttribute(attribute)) {
                return;
            }

            let stored = originalAttributes.get(element);
            if (!stored) {
                stored = {};
                originalAttributes.set(element, stored);
            }

            if (!(attribute in stored)) {
                stored[attribute] = element.getAttribute(attribute);
            }

            element.setAttribute(attribute, translateValue(stored[attribute]));
        });
    };

    const translateTree = (node) => {
        if (node.nodeType === Node.TEXT_NODE) {
            translateTextNode(node);
            return;
        }

        if (node.nodeType !== Node.ELEMENT_NODE && node.nodeType !== Node.DOCUMENT_NODE) {
            return;
        }

        if (node.nodeType === Node.ELEMENT_NODE) {
            if (node.matches('script, style')) {
                return;
            }
            translateAttributes(node);
        }

        node.childNodes.forEach(translateTree);
    };

    const applyLanguage = () => {
        language = localStorage.getItem(languageKey) === 'en' ? 'en' : 'id';
        root.lang = language;
        document.title = translateValue(documentTitle);
        translateTree(document.body);
    };

    const documentTitle = document.title;
    applyLanguage();

    window.addEventListener('ebook-it-language-change', applyLanguage);

    const observer = new MutationObserver((mutations) => {
        if (language !== 'en') {
            return;
        }

        mutations.forEach((mutation) => {
            mutation.addedNodes.forEach(translateTree);
        });
    });
    observer.observe(document.body, { childList: true, subtree: true });

    if (window.Swal && !window.Swal.__ebookItI18nWrapped) {
        const originalFire = window.Swal.fire.bind(window.Swal);
        window.Swal.fire = (...args) => {
            if (language === 'en') {
                args = args.map((argument) => {
                    if (typeof argument === 'string') {
                        return translateValue(argument);
                    }

                    if (argument && typeof argument === 'object') {
                        const translated = { ...argument };
                        ['title', 'text', 'html', 'confirmButtonText', 'cancelButtonText']
                            .forEach((key) => {
                                if (typeof translated[key] === 'string') {
                                    translated[key] = translateValue(translated[key]);
                                }
                            });
                        return translated;
                    }

                    return argument;
                });
            }
            return originalFire(...args);
        };
        window.Swal.__ebookItI18nWrapped = true;
    }
})();
