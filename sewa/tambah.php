<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi Sewa</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            width: 100%;
            max-width: 800px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .header h1 {
            color: #2c3e50;
            font-size: 2.2rem;
            margin-bottom: 8px;
            position: relative;
            display: inline-block;
        }
        
        .header h1::after {
            content: '';
            position: absolute;
            width: 60%;
            height: 4px;
            background: linear-gradient(to right, #3498db, #2ecc71);
            bottom: -8px;
            left: 20%;
            border-radius: 2px;
        }
        
        .header p {
            color: #7f8c8d;
            font-size: 1.1rem;
            margin-top: 15px;
        }
        
        .form-card {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            padding: 40px;
            transition: transform 0.3s ease;
        }
        
        .form-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: #2c3e50;
            font-weight: 600;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
        }
        
        .form-group label i {
            margin-right: 10px;
            color: #3498db;
            font-size: 1.2rem;
        }
        
        .form-control {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e1e8ed;
            border-radius: 8px;
            font-size: 1rem;
            color: #2c3e50;
            transition: all 0.3s;
            background-color: #f8fafc;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #3498db;
            background-color: white;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }
        
        .form-control.select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%233498db' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 20px;
            padding-right: 50px;
        }
        
        .date-inputs {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .form-footer {
            display: flex;
            justify-content: center;
            margin-top: 40px;
        }
        
        .btn-simpan {
            background: linear-gradient(to right, #3498db, #2ecc71);
            color: white;
            border: none;
            padding: 16px 45px;
            font-size: 1.2rem;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
        }
        
        .btn-simpan i {
            margin-right: 10px;
            font-size: 1.3rem;
        }
        
        .btn-simpan:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 20px rgba(52, 152, 219, 0.4);
            background: linear-gradient(to right, #2980b9, #27ae60);
        }
        
        .btn-simpan:active {
            transform: translateY(0);
        }
        
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 8px 16px;
            background-color: #fff9e6;
            color: #e67e22;
            border-radius: 50px;
            font-weight: 600;
            margin-top: 5px;
        }
        
        .status-badge i {
            margin-right: 8px;
        }
        
        @media (max-width: 768px) {
            .form-card {
                padding: 30px 25px;
            }
            
            .date-inputs {
                grid-template-columns: 1fr;
            }
            
            .header h1 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Tambah Transaksi Sewa</h1>
            <p>Lengkapi form di bawah ini untuk menambahkan transaksi sewa baru</p>
        </div>
        
        <div class="form-card">
            <form id="formTransaksi">
                <div class="form-group">
                    <label for="pelanggan"><i class="fas fa-user"></i> Pelanggan</label>
                    <select id="pelanggan" class="form-control select">
                        <option selected>-- Pilih Pelanggan --</option>
                        <option>John Doe</option>
                        <option>Jane Smith</option>
                        <option>Robert Johnson</option>
                        <option>Lisa Wang</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="kamar"><i class="fas fa-door-closed"></i> Kamar</label>
                    <select id="kamar" class="form-control select">
                        <option selected>-- Pilih Kamar --</option>
                        <option>Kamar 101 (Standard)</option>
                        <option>Kamar 102 (Standard)</option>
                        <option>Kamar 201 (Deluxe)</option>
                        <option>Kamar 202 (Deluxe)</option>
                        <option>Kamar 301 (Suite)</option>
                    </select>
                </div>
                
                <div class="date-inputs">
                    <div class="form-group">
                        <label for="tanggal-masuk"><i class="fas fa-calendar-alt"></i> Tanggal Masuk</label>
                        <input type="text" id="tanggal-masuk" class="form-control" value="mm/dd/yyyy">
                    </div>
                    
                    <div class="form-group">
                        <label for="tanggal-selesai"><i class="fas fa-calendar-check"></i> Tanggal Selesai</label>
                        <input type="text" id="tanggal-selesai" class="form-control" value="mm/dd/yyyy">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="status"><i class="fas fa-info-circle"></i> Status</label>
                    <select id="status" class="form-control select">
                        <option selected>Dipesan</option>
                        <option>Check In</option>
                        <option>Check Out</option>
                        <option>Dibatalkan</option>
                    </select>
                    <div class="status-badge">
                        <i class="fas fa-clock"></i> Saat ini: Dipesan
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
        document.getElementById('formTransaksi').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Simulasi penyimpanan data
            const pelanggan = document.getElementById('pelanggan').value;
            const kamar = document.getElementById('kamar').value;
            const status = document.getElementById('status').value;
            
            // Tampilkan pesan sukses
            alert(`Transaksi berhasil disimpan!\n\nPelanggan: ${pelanggan}\nKamar: ${kamar}\nStatus: ${status}`);
        });
        
        // Update status badge ketika status berubah
        document.getElementById('status').addEventListener('change', function() {
            const statusBadge = document.querySelector('.status-badge');
            const selectedStatus = this.value;
            
            // Update teks
            statusBadge.innerHTML = `<i class="fas fa-clock"></i> Saat ini: ${selectedStatus}`;
            
            // Update warna berdasarkan status
            const statusColors = {
                'Dipesan': {bg: '#fff9e6', color: '#e67e22'},
                'Check In': {bg: '#e8f6f3', color: '#27ae60'},
                'Check Out': {bg: '#f4ecf7', color: '#8e44ad'},
                'Dibatalkan': {bg: '#fdedec', color: '#c0392b'}
            };
            
            if(statusColors[selectedStatus]) {
                statusBadge.style.backgroundColor = statusColors[selectedStatus].bg;
                statusBadge.style.color = statusColors[selectedStatus].color;
            }
        });
        
        // Tambahkan interaksi tanggal (untuk demo)
        const dateInputs = document.querySelectorAll('#tanggal-masuk, #tanggal-selesai');
        dateInputs.forEach(input => {
            input.addEventListener('focus', function() {
                if(this.value === 'mm/dd/yyyy') {
                    this.value = '';
                }
            });
            
            input.addEventListener('blur', function() {
                if(this.value === '') {
                    this.value = 'mm/dd/yyyy';
                }
            });
        });
    </script>
</body>
</html>