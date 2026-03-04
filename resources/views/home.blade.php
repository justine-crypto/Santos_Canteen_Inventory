<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Canteen Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            background-color: #f0f2f5; 
            font-family: 'Inter', sans-serif; 
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .main-card {
            background: white;
            padding: 50px;
            border-radius: 24px;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 900px;
            width: 100%;
        }
        .menu-item {
            text-decoration: none;
            color: #4a5568;
            padding: 30px;
            border-radius: 20px;
            transition: all 0.3s;
            border: 2px solid transparent;
            display: block;
        }
        .menu-item:hover {
            background: #f8fafc;
            border-color: #e2e8f0;
            transform: translateY(-5px);
        }
        .icon-wrapper {
            font-size: 3rem;
            margin-bottom: 15px;
            display: block;
        }
        .title { color: #1a202c; font-weight: 700; }
        .subtitle { color: #718096; margin-bottom: 40px; }
    </style>
</head>
<body>

<div class="main-card">
    <h1 class="title">Canteen Management</h1>
    <p class="subtitle">Efficiently manage your inventory and suppliers in one place.</p>

    <div class="row g-4">
        <div class="col-md-4">
            <a href="{{ url('/stock') }}" class="menu-item">
                <span class="icon-wrapper">📦</span>
                <h6 class="fw-bold">Products Inventory</h6>
            </a>
        </div>

        <div class="col-md-4">
            <a href="#" class="menu-item" style="background: #f0fdf4; border-color: #bbf7d0;">
                <span class="icon-wrapper">🤝</span>
                <h6 class="fw-bold text-success">Manage Suppliers</h6>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ url('/stock') }}" class="menu-item">
                <span class="icon-wrapper" style="color: #6366f1;">➕</span>
                <h6 class="fw-bold">New Stock Delivery</h6>
            </a>
        </div>
    </div>
</div>

</body>
</html>