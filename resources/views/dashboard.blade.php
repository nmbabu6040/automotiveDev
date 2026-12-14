<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Shop | Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary: #2563eb;
            --dark: #172033;
            --sidebar-width: 260px;
        }

        body {
            background: #f5f7fb;
            font-family: Arial, sans-serif;
            color: #263248;
        }

        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: var(--dark);
            color: white;
            padding: 25px 15px;
            overflow-y: auto;
            z-index: 1000;
        }

        .brand {
            font-size: 23px;
            font-weight: 700;
            padding: 0 15px 30px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #aab5c8;
            padding: 12px 15px;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 5px;
            transition: .3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: var(--primary);
            color: white;
        }

        .sidebar a i {
            font-size: 18px;
        }

        .menu-label {
            color: #66758e;
            font-size: 11px;
            font-weight: 700;
            padding: 20px 15px 8px;
            text-transform: uppercase;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 25px;
        }

        .topbar {
            background: white;
            padding: 15px 22px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 13px;
            border: 1px solid #edf0f5;
            height: 100%;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 23px;
        }

        .stat-value {
            font-size: 26px;
            font-weight: 700;
            margin: 15px 0 5px;
        }

        .content-card {
            background: white;
            padding: 22px;
            border-radius: 13px;
            border: 1px solid #edf0f5;
            height: 100%;
        }

        .table th {
            color: #778399;
            font-size: 12px;
            text-transform: uppercase;
            padding: 15px 10px;
        }

        .table td {
            padding: 16px 10px;
            vertical-align: middle;
            font-size: 14px;
        }

        .product-img {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            object-fit: cover;
        }

        @media(max-width: 991px) {
            .sidebar {
                transform: translateX(-100%);
                transition: .3s;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- Sidebar -->

    <!-- Main Content -->
    <main class="main-content">

        <!-- Topbar -->
        <div class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light d-lg-none" onclick="toggleSidebar()">
                    <i class="bi bi-list fs-4"></i>
                </button>
                <div>
                    <h5 class="mb-0 fw-bold">Dashboard</h5>
                    <small class="text-muted">Welcome back, Admin!</small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light position-relative">
                    <i class="bi bi-bell fs-5"></i>
                    <span
                        class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">3</span>
                </button>

                <div class="d-flex align-items-center gap-2">
                    <img src="https://ui-avatars.com/api/?name=Admin&background=2563eb&color=fff" width="40"
                        class="rounded-circle">
                    <div class="d-none d-sm-block">
                        <strong class="d-block">Admin</strong>
                        <small class="text-muted">Super Admin</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Date & Action -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Overview</h4>
                <p class="text-muted mb-0">Here's what's happening in your shop.</p>
            </div>
            <button class="btn btn-primary">
                <i class="bi bi-download me-2"></i> Export Report
            </button>
        </div>

        <!-- Statistics -->
        <div class="row g-3 mb-4">

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Total Sales</span>
                        <div class="stat-icon bg-primary-subtle text-primary">
                            <i class="bi bi-currency-dollar"></i>
                        </div>
                    </div>
                    <div class="stat-value">৳ 2,45,800</div>
                    <small class="text-success"><i class="bi bi-arrow-up"></i> 12.5% this month</small>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Total Orders</span>
                        <div class="stat-icon bg-success-subtle text-success">
                            <i class="bi bi-bag-check"></i>
                        </div>
                    </div>
                    <div class="stat-value">1,245</div>
                    <small class="text-success"><i class="bi bi-arrow-up"></i> 8.2% this month</small>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Total Products</span>
                        <div class="stat-icon bg-warning-subtle text-warning">
                            <i class="bi bi-box-seam"></i>
                        </div>
                    </div>
                    <div class="stat-value">856</div>
                    <small class="text-muted">Across all branches</small>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Total Customers</span>
                        <div class="stat-icon bg-danger-subtle text-danger">
                            <i class="bi bi-people"></i>
                        </div>
                    </div>
                    <div class="stat-value">3,580</div>
                    <small class="text-success"><i class="bi bi-arrow-up"></i> 15.4% this month</small>
                </div>
            </div>

        </div>

        <!-- Charts -->
        <div class="row g-3 mb-4">

            <div class="col-lg-8">
                <div class="content-card">
                    <div class="d-flex justify-content-between mb-3">
                        <h6 class="fw-bold">Sales Overview</h6>
                        <select class="form-select form-select-sm w-auto">
                            <option>This Year</option>
                            <option>This Month</option>
                            <option>This Week</option>
                        </select>
                    </div>
                    <canvas id="salesChart" height="110"></canvas>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="content-card">
                    <h6 class="fw-bold mb-4">Order Status</h6>
                    <canvas id="orderChart"></canvas>
                    <div class="mt-4 small">
                        <p><span class="text-primary">●</span> Delivered <span class="float-end">65%</span></p>
                        <p><span class="text-warning">●</span> Pending <span class="float-end">20%</span></p>
                        <p><span class="text-danger">●</span> Cancelled <span class="float-end">15%</span></p>
                    </div>
                </div>
            </div>

        </div>

        <!-- Recent Orders -->
        <div class="content-card mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Recent Orders</h6>
                <a href="#" class="text-primary text-decoration-none">View All</a>
            </div>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Branch</th>
                            <th>Amount</th>
                            <th>Payment</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#ORD-1001</td>
                            <td>Rahim Ahmed</td>
                            <td>Dhaka</td>
                            <td>৳ 2,500</td>
                            <td>Paid</td>
                            <td><span class="badge bg-success-subtle text-success">Delivered</span></td>
                        </tr>
                        <tr>
                            <td>#ORD-1002</td>
                            <td>Karim Hasan</td>
                            <td>Chittagong</td>
                            <td>৳ 1,800</td>
                            <td>Cash</td>
                            <td><span class="badge bg-warning-subtle text-warning">Pending</span></td>
                        </tr>
                        <tr>
                            <td>#ORD-1003</td>
                            <td>Abdullah Khan</td>
                            <td>Dhaka</td>
                            <td>৳ 3,200</td>
                            <td>Paid</td>
                            <td><span class="badge bg-success-subtle text-success">Delivered</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Low Stock -->
        <div class="content-card">
            <div class="d-flex justify-content-between mb-3">
                <h6 class="fw-bold">Low Stock Products</h6>
                <a href="#" class="text-primary text-decoration-none">View All</a>
            </div>

            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>SKU</th>
                            <th>Available Stock</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Fresh Milk 1L</td>
                            <td>PRD-001</td>
                            <td>5</td>
                            <td><span class="badge bg-danger-subtle text-danger">Low Stock</span></td>
                        </tr>
                        <tr>
                            <td>Organic Rice 5KG</td>
                            <td>PRD-002</td>
                            <td>8</td>
                            <td><span class="badge bg-warning-subtle text-warning">Warning</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }

        new Chart(document.getElementById('salesChart'), {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Sales',
                    data: [12000, 19000, 15000, 25000, 22000, 35000, 30000, 42000, 38000, 50000, 45000,
                        60000
                    ],
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37,99,235,.1)',
                    fill: true,
                    tension: .4,
                    pointRadius: 3
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        new Chart(document.getElementById('orderChart'), {
            type: 'doughnut',
            data: {
                labels: ['Delivered', 'Pending', 'Cancelled'],
                datasets: [{
                    data: [65, 20, 15],
                    backgroundColor: ['#2563eb', '#f59e0b', '#ef4444'],
                    borderWidth: 0
                }]
            },
            options: {
                cutout: '72%',
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    </script>

</body>

</html>
