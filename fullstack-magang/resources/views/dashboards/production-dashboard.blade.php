<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Production Dashboard - Manufacturing System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .navbar {
            background: linear-gradient(135deg, #0f766e 0%, #047857 100%);
            padding: 1rem 2rem;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .navbar h1 { font-size: 1.5rem; font-weight: 700; }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-avatar {
            width: 40px; height: 40px; border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex; align-items: center; justify-content: center;
            font-weight: 600;
        }

        .logout-btn {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white; padding: 0.5rem 1rem; border-radius: 6px;
            text-decoration: none; font-size: 0.875rem; transition: all 0.2s;
        }

        .logout-btn:hover { background: rgba(255, 255, 255, 0.2); }

        .container { max-width: 1400px; margin: 0 auto; padding: 2rem; }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white; padding: 1.5rem; border-radius: 12px;
            text-align: center; border: 1px solid #e2e8f0;
        }

        .stat-number {
            font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 0.875rem; color: #64748b; font-weight: 500;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .card {
            background: white; border-radius: 12px; padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
        }

        .card-header {
            display: flex; align-items: center; gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .card-icon {
            width: 40px; height: 40px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem; color: white;
        }

        .card-icon.orders { background: linear-gradient(135deg, #2563eb, #1d4ed8); }
        .card-icon.production { background: linear-gradient(135deg, #059669, #047857); }
        .card-icon.quality { background: linear-gradient(135deg, #dc2626, #b91c1c); }
        .card-icon.warehouse { background: linear-gradient(135deg, #ea580c, #c2410c); }

        .card h3 {
            font-size: 1.125rem; font-weight: 600; color: #1e293b;
        }

        .card-content { margin-top: 1rem; }

        .btn {
            display: inline-flex; align-items: center; gap: 0.5rem;
            padding: 0.75rem 1rem; border-radius: 8px; text-decoration: none;
            font-weight: 500; font-size: 0.875rem; transition: all 0.2s;
            border: none; cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(135deg, #059669, #047857);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.4);
        }

        .btn-secondary { background: #f1f5f9; color: #475569; }
        .btn-secondary:hover { background: #e2e8f0; }

        .status-badge {
            display: inline-flex; align-items: center; gap: 0.25rem;
            padding: 0.25rem 0.75rem; border-radius: 9999px;
            font-size: 0.75rem; font-weight: 500;
        }

        .status-waiting { background: #fef3c7; color: #92400e; }
        .status-working { background: #dbeafe; color: #1e40af; }
        .status-completed { background: #d1fae5; color: #065f46; }

        .table {
            width: 100%; border-collapse: collapse; background: white;
            border-radius: 12px; overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .table th {
            background: #f8fafc; padding: 1rem; text-align: left;
            font-weight: 600; color: #374151; border-bottom: 1px solid #e5e7eb;
        }

        .table td { padding: 1rem; border-bottom: 1px solid #f3f4f6; }
        .table tr:hover { background: #f9fafb; }

        .progress-bar {
            width: 100%; height: 8px; background: #e5e7eb;
            border-radius: 4px; overflow: hidden; margin-top: 0.5rem;
        }

        .progress-fill {
            height: 100%; background: linear-gradient(135deg, #059669, #047857);
            transition: width 0.3s ease;
        }

        .stat-card:nth-child(1) .stat-number { color: #2563eb; }
        .stat-card:nth-child(2) .stat-number { color: #059669; }
        .stat-card:nth-child(3) .stat-number { color: #dc2626; }
        .stat-card:nth-child(4) .stat-number { color: #7c3aed; }
        .stat-card:nth-child(5) .stat-number { color: #ea580c; }

        /* Modal Styles */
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
            max-width: 600px;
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
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.1);
        }

        @media (max-width: 768px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .dashboard-grid { grid-template-columns: 1fr; }
            .container { padding: 1rem; }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <h1><i class="fas fa-industry"></i> Production Dashboard</h1>
        <div class="user-info">
            <div class="user-avatar">JD</div>
            <div>
                <div style="font-weight: 600;">{{ $user->name ?? 'John Doe' }}</div>
                <div style="font-size: 0.875rem; opacity: 0.9;">Staff Produksi</div>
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
                <div class="stat-number">8</div>
                <div class="stat-label">Order Menunggu</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">12</div>
                <div class="stat-label">Sedang Dikerjakan</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">3</div>
                <div class="stat-label">Produk Reject</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">45</div>
                <div class="stat-label">Selesai Bulan Ini</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">98%</div>
                <div class="stat-label">Efisiensi Produksi</div>
            </div>
        </div>

        <!-- Main Dashboard Cards -->
        <div class="dashboard-grid">
            <!-- Production Orders Card -->
            <div class="card">
                <div class="card-header">
                    <div class="card-icon orders">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <h3>Order Produksi</h3>
                </div>
                <div class="card-content">
                    <p style="color: #64748b; margin-bottom: 1rem;">Terima dan kelola order produksi dari rencana PPIC yang sudah disetujui Manager dengan detail lengkap.</p>
                    <a href="#production-orders" class="btn btn-primary">
                        <i class="fas fa-tasks"></i> Lihat Order Aktif
                    </a>
                </div>
            </div>

            <!-- Production Status Card -->
            <div class="card">
                <div class="card-header">
                    <div class="card-icon production">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <h3>Status Produksi</h3>
                </div>
                <div class="card-content">
                    <p style="color: #64748b; margin-bottom: 1rem;">Update dan pantau status produksi dengan tracking waktu dan identitas yang mengubah status.</p>
                    <div style="margin-bottom: 1rem;">
                        <div class="status-badge status-waiting">
                            <i class="fas fa-clock"></i> 8 Menunggu
                        </div>
                        <div class="status-badge status-working" style="margin-left: 0.5rem;">
                            <i class="fas fa-play"></i> 12 Dikerjakan
                        </div>
                        <div class="status-badge status-completed" style="margin-left: 0.5rem;">
                            <i class="fas fa-check"></i> 45 Selesai
                        </div>
                    </div>
                    <button class="btn btn-primary" onclick="openModal('statusModal')">
                        <i class="fas fa-edit"></i> Update Status
                    </button>
                </div>
            </div>

            <!-- Quality Control Card -->
            <div class="card">
                <div class="card-header">
                    <div class="card-icon quality">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h3>Quality Control</h3>
                </div>
                <div class="card-content">
                    <p style="color: #64748b; margin-bottom: 1rem;">Catat jumlah produksi aktual dan produk reject (NG) untuk setiap order yang selesai.</p>
                    <div style="margin-bottom: 1rem; padding: 1rem; background: #fee2e2; border-radius: 8px;">
                        <div style="font-weight: 600; color: #dc2626; margin-bottom: 0.5rem;">
                            <i class="fas fa-exclamation-circle"></i> Alert: 3 Produk Reject
                        </div>
                        <div style="font-size: 0.875rem; color: #7f1d1d;">
                            Order PP-2024-001 memiliki 3 unit reject dari 500 unit
                        </div>
                    </div>
                    <button class="btn btn-primary" onclick="openModal('qualityModal')">
                        <i class="fas fa-clipboard-check"></i> Catat Quality
                    </button>
                </div>
            </div>

            <!-- Warehouse Transfer Card -->
            <div class="card">
                <div class="card-header">
                    <div class="card-icon warehouse">
                        <i class="fas fa-warehouse"></i>
                    </div>
                    <h3>Serah Terima Gudang</h3>
                </div>
                <div class="card-content">
                    <p style="color: #64748b; margin-bottom: 1rem;">Serahkan hasil produksi yang sudah selesai ke gudang barang jadi untuk penyimpanan.</p>
                    <div style="margin-bottom: 1rem;">
                        <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.25rem;">Ready to Transfer:</div>
                        <div style="font-weight: 600; color: #ea580c;">5 Order Siap Diserahkan</div>
                    </div>
                    <button class="btn btn-primary" onclick="openModal('transferModal')">
                        <i class="fas fa-truck"></i> Serahkan ke Gudang
                    </button>
                </div>
            </div>
        </div>

        <!-- Production Orders Table -->
        <div class="card" id="production-orders">
            <div class="card-header">
                <div class="card-icon orders">
                    <i class="fas fa-table"></i>
                </div>
                <h3>Daftar Order Produksi Aktif</h3>
            </div>
            <div class="card-content">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID Order</th>
                            <th>Produk</th>
                            <th>Target Qty</th>
                            <th>Actual Qty</th>
                            <th>Reject (NG)</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Progress</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>PO-2024-001</td>
                            <td>Komponen A</td>
                            <td>500</td>
                            <td>497</td>
                            <td>3</td>
                            <td>5 Okt 2024</td>
                            <td><span class="status-badge status-completed">Selesai</span></td>
                            <td>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 100%;"></div>
                                </div>
                            </td>
                            <td>
                                <button class="btn btn-secondary" style="font-size: 0.75rem; padding: 0.5rem;" onclick="viewOrderDetail('PO-2024-001')">
                                    <i class="fas fa-eye"></i> Detail
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>PO-2024-002</td>
                            <td>Komponen B</td>
                            <td>300</td>
                            <td>180</td>
                            <td>0</td>
                            <td>6 Okt 2024</td>
                            <td><span class="status-badge status-working">Dikerjakan</span></td>
                            <td>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 60%;"></div>
                                </div>
                            </td>
                            <td>
                                <button class="btn btn-primary" style="font-size: 0.75rem; padding: 0.5rem;" onclick="updateOrderStatus('PO-2024-002')">
                                    <i class="fas fa-edit"></i> Update
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>PO-2024-003</td>
                            <td>Komponen C</td>
                            <td>750</td>
                            <td>0</td>
                            <td>0</td>
                            <td>7 Okt 2024</td>
                            <td><span class="status-badge status-waiting">Menunggu</span></td>
                            <td>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 0%;"></div>
                                </div>
                            </td>
                            <td>
                                <button class="btn btn-primary" style="font-size: 0.75rem; padding: 0.5rem;" onclick="startProduction('PO-2024-003')">
                                    <i class="fas fa-play"></i> Mulai
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Status Update Modal -->
    <div id="statusModal" class="modal">
        <div class="modal-content">
            <h3 style="margin-bottom: 1.5rem;">Update Status Produksi</h3>
            <form onsubmit="submitStatusUpdate(event)">
                <div class="form-group">
                    <label class="form-label">Order ID</label>
                    <select class="form-input" id="statusOrderId" required>
                        <option value="">Pilih Order</option>
                        <option value="PO-2024-002">PO-2024-002 - Komponen B</option>
                        <option value="PO-2024-003">PO-2024-003 - Komponen C</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Status Baru</label>
                    <select class="form-input" id="newStatus" required>
                        <option value="">Pilih Status</option>
                        <option value="waiting">Menunggu</option>
                        <option value="working">Sedang Dikerjakan</option>
                        <option value="completed">Selesai</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Jumlah Produksi Saat Ini</label>
                    <input type="number" class="form-input" id="currentQty" placeholder="Masukkan jumlah yang sudah diproduksi">
                </div>
                <div class="form-group">
                    <label class="form-label">Catatan</label>
                    <textarea class="form-input" id="statusNotes" rows="3" placeholder="Catatan tambahan..."></textarea>
                </div>
                <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('statusModal')">Batal</button>
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Quality Control Modal -->
    <div id="qualityModal" class="modal">
        <div class="modal-content">
            <h3 style="margin-bottom: 1.5rem;">Catat Quality Control</h3>
            <form onsubmit="submitQuality(event)">
                <div class="form-group">
                    <label class="form-label">Order ID</label>
                    <select class="form-input" id="qualityOrderId" required>
                        <option value="">Pilih Order Selesai</option>
                        <option value="PO-2024-001">PO-2024-001 - Komponen A</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Jumlah Produksi Aktual</label>
                    <input type="number" class="form-input" id="actualQty" placeholder="Jumlah yang berhasil diproduksi" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Jumlah Reject (NG)</label>
                    <input type="number" class="form-input" id="rejectQty" placeholder="Jumlah produk reject" value="0">
                </div>
                <div class="form-group">
                    <label class="form-label">Alasan Reject</label>
                    <textarea class="form-input" id="rejectReason" rows="3" placeholder="Jelaskan alasan produk reject..."></textarea>
                </div>
                <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('qualityModal')">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Quality Report</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Transfer Modal -->
    <div id="transferModal" class="modal">
        <div class="modal-content">
            <h3 style="margin-bottom: 1.5rem;">Serah Terima ke Gudang</h3>
            <form onsubmit="submitTransfer(event)">
                <div class="form-group">
                    <label class="form-label">Order yang Diserahkan</label>
                    <select class="form-input" id="transferOrderId" required>
                        <option value="">Pilih Order Selesai</option>
                        <option value="PO-2024-001">PO-2024-001 - Komponen A (497 unit)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Penerima dari Gudang</label>
                    <input type="text" class="form-input" id="warehouseReceiver" placeholder="Nama staff gudang" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Tanggal Serah Terima</label>
                    <input type="datetime-local" class="form-input" id="transferDate" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Catatan Serah Terima</label>
                    <textarea class="form-input" id="transferNotes" rows="3" placeholder="Catatan tambahan serah terima..."></textarea>
                </div>
                <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('transferModal')">Batal</button>
                    <button type="submit" class="btn btn-primary">Konfirmasi Serah Terima</button>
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

        function updateOrderStatus(orderId) {
            // Pre-populate modal with order ID
            document.getElementById('statusOrderId').value = orderId;
            openModal('statusModal');
        }

        function startProduction(orderId) {
            if (confirm(`Mulai produksi untuk ${orderId}?`)) {
                // Simulate starting production
                showNotification(`Produksi ${orderId} telah dimulai!`, 'success');
                
                // Update UI (dalam implementasi nyata, ini akan update database)
                updateOrderInTable(orderId, 'working', 10);
            }
        }

        function viewOrderDetail(orderId) {
            alert(`Menampilkan detail untuk ${orderId}\n\nFitur detail order akan segera tersedia.`);
        }

        function submitStatusUpdate(event) {
            event.preventDefault();
            
            const orderId = document.getElementById('statusOrderId').value;
            const newStatus = document.getElementById('newStatus').value;
            const currentQty = document.getElementById('currentQty').value;
            const notes = document.getElementById('statusNotes').value;
            
            if (!orderId || !newStatus) {
                alert('Mohon lengkapi semua field yang required');
                return;
            }
            
            // Simulate API call
            showNotification(`Status ${orderId} berhasil diupdate menjadi ${getStatusText(newStatus)}!`, 'success');
            
            // Update UI
            updateOrderInTable(orderId, newStatus, currentQty);
            
            // Close modal and reset form
            closeModal('statusModal');
            event.target.reset();
        }

        function submitQuality(event) {
            event.preventDefault();
            
            const orderId = document.getElementById('qualityOrderId').value;
            const actualQty = document.getElementById('actualQty').value;
            const rejectQty = document.getElementById('rejectQty').value || 0;
            
            // Simulate saving quality data
            showNotification(`Quality report untuk ${orderId} berhasil disimpan!`, 'success');
            
            closeModal('qualityModal');
            event.target.reset();
        }

        function submitTransfer(event) {
            event.preventDefault();
            
            const orderId = document.getElementById('transferOrderId').value;
            const receiver = document.getElementById('warehouseReceiver').value;
            
            // Simulate transfer process
            showNotification(`Order ${orderId} berhasil diserahkan ke ${receiver}!`, 'success');
            
            closeModal('transferModal');
            event.target.reset();
        }

        function updateOrderInTable(orderId, status, qty) {
            // Find and update table row (simplified simulation)
            const rows = document.querySelectorAll('table tbody tr');
            rows.forEach(row => {
                if (row.cells[0].textContent === orderId) {
                    // Update status badge
                    const statusCell = row.cells[6];
                    statusCell.innerHTML = `<span class="status-badge status-${status}">${getStatusText(status)}</span>`;
                    
                    // Update actual quantity if provided
                    if (qty) {
                        row.cells[3].textContent = qty;
                    }
                    
                    // Update progress bar
                    const progressBar = row.querySelector('.progress-fill');
                    if (status === 'working') {
                        progressBar.style.width = '50%';
                    } else if (status === 'completed') {
                        progressBar.style.width = '100%';
                    }
                }
            });
        }

        function getStatusText(status) {
            const statusMap = {
                'waiting': 'Menunggu',
                'working': 'Dikerjakan', 
                'completed': 'Selesai'
            };
            return statusMap[status] || status;
        }

        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${type === 'success' ? '#059669' : '#2563eb'};
                color: white;
                padding: 1rem 1.5rem;
                border-radius: 8px;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                z-index: 1001;
                animation: slideIn 0.3s ease;
            `;
            notification.innerHTML = `<i class="fas fa-bell"></i> ${message}`;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 5000);
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }

        // Set current date for transfer modal
        document.addEventListener('DOMContentLoaded', function() {
            const now = new Date();
            const localDateTime = now.getFullYear() + '-' +
                String(now.getMonth() + 1).padStart(2, '0') + '-' +
                String(now.getDate()).padStart(2, '0') + 'T' +
                String(now.getHours()).padStart(2, '0') + ':' +
                String(now.getMinutes()).padStart(2, '0');
            
            const transferDateInput = document.getElementById('transferDate');
            if (transferDateInput) {
                transferDateInput.value = localDateTime;
            }
        });

        // Auto refresh stats simulation
        setInterval(() => {
            // Simulate real-time data updates
            console.log('Refreshing production data...');
        }, 30000);

        // Add CSS animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideIn {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>