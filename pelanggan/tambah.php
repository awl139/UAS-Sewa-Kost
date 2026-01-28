<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pelanggan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 800px;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
            position: relative;
        }

        .header h1 {
            color: #2d3436;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            display: inline-block;
            background: linear-gradient(90deg, #0984e3, #00b894);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header .breadcrumb {
            color: #636e72;
            font-size: 0.95rem;
            background: rgba(255, 255, 255, 0.8);
            padding: 8px 20px;
            border-radius: 20px;
            display: inline-block;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .breadcrumb i {
            margin: 0 8px;
            color: #0984e3;
        }

        .form-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(50, 50, 93, 0.1), 0 5px 15px rgba(0, 0, 0, 0.07);
            padding: 40px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .form-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(50, 50, 93, 0.15), 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .form-header {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f1f2f6;
        }

        .form-icon {
            background: linear-gradient(135deg, #74b9ff, #0984e3);
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            box-shadow: 0 8px 20px rgba(116, 185, 255, 0.3);
        }

        .form-icon i {
            color: white;
            font-size: 1.8rem;
        }

        .form-title h2 {
            color: #2d3436;
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .form-title p {
            color: #636e72;
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #2d3436;
            font-weight: 500;
            font-size: 1rem;
            display: flex;
            align-items: center;
        }

        .form-label i {
            margin-right: 10px;
            color: #0984e3;
            width: 20px;
            text-align: center;
        }

        .form-control {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #e8e8e8;
            border-radius: 12px;
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
            color: #2d3436;
            transition: all 0.3s ease;
            background-color: #f8f9fa;
        }

        .form-control:focus {
            outline: none;
            border-color: #74b9ff;
            background-color: white;
            box-shadow: 0 0 0 4px rgba(116, 185, 255, 0.2);
        }

        .form-control::placeholder {
            color: #b2bec3;
        }

        .form-footer {
            display: flex;
            justify-content: flex-end;
            margin-top: 40px;
            padding-top: 25px;
            border-top: 2px solid #f1f2f6;
        }

        .btn-simpan {
            background: linear-gradient(to right, #00b894, #00a085);
            color: white;
            border: none;
            padding: 18px 45px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            box-shadow: 0 6px 20px rgba(0, 184, 148, 0.3);
        }

        .btn-simpan i {
            margin-right: 12px;
            font-size: 1.3rem;
        }

        .btn-simpan:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 184, 148, 0.4);
            background: linear-gradient(to right, #00a085, #008b74);
        }

        .btn-simpan:active {
            transform: translateY(0);
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon .form-control {
            padding-left: 50px;
        }

        .input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #636e72;
            font-size: 1.2rem;
            z-index: 1;
        }

        .input-icon.fa-user {
            color: #0984e3;
        }

        .input-icon.fa-phone {
            color: #00b894;
        }

        .input-icon.fa-map-marker-alt {
            color: #e17055;
        }

        @media (max-width: 768px) {
            .form-card {
                padding: 30px 25px;
            }
            
            .header h1 {
                font-size: 2rem;
            }
            
            .form-header {
                flex-direction: column;
                text-align: center;
            }
            
            .form-icon {
                margin-right: 0;
                margin-bottom: 15px;
            }
            
            .btn-simpan {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .form-card {
                padding: 25px 20px;
            }
            
            .header h1 {
                font-size: 1.7rem;
            }
            
            .form-title h2 {
                font-size: 1.5rem;
            }
        }

        /* Animasi untuk elemen form */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-group {
            animation: fadeInUp 0.5s ease forwards;
            opacity: 0;
        }

        .form-group:nth-child(1) { animation-delay: 0.1s; }
        .form-group:nth-child(2) { animation-delay: 0.2s; }
        .form-group:nth-child(3) { animation-delay: 0.3s; }
        .form-footer { animation: fadeInUp 0.5s ease 0.4s forwards; opacity: 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Tambah Pelanggan Baru</h1>
            <div class="breadcrumb">
                <span>localhost</span> <i class="fas fa-chevron-right"></i>
                <span>127.0.0.1</span> <i class="fas fa-chevron-right"></i>
                <span>sewa_kost</span> <i class="fas fa-times"></i>
                <span>localhost/sewa_kost/pelanggan/tambah.php</span>
            </div>
        </div>
        
        <div class="form-card">
            <div class="form-header">
                <div class="form-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <div class="form-title">
                    <h2>Form Data Pelanggan</h2>
                    <p>Isi data pelanggan baru dengan lengkap dan benar</p>
                </div>
            </div>
            
            <form id="formPelanggan">
                <div class="form-group">
                    <label for="nama" class="form-label">
                        <i class="fas fa-user"></i> Nama
                    </label>
                    <div class="input-with-icon">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" id="nama" class="form-control" placeholder="Masukkan nama lengkap pelanggan">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="telp" class="form-label">
                        <i class="fas fa-phone"></i> Telp
                    </label>
                    <div class="input-with-icon">
                        <i class="fas fa-phone input-icon"></i>
                        <input type="tel" id="telp" class="form-control" placeholder="Masukkan nomor telepon">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="alamat" class="form-label">
                        <i class="fas fa-map-marker-alt"></i> Alamat
                    </label>
                    <div class="input-with-icon">
                        <i class="fas fa-map-marker-alt input-icon"></i>
                        <textarea id="alamat" class="form-control" rows="4" placeholder="Masukkan alamat lengkap"></textarea>
                    </div>
                </div>
                
                <div class="form-footer">
                    <button type="submit" class="btn-simpan">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        document.getElementById('formPelanggan').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Ambil nilai dari form
            const nama = document.getElementById('nama').value;
            const telp = document.getElementById('telp').value;
            const alamat = document.getElementById('alamat').value;
            
            // Validasi sederhana
            if (!nama || !telp || !alamat) {
                alert('Harap isi semua field terlebih dahulu!');
                return;
            }
            
            // Simulasi penyimpanan data (bisa diganti dengan AJAX request)
            const btnSimpan = document.querySelector('.btn-simpan');
            const originalText = btnSimpan.innerHTML;
            
            // Tampilkan loading state
            btnSimpan.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
            btnSimpan.disabled = true;
            
            // Simulasi proses penyimpanan
            setTimeout(() => {
                // Tampilkan pesan sukses
                alert(`Data pelanggan berhasil disimpan!\n\nNama: ${nama}\nTelepon: ${telp}\nAlamat: ${alamat}`);
                
                // Reset form
                document.getElementById('formPelanggan').reset();
                
                // Kembalikan tombol ke keadaan semula
                btnSimpan.innerHTML = originalText;
                btnSimpan.disabled = false;
                
                // Tambahkan efek visual pada tombol
                btnSimpan.style.background = 'linear-gradient(to right, #00b894, #00a085)';
                btnSimpan.innerHTML = '<i class="fas fa-check"></i> Tersimpan!';
                
                setTimeout(() => {
                    btnSimpan.innerHTML = '<i class="fas fa-save"></i> Simpan';
                }, 1500);
            }, 1500);
        });
        
        // Efek hover pada input
        const formControls = document.querySelectorAll('.form-control');
        formControls.forEach(control => {
            control.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
            });
            
            control.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });
    </script>
</body>
</html>