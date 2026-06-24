<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Vendor Production Inbox - Dashboard Indosat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/responsive-global.css') }}">
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav style="background: linear-gradient(90deg, #e91e8c 0%, #f48db8 30%, #ffd9e8 60%, #ffffff 100%); box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-white">Dashboard Vendor - Production Inbox</h1>
                    <p class="text-white text-opacity-90 text-sm">{{ Auth::user()->getRoleDisplayName() }}</p>
                </div>
                <div class="flex items-center gap-4">
                    @if(file_exists(public_path('images/logo_warna.png')))
                        <img src="{{ asset('images/logo_warna.png') }}" alt="Logo Indosat" class="h-16">
                    @endif
                    <div class="text-right">
                        <p class="font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                        <p class="text-gray-600 text-sm">{{ Auth::user()->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-pink-600 hover:bg-pink-700 text-white px-4 py-2 rounded-lg transition font-semibold">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="bg-white rounded-t-2xl shadow-lg p-6 border-b border-gray-100">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <i class="fas fa-tasks text-red-600 text-3xl"></i>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Inbox Production</h1>
                        <p class="text-gray-600 text-sm mt-1">Daftar POSM yang di-assign ke Anda untuk diproduksi</p>
                    </div>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('vendor.shipping') }}" 
                       class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-xl font-semibold transition flex items-center gap-2 shadow-lg hover:shadow-xl">
                        <i class="fas fa-shipping-fast"></i>
                        Form Upload Resi
                    </a>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="bg-white rounded-b-2xl shadow-lg p-6 mb-6">
            <div class="grid grid-cols-4 gap-6">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Total Task</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $stats['total_tasks'] }}</p>
                        </div>
                        <i class="fas fa-clipboard-list text-gray-400 text-3xl"></i>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Urgent (≤3 Hari)</p>
                            <p class="text-2xl font-bold text-red-600">{{ $stats['urgent_tasks'] }}</p>
                        </div>
                        <i class="fas fa-exclamation-triangle text-red-400 text-3xl"></i>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Dalam Proses</p>
                            <p class="text-2xl font-bold text-blue-600">{{ $stats['on_process'] }}</p>
                        </div>
                        <i class="fas fa-cogs text-blue-400 text-3xl"></i>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Selesai</p>
                            <p class="text-2xl font-bold text-green-600">{{ $stats['completed'] }}</p>
                        </div>
                        <i class="fas fa-check-circle text-green-400 text-3xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Production Tasks Table -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center gap-3">
                    <i class="fas fa-industry text-red-600 text-2xl"></i>
                    <div>
                        <h2 class="text-lg font-semibold text-gray-800">Daftar POSM untuk Diproduksi</h2>
                        <p class="text-gray-600 text-sm mt-1">POSM yang telah di-assign oleh Designer</p>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full" id="productionTasksTable">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NO</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Request</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Branch / Requester</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis POSM</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">QTY</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deadline</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="productionTasksBody" class="bg-white divide-y divide-gray-200">
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                                <i class="fas fa-spinner fa-spin text-2xl mb-2"></i>
                                <p>Memuat data...</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div id="productionTasksPagination" class="bg-gray-50 px-6 py-4 border-t">
                <!-- Pagination will be rendered here by JavaScript -->
            </div>
        </div>
        
        <!-- Riwayat Penerimaan Barang Table -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden mt-6">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center gap-3">
                    <i class="fas fa-box-open text-green-600 text-2xl"></i>
                    <div>
                        <h2 class="text-lg font-semibold text-gray-800">Riwayat Penerimaan Barang</h2>
                        <p class="text-gray-600 text-sm mt-1">Data penerimaan barang yang diinput oleh Markom Branch</p>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full" id="shipmentsTable">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NO</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Penerima</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis Matpro</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Branch</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Diterima</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="shipmentsBody" class="bg-white divide-y divide-gray-200">
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                <i class="fas fa-spinner fa-spin text-2xl mb-2"></i>
                                <p>Memuat data...</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <!-- Shipments Pagination -->
            <div id="shipmentsPagination" class="bg-gray-50 px-6 py-4 border-t">
                <!-- Pagination will be rendered here by JavaScript -->
            </div>
        </div>
    </div>

    <!-- Shipment Detail Modal -->
    <div id="shipmentDetailModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-900">Detail Pengiriman</h3>
                <button onclick="closeShipmentModal()" class="text-gray-400 hover:text-gray-500">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>
            <div id="shipmentModalContent" class="space-y-4">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>

    <!-- Detail Modal -->
    <div id="detailModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-900">Detail POSM Request</h3>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-500">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>
            <div id="modalContent" class="space-y-4">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        let currentPage = 1;

        // Load data on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadProductionTasks(1);
            loadMatproReceipts(1);
        });

        // Load Production Tasks data with pagination
        async function loadProductionTasks(page = 1) {
            try {
                const response = await fetch(`/vendor/production?page=${page}`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });

                if (!response.ok) {
                    throw new Error('Failed to fetch production tasks');
                }

                const result = await response.json();
                
                if (result.success && result.data) {
                    const paginatedData = result.data;
                    const tasks = paginatedData.data || paginatedData;
                    
                    displayProductionTasks(tasks, page, paginatedData.per_page || 10);
                    
                    if (paginatedData.last_page) {
                        renderPagination(paginatedData);
                    }
                    
                    currentPage = page;
                }
            } catch (error) {
                console.error('Error loading production tasks:', error);
                document.getElementById('productionTasksBody').innerHTML = `
                    <tr>
                        <td colspan="8" class="px-6 py-8 text-center text-red-500">
                            <i class="fas fa-exclamation-triangle text-2xl mb-2"></i>
                            <p>Gagal memuat data production tasks</p>
                        </td>
                    </tr>
                `;
            }
        }

        // Display Production Tasks data in table
        function displayProductionTasks(tasks, currentPage = 1, perPage = 10) {
            const tbody = document.getElementById('productionTasksBody');
            
            if (tasks.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center">
                            <i class="fas fa-inbox text-gray-300 text-6xl mb-4"></i>
                            <p class="text-gray-500 text-lg mb-4">Belum ada POSM yang di-assign ke Anda</p>
                            <p class="text-gray-400 text-sm">Tunggu Designer meng-assign permintaan POSM</p>
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = tasks.map((task, index) => {
                const rowNumber = (currentPage - 1) * perPage + index + 1;
                const createdAt = new Date(task.created_at).toLocaleDateString('id-ID', {
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric'
                });
                const deadline = new Date(task.deadline).toLocaleDateString('id-ID', {
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric'
                });
                
                // Calculate days left
                const deadlineDate = new Date(task.deadline);
                const today = new Date();
                const daysLeft = Math.ceil((deadlineDate - today) / (1000 * 60 * 60 * 24));
                
                let deadlineClass = '';
                let urgencyBadge = '';
                if (daysLeft < 0) {
                    deadlineClass = 'text-red-700 font-bold';
                    urgencyBadge = '<span class="ml-2 px-2 py-1 text-xs bg-red-100 text-red-800 rounded-full">LEWAT</span>';
                } else if (daysLeft <= 3) {
                    deadlineClass = 'text-red-600 font-semibold';
                    urgencyBadge = `<span class="ml-2 px-2 py-1 text-xs bg-red-100 text-red-800 rounded-full">${daysLeft}h</span>`;
                } else if (daysLeft <= 7) {
                    deadlineClass = 'text-orange-600';
                    urgencyBadge = `<span class="ml-2 px-2 py-1 text-xs bg-orange-100 text-orange-800 rounded-full">${daysLeft}h</span>`;
                }
                
                const statusBadgeClass = task.production_status === 'completed' ? 
                    'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800';
                const statusLabel = task.production_status === 'completed' ? 'Selesai' : 'Proses';
                
                // Truncate text helper
                const truncate = (text, maxLength = 30) => {
                    if (!text) return 'N/A';
                    return text.length > maxLength ? text.substring(0, maxLength) + '...' : text;
                };
                
                return `
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            ${rowNumber}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            ${createdAt}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            <div class="font-medium">${truncate(task.branch, 25)}</div>
                            <div class="text-gray-500">${truncate(task.requester_name, 30)}</div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            ${truncate(task.posm_type, 20)}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            ${task.quantity}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm ${deadlineClass}">
                            ${deadline}${urgencyBadge}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full ${statusBadgeClass}">
                                ${statusLabel}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <button onclick="viewDetail(${task.id})" 
                                    class="text-blue-600 hover:text-blue-900 mr-3">
                                <i class="fas fa-eye"></i> Detail
                            </button>
                            <a href="{{ route('vendor.shipping') }}" 
                               class="inline-flex items-center gap-1 bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded-lg transition text-xs font-semibold">
                                <i class="fas fa-shipping-fast"></i> Upload Resi
                            </a>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        // Render pagination
        function renderPagination(paginationData) {
            const container = document.getElementById('productionTasksPagination');
            if (!container) return;

            const { current_page, last_page } = paginationData;
            
            let html = '<nav class="flex items-center justify-center gap-2 py-4">';
            
            // Previous button
            if (current_page > 1) {
                html += `<button onclick="loadProductionTasks(${current_page - 1})" 
                    class="inline-flex items-center justify-center w-10 h-10 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </button>`;
            } else {
                html += `<button disabled 
                    class="inline-flex items-center justify-center w-10 h-10 text-sm font-medium text-gray-400 bg-white border border-gray-300 rounded cursor-not-allowed">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </button>`;
            }
            
            // Page numbers
            for (let i = 1; i <= last_page; i++) {
                if (i === current_page) {
                    html += `<button class="inline-flex items-center justify-center w-10 h-10 text-sm font-semibold text-white bg-red-600 border border-red-600 rounded">${i}</button>`;
                } else {
                    html += `<button onclick="loadProductionTasks(${i})" 
                        class="inline-flex items-center justify-center w-10 h-10 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50 transition">${i}</button>`;
                }
            }
            
            // Next button
            if (current_page < last_page) {
                html += `<button onclick="loadProductionTasks(${current_page + 1})" 
                    class="inline-flex items-center justify-center w-10 h-10 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>`;
            } else {
                html += `<button disabled 
                    class="inline-flex items-center justify-center w-10 h-10 text-sm font-medium text-gray-400 bg-white border border-gray-300 rounded cursor-not-allowed">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>`;
            }
            
            html += '</nav>';
            container.innerHTML = html;
        }

        async function viewDetail(id) {
            try {
                const response = await fetch(`/vendor/production/${id}`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });

                const result = await response.json();
                
                if (result.success) {
                    const data = result.data;
                    
                    document.getElementById('modalContent').innerHTML = `
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Branch</label>
                                <p class="mt-1 text-sm text-gray-900">${data.branch}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Requester</label>
                                <p class="mt-1 text-sm text-gray-900">${data.requester_name}</p>
                                <p class="mt-1 text-sm text-gray-500">${data.requester_phone}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Lokasi Pemasangan</label>
                                <p class="mt-1 text-sm text-gray-900">${data.site_name || '-'}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Deadline</label>
                                <p class="mt-1 text-sm text-gray-900">${new Date(data.deadline).toLocaleDateString('id-ID')}</p>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Alamat Pengiriman</label>
                                <p class="mt-1 text-sm text-gray-900">${data.shipping_address}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tujuan</label>
                                <p class="mt-1 text-sm text-gray-900">${data.purpose}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Jenis POSM</label>
                                <p class="mt-1 text-sm text-gray-900">${data.posm_type}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Quantity</label>
                                <p class="mt-1 text-sm text-gray-900">${data.quantity}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Jenis Finishing</label>
                                <p class="mt-1 text-sm text-gray-900">${data.finishing_type || '-'}</p>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Elemen Wajib</label>
                                <p class="mt-1 text-sm text-gray-900">${data.mandatory_elements}</p>
                            </div>
                            
                            <div class="col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Link Spreadsheet/Excel</label>
                                ${data.spreadsheet_link ? `
                                    <a href="${data.spreadsheet_link}" target="_blank" class="inline-flex items-center px-3 py-2 bg-green-600 hover:bg-green-700 text-white text-sm rounded transition">
                                        <i class="fas fa-external-link-alt mr-2"></i>
                                        Buka Link
                                    </a>
                                ` : '<p class="text-sm text-gray-400 italic">Tidak ada link</p>'}
                            </div>
                            
                            <div class="col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Link PPT/Desain</label>
                                ${data.design_link ? `
                                    <a href="${data.design_link}" target="_blank" class="inline-flex items-center px-3 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm rounded transition">
                                        <i class="fas fa-external-link-alt mr-2"></i>
                                        Buka Link
                                    </a>
                                ` : '<p class="text-sm text-gray-400 italic">Tidak ada link</p>'}
                            </div>
                            
                            ${data.attachment_files && data.attachment_files.length > 0 ? `
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">File Attachments (${data.attachment_files.length})</label>
                                <div class="space-y-2">
                                    ${data.attachment_files.map((file, index) => `
                                        <a href="/storage/posm-attachments/${file}" target="_blank" download class="flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition">
                                            <i class="fas fa-download mr-2"></i>
                                            <span class="flex-1 truncate">File ${index + 1}: ${file}</span>
                                        </a>
                                    `).join('')}
                                </div>
                            </div>
                            ` : ''}
                            ${data.notes ? `
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Catatan</label>
                                <p class="mt-1 text-sm text-gray-900">${data.notes}</p>
                            </div>
                            ` : ''}
                            
                            <div class="col-span-2 mt-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                                <p class="text-sm text-green-700 mb-3">
                                    <i class="fas fa-info-circle mr-2"></i>Setelah selesai produksi, silakan upload nomor resi pengiriman
                                </p>
                                <a href="{{ route('vendor.shipping') }}" 
                                   class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition font-semibold">
                                    <i class="fas fa-shipping-fast"></i>
                                    Upload Resi Pengiriman
                                </a>
                            </div>
                        </div>
                    `;
                    document.getElementById('detailModal').classList.remove('hidden');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Gagal memuat detail POSM request');
            }
        }

        function closeModal() {
            document.getElementById('detailModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('detailModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
        
        // Load Matpro Receipts data with pagination (uploaded by Markom Branch)
        async function loadMatproReceipts(page = 1) {
            try {
                const response = await fetch(`/vendor/matpro-receipts/data?page=${page}`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });

                if (!response.ok) {
                    throw new Error('Failed to fetch matpro receipts');
                }

                const result = await response.json();
                
                if (result.success && result.data) {
                    const paginatedData = result.data;
                    const receipts = paginatedData.data || paginatedData;
                    
                    displayMatproReceipts(receipts, page, paginatedData.per_page || 10);
                    
                    if (paginatedData.last_page) {
                        renderReceiptsPagination(paginatedData);
                    }
                }
            } catch (error) {
                console.error('Error loading matpro receipts:', error);
                document.getElementById('shipmentsBody').innerHTML = `
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-red-500">
                            <i class="fas fa-exclamation-triangle text-2xl mb-2"></i>
                            <p>Gagal memuat data penerimaan</p>
                        </td>
                    </tr>
                `;
            }
        }
        
        // Display Matpro Receipts data in table (uploaded by Markom Branch)
        function displayMatproReceipts(receipts, currentPage = 1, perPage = 10) {
            const tbody = document.getElementById('shipmentsBody');
            
            if (receipts.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <i class="fas fa-inbox text-gray-300 text-6xl mb-4"></i>
                            <p class="text-gray-500 text-lg mb-4">Belum ada data penerimaan barang</p>
                            <p class="text-gray-400 text-sm">Data penerimaan dari Markom Branch akan muncul di sini</p>
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = receipts.map((receipt, index) => {
                const rowNumber = (currentPage - 1) * perPage + index + 1;
                const tanggalDiterima = new Date(receipt.tanggal_diterima).toLocaleDateString('id-ID', {
                    day: '2-digit',
                    month: 'long',
                    year: 'numeric'
                });
                
                // Truncate text helper
                const truncate = (text, maxLength = 40) => {
                    if (!text) return 'N/A';
                    return text.length > maxLength ? text.substring(0, maxLength) + '...' : text;
                };
                
                return `
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            ${rowNumber}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-semibold">
                            ${receipt.nama_penerima}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            ${truncate(receipt.matpro, 30)}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            ${truncate(receipt.branch, 40)}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            ${tanggalDiterima}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                Diterima
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <button onclick="viewReceiptDetail(${receipt.id})" 
                                    class="text-blue-600 hover:text-blue-900">
                                <i class="fas fa-eye"></i> Detail
                            </button>
                        </td>
                    </tr>
                `;
            }).join('');
        }
        
        // Render receipts pagination
        function renderReceiptsPagination(paginationData) {
            const container = document.getElementById('shipmentsPagination');
            if (!container) return;

            const { current_page, last_page } = paginationData;
            
            let html = '<nav class="flex items-center justify-center gap-2 py-4">';
            
            // Previous button
            if (current_page > 1) {
                html += `<button onclick="loadMatproReceipts(${current_page - 1})" 
                    class="inline-flex items-center justify-center w-10 h-10 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </button>`;
            } else {
                html += `<button disabled 
                    class="inline-flex items-center justify-center w-10 h-10 text-sm font-medium text-gray-400 bg-white border border-gray-300 rounded cursor-not-allowed">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </button>`;
            }
            
            // Page numbers
            for (let i = 1; i <= last_page; i++) {
                if (i === current_page) {
                    html += `<button class="inline-flex items-center justify-center w-10 h-10 text-sm font-semibold text-white bg-blue-600 border border-blue-600 rounded">${i}</button>`;
                } else {
                    html += `<button onclick="loadMatproReceipts(${i})" 
                        class="inline-flex items-center justify-center w-10 h-10 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50 transition">${i}</button>`;
                }
            }
            
            // Next button
            if (current_page < last_page) {
                html += `<button onclick="loadMatproReceipts(${current_page + 1})" 
                    class="inline-flex items-center justify-center w-10 h-10 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>`;
            } else {
                html += `<button disabled 
                    class="inline-flex items-center justify-center w-10 h-10 text-sm font-medium text-gray-400 bg-white border border-gray-300 rounded cursor-not-allowed">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>`;
            }
            
            html += '</nav>';
            container.innerHTML = html;
        }
        
        async function viewReceiptDetail(id) {
            try {
                const response = await fetch(`/vendor/matpro-receipts/${id}`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });

                const result = await response.json();
                
                if (result.success) {
                    const data = result.data;
                    
                    document.getElementById('shipmentModalContent').innerHTML = `
                        <div class="grid grid-cols-2 gap-4">
                            <div class="col-span-2 bg-green-50 p-4 rounded-lg border border-green-200">
                                <h4 class="text-lg font-bold text-green-800 mb-2">
                                    <i class="fas fa-box-open mr-2"></i>Bukti Penerimaan Barang
                                </h4>
                                <p class="text-sm text-green-700">Data ini diinput oleh Markom Branch sebagai konfirmasi penerimaan barang</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama Penerima</label>
                                <p class="mt-1 text-lg font-bold text-gray-900">${data.nama_penerima}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Branch</label>
                                <p class="mt-1 text-sm text-gray-900">${data.branch}</p>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Jenis Matpro</label>
                                <p class="mt-1 text-sm text-gray-900 font-semibold">${data.matpro}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tanggal Diterima</label>
                                <p class="mt-1 text-sm text-gray-900">${new Date(data.tanggal_diterima).toLocaleDateString('id-ID', {
                                    day: '2-digit',
                                    month: 'long',
                                    year: 'numeric'
                                })}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Status</label>
                                <span class="mt-1 inline-block px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-1"></i>Diterima
                                </span>
                            </div>
                            ${data.latitude && data.longitude ? `
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-map-marker-alt mr-1"></i>Lokasi GPS Penerimaan
                                </label>
                                <div class="bg-gray-100 p-3 rounded-lg">
                                    <p class="text-sm text-gray-700">
                                        <i class="fas fa-crosshairs text-red-500 mr-1"></i>
                                        Latitude: ${data.latitude}, Longitude: ${data.longitude}
                                    </p>
                                    <a href="https://www.google.com/maps?q=${data.latitude},${data.longitude}" 
                                       target="_blank" 
                                       class="inline-block mt-2 text-blue-600 hover:text-blue-800 text-sm font-semibold">
                                        <i class="fas fa-external-link-alt mr-1"></i>Buka Lokasi di Google Maps
                                    </a>
                                </div>
                            </div>
                            ` : ''}
                            ${data.bukti_file ? `
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-camera mr-1"></i>Bukti Foto Penerimaan
                                </label>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <img src="/storage/${data.bukti_file}" 
                                         alt="Bukti Penerimaan" 
                                         class="w-full max-w-md mx-auto rounded-lg shadow-lg border border-gray-200 cursor-pointer hover:shadow-xl transition"
                                         onclick="window.open('/storage/${data.bukti_file}', '_blank')">
                                    <p class="text-xs text-gray-500 text-center mt-2">Klik gambar untuk memperbesar</p>
                                </div>
                            </div>
                            ` : ''}
                            ${data.user ? `
                            <div class="col-span-2 mt-2 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                                <p class="text-xs text-blue-700">
                                    <i class="fas fa-user mr-1"></i>Diinput oleh: <strong>${data.user.name}</strong> (${data.user.email})
                                </p>
                            </div>
                            ` : ''}
                        </div>
                    `;
                    document.getElementById('shipmentDetailModal').classList.remove('hidden');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Gagal memuat detail penerimaan barang');
            }
        }
        
        function closeShipmentModal() {
            document.getElementById('shipmentDetailModal').classList.add('hidden');
        }
        
        // Close shipment modal when clicking outside
        document.getElementById('shipmentDetailModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeShipmentModal();
            }
        });
    </script>
</body>
</html>
