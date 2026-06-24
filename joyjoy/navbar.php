<?php require_once 'auth.php'; ?>

<style>
    body {
        margin: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #ecd5e7;
    }

    .navbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 35px;
        height: 70px;
        background: #ffffff;
        box-shadow: 0 2px 10px rgba(0,0,0,0.06);
    }

    .nav-left {
        display: flex; 
        align-items: center;
    }

    .brand {
        font-size: 18px;
        font-weight: 800;
        color: #1e293b;
        letter-spacing: 0.5px;
    }

    .nav-links {
        display: flex;
        gap: 8px;
        margin-left: 40px;
    }

    .nav-links a {
        text-decoration: none;
        color: #64748b;
        font-weight: 600;
        font-size: 14px;
        padding: 8px 14px;
        border-radius: 6px;
        transition: all 0.2s ease;
    }

    .nav-links a:hover {
        background: #f1f5f9;
        color: #0f172a;
    }

    .right {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    /* Container for the logged-in status */
    .status-container {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #f8fafc;
        padding: 6px 14px;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
    }

    .status-label {
        font-size: 12px;
        color: #94a3b8;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .user {
        font-weight: 700;
        font-size: 14px;
        color: #1e293b;
    }

    /* Role Badges */
    .badge {
        font-size: 11px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .badge-admin {
        background: #e0e7ff;
        color: #4338ca;
    }

    .badge-staff {
        background: #f1f5f9;
        color: #475569;
    }

    /* Logout Button */
    .logout {
        background: #fee2e2;
        color: #ef4444;
        padding: 8px 14px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.2s ease;
    }

    .logout:hover {
        background: #ef4444;
        color: white;
    }
</style>

<div class="navbar">

    <div class="nav-left">
        <div class="brand">INVENTORY SYSTEM</div>

        <div class="nav-links">
            <a href="index.php">Products</a>
            <?php if (isAdmin()): ?>
                <a href="add.php">Add Product</a>
                <a href="reports.php">Reports</a>
                <a href="users.php">Users</a>

            <?php endif; ?>
        </div>
    </div>

    <div class="right">
        <?php 
            
            $userRole = strtolower($_SESSION['role'] ?? 'staff'); 
            $badgeClass = ($userRole === 'admin') ? 'badge-admin' : 'badge-staff';
        ?>
        
        <div class="status-container">
            <span class="status-label">Logged in:</span>
            <span class="user">
                <?= htmlspecialchars(getUsername()) ?>
            </span>
            <span class="badge <?= $badgeClass ?>">
                <?= htmlspecialchars($userRole) ?>
            </span>
        </div>

        <a class="logout" href="logout.php">Logout</a>
    </div>

</div>