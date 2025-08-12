<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>ExpenseVoyage Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            background-color:rgb(255, 255, 255);
        }
        /* Sidebar */
        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, #02162F, #0a2749);
            color: white;
            min-height: 100vh;
            position: fixed;
            padding-top: 1rem;
            box-shadow: 3px 0 10px rgba(0, 0, 0, 0.3);
        }
        .sidebar h4 {
            font-weight: bold;
            letter-spacing: 1px;
        }
        .sidebar a {
            color: #bdc3c7;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 12px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
            border-radius: 5px;
            margin: 5px 10px;
        }
        .sidebar a i {
            margin-right: 10px;
            font-size: 18px;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: #00aaff;
            transform: translateX(5px);
        }
        /* Topbar */
        .topbar {
            height: 60px;
            background-color: #02162F;
            color: white;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 20px;
            position: fixed;
            top: 0;
            right: 0;
            left: 250px;
            z-index: 1000;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        .topbar .welcome {
            margin-right: auto;
            font-weight: 600;
            font-size: 16px;
        }
        /* Content */
        .content {
            margin-top: 70px;
            margin-left: 250px;
            padding: 20px;
        }
        .card {
            border: none;
            border-radius: 15px;
            backdrop-filter: blur(10px);
        }
        .card-body {
            text-align: center;
        }
        .card h5 {
            font-weight: 600;
        }
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            .topbar {
                left: 0;
                margin-left: 0;
            }
            .content {
                margin-left: 0;
                margin-top: 70px;
            }
        }
        .content{
            /* background-color: black; */
            width: 100%;
        }
        /* .row{
            background-color: red;
        } */
    </style>
</head>
<body>

    <nav class="sidebar">
        <h4 class="text-center mb-4">ExpenseVoyage</h4>
        <a href="#" class="active"><i class="fas fa-chart-line"></i> Dashboard</a>
        <a href="#"><i class="fas fa-plus-circle"></i> Add Expense</a>
        <a href="#"><i class="fas fa-list"></i> View Expenses</a>
        <a href="#"><i class="fas fa-tags"></i> Manage Categories</a>
        <a href="#"><i class="fas fa-chart-pie"></i> Reports</a>
        <a href="#"><i class="fas fa-cog"></i> Settings</a>
       
    </nav>

    <header class="topbar">
        <div class="welcome">Welcome, {{ auth()->user()->name ?? 'Guest' }}</div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-sm btn-light">Logout</button>
        </form>
    </header>

<main class="content">
     <h2 class="mb-4 text-center">Dashboard Overview</h2>

        <div class="row g-4 justify-content-center">
            <div class="col-12 col-md-6 col-lg-3">
                <div class="card shadow-sm p-3 bg-light">
                    <div class="card-body">
                        <h5>Total Expenses</h5>
                        <h3 class="text-primary">PKR 45,000</h3>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <div class="card shadow-sm p-3 bg-light">
                    <div class="card-body">
                        <h5>Categories</h5>
                        <h3 class="text-success">8</h3>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <div class="card shadow-sm p-3 bg-light">
                    <div class="card-body">
                        <h5>Recent Transactions</h5>
                        <h3 class="text-warning">15</h3>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <div class="card shadow-sm p-3 bg-light">
                    <div class="card-body">
                        <h5>Monthly Budget Left</h5>
                        <h3 class="text-danger">PKR 12,000</h3>
                    </div>
                </div>
            </div>
        </div>
</main>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
