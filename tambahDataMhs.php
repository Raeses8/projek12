<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Mahasiswa</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap');

* {
    box-sizing: border-box;
}

body {
    font-family: 'Inter', sans-serif;
    background: radial-gradient(circle at top, #151515, #0b0b0b);
    color: #e5e7eb;
    margin: 0;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px;
}


.container {
    width: 100%;
    max-width: 620px;
    background: linear-gradient(180deg, #141414, #0f0f0f);
    border-radius: 14px;
    padding: 32px;
    border: 1px solid rgba(255,255,255,0.06);
    box-shadow:
        0 30px 60px rgba(0,0,0,0.8),
        inset 0 1px 0 rgba(255,255,255,0.04);
}


h2 {
    margin-bottom: 24px;
    font-size: 22px;
    font-weight: 600;
    text-align: center;
    color: #f9fafb;
}


.code-snippet {
    background: #0b0b0b;
    border: 1px solid rgba(255,255,255,0.05);
    padding: 12px 16px;
    border-radius: 10px;
    font-size: 13px;
    color: #9ca3af;
    margin-bottom: 24px;
}


form {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

label {
    font-size: 12px;
    color: #9ca3af;
    font-weight: 500;
    letter-spacing: .04em;
}


input, textarea, select {
    background: #0b0b0b;
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 10px;
    padding: 14px 16px;
    font-size: 14px;
    color: #e5e7eb;
    outline: none;
    transition: all .25s ease;
}

input::placeholder,
textarea::placeholder {
    color: #6b7280;
}

input:focus,
textarea:focus,
select:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 2px rgba(59,130,246,0.25);
}


.radio-group,
.checkbox-group {
    background: #0b0b0b;
    padding: 16px;
    border-radius: 10px;
    border: 1px solid rgba(255,255,255,0.05);
}

.radio-group label,
.checkbox-group label {
    font-size: 13px;
    margin-right: 18px;
    cursor: pointer;
}

input[type="radio"],
input[type="checkbox"] {
    accent-color: #3b82f6;
}


input[type="submit"] {
    margin-top: 10px;
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    border: none;
    border-radius: 12px;
    padding: 16px;
    font-size: 14px;
    font-weight: 600;
    color: white;
    cursor: pointer;
    transition: all .25s ease;
}

input[type="submit"]:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 30px rgba(37,99,235,0.4);
}


@media (max-width: 600px) {
    body {
        padding: 20px;
    }
    .container {
        padding: 24px;
    }
}
</style>

</head>
<body>
    <div class="container">
        <div class="code-snippet">
            Input Data Securely
        </div>
        <form action="simpanDataMhs.php" method="POST">

            <h2>Form Data Mahasiswa</h2>

        <label>NIM :</label>
        <input type="text" name="nim" maxlength="14" placeholder="e.g., 1234567890" onblur="cekNim()" required>

        <label>Nama :</label>
        <input type="text" id="nama" name="nama" placeholder="e.g., John Doe" onblur="cekNama()" required>

        <label>Umur :</label>
        <input type="number" id="umur" name="umur" placeholder="e.g., 20" onblur="cekUmur()" required>

        <label>Tempat Lahir :</label>
        <input type="text" name="tempat_lahir" placeholder="e.g., Semarang" onblur="cekTempatLahir()" required>

        <label>Tanggal Lahir :</label>
        <input type="date" name="tanggal_lahir" onblur="cekTanggalLahir()" required>

        <label>Jumlah Saudara :</label>
        <input type="number" name="jmlSaudara" placeholder="e.g., 2" required>

        <label>No HP :</label>
        <input type="text" name="no_hp" placeholder="e.g., 08123456789" onblur="cekNoHp()" required>

        <label>Alamat :</label>
        <textarea name="alamat" rows="3" placeholder="Enter your address..." required></textarea>

        <label>Kota :</label>
        <select name="kota" required>
            <option value="">Pilih Kota</option>
            <option value="Jakarta">Jakarta</option>
            <option value="Bandung">Bandung</option>
            <option value="Surabaya">Surabaya</option>
            <option value="Medan">Medan</option>
            <option value="Semarang">Semarang</option>
            <option value="Yogyakarta">Yogyakarta</option>
            <option value="Solo">Solo</option>
            <option value="Malang">Malang</option>
            <option value="Bekasi">Bekasi</option>
            <option value="Tangerang">Tangerang</option>
            <option value="Depok">Depok</option>
            <option value="Bogor">Bogor</option>
            <option value="Cirebon">Cirebon</option>
            <option value="Tasikmalaya">Tasikmalaya</option>
            <option value="Sukabumi">Sukabumi</option>
            <option value="Brebes">Brebes</option>
            <option value="Tegal">Tegal</option>
            <option value="Pekalongan">Pekalongan</option>
            <option value="Kudus">Kudus</option>
            <option value="Demak">Demak</option>
            <option value="Salatiga">Salatiga</option>
            <option value="Magelang">Magelang</option>
            <option value="Purwokerto">Purwokerto</option>
            <option value="Cilacap">Cilacap</option>
            <option value="Palembang">Palembang</option>
            <option value="Lampung">Lampung</option>
            <option value="Pontianak">Pontianak</option>
            <option value="Banjarmasin">Banjarmasin</option>
            <option value="Samarinda">Samarinda</option>
            <option value="Balikpapan">Balikpapan</option>
            <option value="Makassar">Makassar</option>
            <option value="Manado">Manado</option>
            <option value="Denpasar">Denpasar</option>
            <option value="Mataram">Mataram</option>
            <option value="Kupang">Kupang</option>
            <option value="Jayapura">Jayapura</option>
        </select>

            <label>Jenis Kelamin :</label>
            <div class="radio-group">
                <label><input type="radio" name="jk" value="Laki - Laki" required> Laki - Laki</label>
                <label><input type="radio" name="jk" value="Perempuan"> Perempuan</label>
            </div>

            <label>Status :</label>
            <div class="radio-group">
                <label><input type="radio" name="status" value="Kawin" required> Kawin</label>
                <label><input type="radio" name="status" value="Belum Kawin"> Belum Kawin</label>
            </div>

        <label>Pilih Hobi :</label>
        <div class="checkbox-group">
            <label><input type="checkbox" name="hobi[]" value="Membaca"> Membaca</label>
            <label><input type="checkbox" name="hobi[]" value="Olahraga"> Olahraga</label>
            <label><input type="checkbox" name="hobi[]" value="Musik"> Musik</label>
            <label><input type="checkbox" name="hobi[]" value="Traveling"> Traveling</label><br>
            <label><input type="checkbox" name="hobi[]" value="Memasak"> Memasak</label>
            <label><input type="checkbox" name="hobi[]" value="Fotografi"> Fotografi</label>
            <label><input type="checkbox" name="hobi[]" value="Bermain Game"> Bermain Game</label>
            <label><input type="checkbox" name="hobi[]" value="Menonton Film"> Menonton Film</label><br>
            <label><input type="checkbox" name="hobi[]" value="Berenang"> Berenang</label>
            <label><input type="checkbox" name="hobi[]" value="Menyanyi"> Menyanyi</label>
            <label><input type="checkbox" name="hobi[]" value="Menari"> Menari</label>
            <label><input type="checkbox" name="hobi[]" value="Belajar Bahasa"> Belajar Bahasa</label><br>
            <label><input type="checkbox" name="hobi[]" value="Berkebun"> Berkebun</label>
            <label><input type="checkbox" name="hobi[]" value="Menggambar"> Menggambar</label>
            <label><input type="checkbox" name="hobi[]" value="Programming"> Programming</label>
            <label><input type="checkbox" name="hobi[]" value="Bersepeda"> Bersepeda</label>
        </div>
        <label>Email :</label>
        <input type="email" name="email" placeholder="e.g., john@example.com" onblur="cekEmail()">
        <label>Password :</label>
        <input type="password" name="password" placeholder="Masukan sandi..." required>

        <input type="submit" value="Kirim Data">
    </form>
    </div>

    <script>
        function cekNama() {
            var nama = document.getElementById("nama").value;
            if (nama !== "") {
                var regex = /^[a-zA-Z\s]+$/;
                if (!regex.test(nama)) {
                    alert("Nama hanya boleh huruf!");
                    document.getElementById("nama").value = ""; 
                } else {
                    confirm("Apakah nama '" + nama + "' sudah benar?");
                }
            }
        }

        function cekUmur() {
            var umur = document.getElementById("umur").value;
            if (umur !== "") {
                confirm("Apakah umur anda benar " + umur + " tahun?");
            }
        }

        function cekNim() {
            var nim = document.getElementById("nim").value;
            if (nim !== "") {
                var regex = /^[0-9]+$/;
                if (!regex.test(nim) || nim.length !== 12) {
                    alert("NIM harus berupa angka dan panjang 12 digit!");
                    document.getElementById("nim").value = "";
                } else {
                    confirm("Apakah NIM '" + nim + "' sudah benar?");
                }
            }
        }

        function cekTempatLahir() {
            var tempatLahir = document.getElementById("tempat_lahir").value;
            if (tempatLahir !== "") {
                var regex = /^[a-zA-Z\s]+$/;
                if (!regex.test(tempatLahir)) {
                    alert("Tempat Lahir hanya boleh huruf!");
                    document.getElementById("tempat_lahir").value = "";
                } else {
                    confirm("Apakah tempat lahir '" + tempatLahir + "' sudah benar?");
                }
            }
        }

        function cekTanggalLahir() {
            var tanggalLahir = document.getElementById("tanggal_lahir").value;
            if (tanggalLahir !== "") {
                var today = new Date();
                var birthDate = new Date(tanggalLahir);
                if (birthDate > today) {
                    alert("Tanggal Lahir tidak boleh di masa depan!");
                    document.getElementById("tanggal_lahir").value = "";
                } else {
                    confirm("Apakah tanggal lahir '" + tanggalLahir + "' sudah benar?");
                }
            }
        }

        function cekNoHp() {
            var noHp = document.getElementById("no_hp").value;
            if (noHp !== "") {
                var regex = /^08[0-9]+$/;
                if (!regex.test(noHp) || noHp.length < 10 || noHp.length > 13) {
                    alert("No HP harus dimulai dengan 08 dan berupa angka dengan panjang 10-13 digit!");
                } else {
                    confirm("Apakah no HP '" + noHp + "' sudah benar?");
                }
            }
        }

        function cekEmail() {
            var email = document.querySelector("input[name='email']").value;
            if (email !== "") {
                var regex = /^[^\s@]+@[^\s@]+\.com$/;
                if (!regex.test(email)) {
                    alert("Email tidak valid! Email harus berakhiran .com (contoh: nama@domain.com)");
                    document.querySelector("input[name='email']").value = "";
                } else {
                    confirm("Apakah email '" + email + "' sudah benar?");
                }
            }
        }
    </script>

</body>
</html>