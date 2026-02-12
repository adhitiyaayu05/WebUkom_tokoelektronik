<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin Toko Elektronik' ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #5B5BFF;
            --secondary-color: #F0F2F5;
            --text-dark: #2D3436;
            --text-light: #636E72;
            --success-color: #00B894;
            --danger-color: #FF7675;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--secondary-color);
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            background: var(--primary-color);
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            padding: 20px;
            color: white;
            overflow-y: auto;
        }

        .sidebar .logo {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar .logo i {
            font-size: 40px;
            margin-right: 10px;
        }

        .sidebar .logo span {
            font-size: 18px;
            font-weight: 600;
        }

        .sidebar .nav-menu {
            list-style: none;
        }

        .sidebar .nav-menu li {
            margin: 15px 0;
        }

        .sidebar .nav-menu a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 12px 15px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .sidebar .nav-menu a:hover,
        .sidebar .nav-menu a.active {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .sidebar .nav-menu i {
            margin-right: 12px;
            width: 20px;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: 250px;
        }

        .topbar {
            background: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .topbar .search-box {
            flex: 1;
            max-width: 400px;
        }

        .topbar .search-box input {
            border: 1px solid #DFE6E9;
            border-radius: 8px;
            padding: 10px 15px;
            width: 100%;
        }

        .topbar .right-section {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .topbar .profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .topbar .profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
        }

        /* ===== CARD STYLING ===== */
        .card-stat {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }

        .card-stat:hover {
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        /* ===== TABLE STYLING ===== */
        .table {
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }

        .table thead {
            background: #F0F2F5;
            border-bottom: 2px solid #E0E0E0;
        }

        .table tbody tr:hover {
            background: #F9F9F9;
        }

        /* ===== BUTTON STYLING ===== */
        .btn-primary {
            background: var(--primary-color);
            border: none;
            color: white;
        }

        .btn-primary:hover {
            background: #4545D6;
            color: white;
        }

        .btn-danger {
            background: var(--danger-color);
            border: none;
            color: white;
        }

        .btn-danger:hover {
            background: #E55A5A;
            color: white;
        }

        /* ===== FORM STYLING ===== */
        .form-control {
            border: 1px solid #DFE6E9;
            border-radius: 8px;
            padding: 10px 15px;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(91, 91, 255, 0.25);
        }

        .form-label {
            font-weight: 500;
            margin-bottom: 8px;
        }

        /* ===== ALERT STYLING ===== */
        .alert {
            border-radius: 8px;
            border: none;
        }

        .alert-success {
            background: #D4EDDA;
            color: #155724;
        }

        .alert-danger {
            background: #F8D7DA;
            color: #721C24;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }

            .main-content {
                margin-left: 200px;
            }

            .topbar {
                flex-direction: column;
                gap: 15px;
            }

            .topbar .search-box {
                max-width: 100%;
            }
        }

        @media (max-width: 576px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                min-height: auto;
            }

            .main-content {
                margin-left: 0;
            }

            .topbar .right-section {
                width: 100%;
                justify-content: space-between;
            }
        }
    </style>
</head>
<body>

</body>