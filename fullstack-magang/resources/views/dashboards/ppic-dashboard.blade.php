<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPIC Dashboard - Production Planning</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
            color: #1e293b;
        }

        .navbar {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            padding: 1rem 2rem;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .navbar h1 {
            font-size: 1.5rem;
            font-weight: 700;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .logout-btn {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.875rem;
            transition: all 0.2s;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .card-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: white;
        }

        .card-icon.planning { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
        .card-icon.production { background: linear-gradient(135deg, #10b981, #047857); }
        .card-icon.approval { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .card-icon.reports { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }

        .card h3 {
            font-size: 1.125rem;
            font-weight: 600;
            color: #1e293b;
        }

        .card-content {
            margin-top: 1rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.875rem;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.4);
        }

        .btn-secondary {
            background: #f1f5f9;
            color: #475569;
        }

        .btn-secondary:hover {
            background: #e2e8f0;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-approved {
            background: #d1fae5;
            color: #065f46;
        }

        .status-processing {
            background: #dbeafe;
            color: #1e40af;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            text-align: center;
            border: 1px solid #e2e8f0;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #4f46e5;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 0.875rem;
            color: #64748b;
            font-weight: 500;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .table th {
            background: #f8fafc;
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: #374151;
            border-bottom: 1px solid #e5e7eb;
        }

        .table td {
            padding: 1rem;
            border-bottom: 1px solid #f3f4f6;
        }

        .table tr:hover {
            background: #f9fafb;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
        }

        .modal-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 2rem;
            border-radius: 12px;
            width: 90%;
            max-width: 500px;
            max-height: 80vh;
            overflow-y: auto;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #374151;
        }

        .form-input {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 0.875rem;
        }

        .form-input:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            
            .container {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <h1><i class="fas fa-industry"></i> PPIC Dashboard</h1>
        <div class="user-info">
            <div class="user-avatar">BA</div>
            <div>
                <div style="font-weight: 600;">{{ auth()->user()->name ?? 'Bagus Ario Saloko' }}</div>
                <div style="font-size: 0.875rem; opacity: 0.9;">Staff PPIC</div>
            </div>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </nav>

    <div class="container">
        <!-- Statistics Overview -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">12</div>
                <div class="stat-label">Rencana Aktif</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">5</div>
                <div class="stat-label">Menunggu Persetujuan</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">8</div>
                <div class="stat-label">Sedang Diproses</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">25</div>
                <div class="stat-label">Selesai Bulan Ini</div>
            </div>
        </div>

        <!-- Main Dashboard Cards -->
        <div class="dashboard-grid">
            <!-- Production Planning Card -->
            <div class="card">
                <div class="card-header">
                    <div class="card-icon planning">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h3>Perencanaan Produksi</h3>
                </div>
                <div class="card-content">
                    <p style="color: #64748b; margin-bottom: 1rem;">Buat dan kelola rencana produksi berdasarkan kebutuhan perusahaan menggunakan data master produk.</p>
                    <button class="btn btn-primary" onclick="openModal('planningModal')">
                        <i class="fas fa-plus"></i> Buat Rencana Baru
                    </button>
                    <a href="#production-plans" class="btn btn-secondary" style="margin-left: 0.5rem;">
                        <i class="fas fa-list"></i> Lihat Semua
                    </a>
                </div>
            </div>

            <!-- Production Orders Card -->
            <div class="card">
                <div class="card-header">
                    <div class="card-icon production">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <h3>Order Produksi</h3>
                </div>
                <div class="card-content">
                    <p style="color: #64748b; margin-bottom: 1rem;">Kelola order produksi yang sudah disetujui dengan batas waktu penyelesaian 7 hari kerja.</p>
                    <a href="#production-orders" class="btn btn-primary">
                        <i class="fas fa-tasks"></i> Kelola Order
                    </a>
                    <button class="btn btn-secondary" style="margin-left: 0.5rem;" onclick="updateStatus()">
                        <i class="fas fa-sync"></i> Update Status
                    </button>
                </div>
            </div>

            <!-- Approval Status Card -->
            <div class="card">
                <div class="card-header">
                    <div class="card-icon approval">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3>Status Persetujuan</h3>
                </div>
                <div class="card-content">
                    <p style="color: #64748b; margin-bottom: 1rem;">Pantau status persetujuan dari Manajer Produksi untuk rencana yang sudah dibuat.</p>
                    <div style="margin-bottom: 1rem;">
                        <div class="status-badge status-pending">
                            <i class="fas fa-clock"></i> 5 Menunggu
                        </div>
                        <div class="status-badge status-approved" style="margin-left: 0.5rem;">
                            <i class="fas fa-check"></i> 12 Disetujui
                        </div>
                    </div>
                    <a href="#approvals" class="btn btn-primary">
                        <i class="fas fa-eye"></i> Detail Status
                    </a>
                </div>
            </div>

            <!-- Reports Card -->
            <div class="card">
                <div class="card-header">
                    <div class="card-icon reports">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h3>Laporan Produksi</h3>
                </div>
                <div class="card-content">
                    <p style="color: #64748b; margin-bottom: 1rem;">Buat laporan produksi periodik (mingguan/bulanan) dengan detail rencana, status, dan progres.</p>
                    <button class="btn btn-primary" onclick="openModal('reportModal')">
                        <i class="fas fa-file-alt"></i> Buat Laporan
                    </button>
                    <a href="#reports" class="btn btn-secondary" style="margin-left: 0.5rem;">
                        <i class="fas fa-download"></i> Download
                    </a>
                </div>
            </div>
        </div>

        <!-- Production Plans Table -->
        <div class="card" id="production-plans">
            <div class="card-header">
                <div class="card-icon planning">
                    <i class="fas fa-table"></i>
                </div>
                <h3>Daftar Rencana Produksi</h3>
            </div>
            <div class="card-content">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID Rencana</th>
                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th>Tanggal Dibuat</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>PP-2024-001</td>
                            <td>Komponen A</td>
                            <td>500 unit</td>
                            <td>25 Sep 2024</td>
                            <td>5 Okt 2024</td>
                            <td><span class="status-badge status-approved">Disetujui</span></td>
                            <td>
                                <button class="btn btn-secondary" style="font-size: 0.75rem; padding: 0.5rem;">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>PP-2024-002</td>
                            <td>Komponen B</td>
                            <td>300 unit</td>
                            <td>26 Sep 2024</td>
                            <td>6 Okt 2024</td>
                            <td><span class="status-badge status-pending">Menunggu</span></td>
                            <td>
                                <button class="btn btn-secondary" style="font-size: 0.75rem; padding: 0.5rem;">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>PP-2024-003</td>
                            <td>Komponen C</td>
                            <td>750 unit</td>
                            <td>27 Sep 2024</td>
                            <td>7 Okt 2024</td>
                            <td><span class="status-badge status-processing">Diproses</span></td>
                            <td>
                                <button class="btn btn-secondary" style="font-size: 0.75rem; padding: 0.5rem;">
                                    <i class="fas fa-eye"></i> Detail
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Planning Modal -->
    <div id="planningModal" class="modal">
        <div class="modal-content">
            <h3 style="margin-bottom: 1.5rem;">Buat Rencana Produksi Baru</h3>
            <form>
                <div class="form-group">
                    <label class="form-label">Produk</label>
                    <select class="form-input" required>
                        <option value="">Pilih Produk</option>
                        <option value="komponen-a">Komponen A</option>
                        <option value="komponen-b">Komponen B</option>
                        <option value="komponen-c">Komponen C</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Jumlah Produksi</label>
                    <input type="number" class="form-input" placeholder="Masukkan jumlah" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Tanggal Target Selesai</label>
                    <input type="date" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Keterangan</label>
                    <textarea class="form-input" rows="3" placeholder="Keterangan tambahan..."></textarea>
                </div>
                <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('planningModal')">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Rencana</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Report Modal -->
    <div id="reportModal" class="modal">
        <div class="modal-content">
            <h3 style="margin-bottom: 1.5rem;">Buat Laporan Produksi</h3>
            <form>
                <div class="form-group">
                    <label class="form-label">Jenis Laporan</label>
                    <select class="form-input" required>
                        <option value="">Pilih Jenis Laporan</option>
                        <option value="weekly">Mingguan</option>
                        <option value="monthly">Bulanan</option>
                        <option value="custom">Custom Period</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Periode Dari</label>
                    <input type="date" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Periode Sampai</label>
                    <input type="date" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Format Laporan</label>
                    <select class="form-input" required>
                        <option value="pdf">PDF</option>
                        <option value="excel">Excel</option>
                    </select>
                </div>
                <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('reportModal')">Batal</button>
                    <button type="submit" class="btn btn-primary">Generate Laporan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'block';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        function updateStatus() {
            alert('Fitur update status akan segera tersedia!');
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }

        // Auto refresh stats every 30 seconds (simulation)
        setInterval(() => {
            console.log('Refreshing production data...');
        }, 30000);
    </script>
</body>
</html>