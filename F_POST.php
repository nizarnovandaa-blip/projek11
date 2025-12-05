<!DOCTYPE html>
<html>
<head>
    <title>Form Data (POST)</title>
    <style>
        body {
            font-family: 'Times New Roman', serif;
            font-size: 11pt;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .container {
            background-color: #ffffff;
            padding: 20px 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"],
        input[type="number"],
        input[type="date"],
        input[type="email"],
        textarea,
        select {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box; /* Agar padding tidak melebarkan elemen */
            font-family: 'Times New Roman', serif;
        }
        input[type="radio"],
        input[type="checkbox"] {
            margin-right: 5px;
        }
        .radio-group, .checkbox-group {
            margin-bottom: 15px;
        }
        input[type="submit"] {
            width: 100%;
            background-color: #4CAF50;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 11pt;
            font-family: 'Times New Roman', serif;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
    <script>
        function validateForm() {
            // Ambil elemen
            var nama = document.forms["mahasiswaForm"]["nama"];
            var umur = document.forms["mahasiswaForm"]["umur"];
            
            // Regex untuk validasi
            var angkaRegex = /\d/; // Mendeteksi angka
            var hurufRegex = /[a-zA-Z]/; // Mendeteksi huruf

            // 1. Validasi Nama
            if (nama.value == "") {
                alert("Nama tidak boleh kosong.");
                nama.focus();
                return false;
            }
            if (angkaRegex.test(nama.value)) {
                alert("Isian tidak boleh mengandung angka.");
                nama.value = ""; // Bersihkan input
                nama.focus(); // Kursor kembali ke isian Nama
                return false;
            }

            // 2. Validasi Umur
            if (umur.value == "") {
                alert("Isian kosong.");
                umur.focus();
                return false;
            }
            // Input type="number" di HTML5 sebenarnya sudah mencegah huruf, 
            // tapi kita tambahkan cek manual untuk keamanan ekstra jika browser tidak mendukung
            if (hurufRegex.test(umur.value)) { 
                alert("Isian tidak boleh mengandung huruf.");
                umur.value = "";
                nama.focus(); // Kursor kembali ke isian Nama sesuai instruksi
                return false;
            }

            return true;
        }
    </script>
</head>
<body>

<div class="container">
    <h2>Form Input Data Mahasiswa - POST</h2>
    <form name="mahasiswaForm" action="proses_post_sanitasi.php" method="POST" onsubmit="return validateForm()">

        <label>NIM :</label>
        <input type="text" name="nim">

        <label>Nama :</label>
        <input type="text" name="nama">

        <label>Tempat Lahir :</label>
        <input type="text" name="tempat_lahir">

        <label>Tanggal Lahir :</label>
        <input type="date" name="tanggal_lahir">

        <label>No HP :</label>
        <input type="text" name="no_hp">

        <label>Umur :</label>
        <input type="number" name="umur">

        <label>Alamat :</label>
        <textarea name="alamat" rows="4"></textarea>

        <label>Kota :</label>
        <select name="kota">
            <option value="Semarang">Semarang</option>
            <option value="Solo">Solo</option>
            <option value="Salatiga">Salatiga</option>
            <option value="Kudus">Kudus</option>
            <option value="Pekalongan">Pekalongan</option>
            <option value="Brebes">Brebes</option>
            <option value="Demak">Demak</option>
        </select>

        <label>Jenis Kelamin :</label>
        <div class="radio-group">
            <input type="radio" name="jk" value="Laki-laki"> Laki-laki
            <input type="radio" name="jk" value="Perempuan"> Perempuan
        </div>

        <label>Status :</label>
        <div class="radio-group">
            <input type="radio" name="status" value="Kawin"> Kawin
            <input type="radio" name="status" value="Belum Kawin"> Belum Kawin
        </div>

        <label>Hobi :</label>
        <div class="checkbox-group">
            <input type="checkbox" name="hobi[]" value="Membaca"> Membaca <br>
            <input type="checkbox" name="hobi[]" value="Olah Raga"> Olah Raga <br>
            <input type="checkbox" name="hobi[]" value="Musik"> Musik <br>
            <input type="checkbox" name="hobi[]" value="Traveling"> Traveling
        </div>

        <label>Email :</label>
        <input type="email" name="email">

        <input type="submit" value="Kirim">
    </form>
</div>

</body>
</html>