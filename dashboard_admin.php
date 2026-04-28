<?php
// session_start();

// // Check if user is logged in and is admin
// if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
//     header("Location: signin.php");
//     exit();
// }

// // Set admin role if not set
// if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
//     $_SESSION['user_role'] = 'admin';
//     $_SESSION['user_email'] = 'admin@bsu.edu.ph';
//     $_SESSION['user_name'] = 'Security Administrator';
// }

// Handle password change
$password_change_success = false;
$password_change_error = false;
$password_error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($current_password)) {
        $password_change_error = true;
        $password_error_message = 'Please enter your current password.';
    } elseif (strlen($new_password) < 6) {
        $password_change_error = true;
        $password_error_message = 'New password must be at least 6 characters long.';
    } elseif ($new_password !== $confirm_password) {
        $password_change_error = true;
        $password_error_message = 'New password and confirmation do not match.';
    } else {
        $password_change_success = true;
        $_SESSION['temp_password'] = $new_password;
    }
}

// Handle staff account actions (approve/reject from pending)
$staff_action_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['staff_action'])) {
    $staff_id = $_POST['staff_id'] ?? '';
    $action = $_POST['action_type'] ?? '';
    
    if ($action === 'approve') {
        $staff_action_message = "Staff account #$staff_id has been approved!";
    } elseif ($action === 'reject') {
        $staff_action_message = "Staff account #$staff_id has been rejected.";
    }
}

// Handle staff status change (activate/deactivate)
$staff_status_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['staff_status_action'])) {
    $staff_id = $_POST['staff_id'] ?? '';
    $action = $_POST['action_type'] ?? '';
    
    if ($action === 'activate') {
        $staff_status_message = "Staff account #$staff_id has been activated!";
    } elseif ($action === 'deactivate') {
        $staff_status_message = "Staff account #$staff_id has been deactivated.";
    }
}

// Handle RSO organization actions
$rso_action_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['rso_action'])) {
    $rso_id = $_POST['rso_id'] ?? '';
    $action = $_POST['action_type'] ?? '';
    
    if ($action === 'deactivate') {
        $rso_action_message = "Organization #$rso_id has been deactivated.";
    } elseif ($action === 'activate') {
        $rso_action_message = "Organization #$rso_id has been activated.";
    } elseif ($action === 'approve') {
        $rso_action_message = "Organization #$rso_id has been approved.";
    } elseif ($action === 'reject') {
        $rso_action_message = "Organization #$rso_id has been rejected.";
    }
}

// Sample pending staff accounts data (for approval)
$pending_staff = [
    ['id' => 'STF-001', 'name' => 'Maria Santos', 'email' => 'maria.santos@bsu.edu.ph', 'position' => 'SOAU Staff', 'date_applied' => '2024-01-20'],
    ['id' => 'STF-002', 'name' => 'John Dela Cruz', 'email' => 'john.delacruz@bsu.edu.ph', 'position' => 'SOAU Staff', 'date_applied' => '2024-01-18'],
    ['id' => 'STF-003', 'name' => 'Anna Reyes', 'email' => 'anna.reyes@bsu.edu.ph', 'position' => 'SOAU Staff', 'date_applied' => '2024-01-15'],
];

// Sample approved/active staff accounts
$active_staff = [
    ['id' => 'STF-004', 'name' => 'Michael Cruz', 'email' => 'michael.cruz@bsu.edu.ph', 'position' => 'SOAU Coordinator', 'status' => 'active', 'date_approved' => '2023-06-10'],
    ['id' => 'STF-005', 'name' => 'Sarah Lopez', 'email' => 'sarah.lopez@bsu.edu.ph', 'position' => 'Student Affairs Officer', 'status' => 'active', 'date_approved' => '2023-08-15'],
    ['id' => 'STF-006', 'name' => 'David Reyes', 'email' => 'david.reyes@bsu.edu.ph', 'position' => 'SOAU Staff', 'status' => 'inactive', 'date_approved' => '2023-10-20'],
    ['id' => 'STF-007', 'name' => 'Christine Santos', 'email' => 'christine.santos@bsu.edu.ph', 'position' => 'SOAU Staff', 'status' => 'active', 'date_approved' => '2024-01-05'],
];

$active_staff_count = count(array_filter($active_staff, fn($staff) => $staff['status'] === 'active'));
$inactive_staff_count = count(array_filter($active_staff, fn($staff) => $staff['status'] === 'inactive'));

// Sample RSO organizations data
$rso_organizations = [
    ['id' => 'RSO-001', 'name' => 'IT SOCIETY', 'email' => 'it.society@bsu.edu.ph', 'adviser' => 'Prof. Jose Rizal', 'members' => '42', 'status' => 'active', 'date_registered' => '2023-06-15'],
    ['id' => 'RSO-002', 'name' => 'STUDENT COUNCIL', 'email' => 'student.council@bsu.edu.ph', 'adviser' => 'Prof. Maria Santos', 'members' => '35', 'status' => 'active', 'date_registered' => '2023-08-20'],
    ['id' => 'RSO-003', 'name' => 'BSU Chorale', 'email' => 'chorale@bsu.edu.ph', 'adviser' => 'Prof. Ricardo Cruz', 'members' => '50', 'status' => 'inactive', 'date_registered' => '2023-03-10'],
    ['id' => 'RSO-004', 'name' => 'Junior Marketing Association', 'email' => 'jma@bsu.edu.ph', 'adviser' => 'Prof. Ana Lopez', 'members' => '28', 'status' => 'active', 'date_registered' => '2023-10-05']
];

$active_count = count(array_filter($rso_organizations, fn($org) => $org['status'] === 'active'));
$inactive_count = count(array_filter($rso_organizations, fn($org) => $org['status'] === 'inactive'));
$pending_count = count(array_filter($rso_organizations, fn($org) => $org['status'] === 'pending'));

// Sample audit logs for admin actions
$admin_audit_logs = [
    ['timestamp' => '2026-04-28 09:15:23', 'user' => 'Security Administrator', 'action' => 'Approved staff account STF-001', 'ip' => '192.168.1.100'],
    ['timestamp' => '2026-04-28 10:30:45', 'user' => 'Security Administrator', 'action' => 'Deactivated organization RSO-003', 'ip' => '192.168.1.100'],
    ['timestamp' => '2026-04-27 14:20:10', 'user' => 'Security Administrator', 'action' => 'Activated staff account STF-006', 'ip' => '192.168.1.101'],
    ['timestamp' => '2026-04-27 11:05:33', 'user' => 'Security Administrator', 'action' => 'Rejected staff application STF-002', 'ip' => '192.168.1.100'],
    ['timestamp' => '2026-04-26 16:45:22', 'user' => 'Security Administrator', 'action' => 'Changed password', 'ip' => '192.168.1.102'],
    ['timestamp' => '2026-04-25 09:00:00', 'user' => 'Security Administrator', 'action' => 'Logged in to dashboard', 'ip' => '192.168.1.100'],
    ['timestamp' => '2026-04-24 13:20:15', 'user' => 'Security Administrator', 'action' => 'Activated organization RSO-004', 'ip' => '192.168.1.101'],
];

$user_email = $_SESSION['user_email'] ?? 'admin@bsu.edu.ph';
$user_name = $_SESSION['user_name'] ?? 'Security Administrator';
$current_year = date('Y');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security Admin Dashboard | BSU ORG-Track</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --bsu-green: #2d6a4f;
            --bsu-dark: #1b4332;
            --bsu-light: #40916c;
            --bsu-mint: #d8f3dc;
            --bsu-bg-light: #f0faf4;
            --text-dark: #1a1c1e;
            --text-muted: #5f6368;
            --border-color: #e2e8f0;
            --bg-page: #f5f9f7;
            --approved: #10b981;
            --pending: #f59e0b;
            --rejected: #ef4444;
            --admin: #e74c3c;
            --admin-dark: #c0392b;
            --staff-color: #3498db;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
            --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body { 
            font-family: 'Inter', sans-serif; 
            background: linear-gradient(135deg, var(--bg-page) 0%, var(--bsu-bg-light) 100%);
            color: var(--text-dark); 
            min-height: 100vh;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: var(--bsu-mint); border-radius: 10px; }
        ::-webkit-scrollbar-thumb { background: var(--admin); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--admin-dark); }

        /* Navbar */
        .main-navbar {
            background: linear-gradient(135deg, var(--admin-dark) 0%, var(--admin) 100%);
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 5%;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
        }

        .nav-brand a {
            color: white;
            text-decoration: none;
            font-weight: 800;
            font-size: 1.5rem;
            letter-spacing: -0.5px;
        }
        .nav-brand a i { margin-right: 8px; }

        .nav-links {
            list-style: none;
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .nav-links li a {
            color: rgba(255,255,255,0.9);
            text-decoration: none;
            font-size: 1rem;
            font-weight: 500;
            transition: all 0.2s;
        }

        .nav-links li a:hover { color: white; opacity: 0.8; }

        .signin-btn {
            background: white;
            color: var(--admin) !important;
            padding: 8px 22px !important;
            border-radius: 30px;
            font-weight: 700 !important;
        }

        /* Dashboard Layout - Vertical Sidebar */
        .dashboard-layout {
            display: flex;
            max-width: 1600px;
            margin: 10px auto 0;
            padding: 0 0px 0px 0px;
            gap: 28px;
            min-height: calc(100vh - 90px);
        }

        /* Vertical Sidebar Tabs */
        .vertical-tabs {
            width: 280px;
            flex-shrink: 0;
            background: white;
            border-radius: 1px 24px;
            border: 1px solid var(--border-color);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            height: fit-content;
            position: sticky;
            top: 90px;
            align-self: flex-start;
        }

        .vertical-tab {
            display: flex;
            align-items: center;
            gap: 14px;
            width: 100%;
            padding: 16px 20px;
            background: transparent;
            border: none;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-muted);
            cursor: pointer;
            transition: all 0.2s ease;
            text-align: left;
            font-family: 'Inter', sans-serif;
            border-left: 3px solid transparent;
        }

        .vertical-tab i {
            width: 22px;
            font-size: 1.1rem;
            color: var(--text-muted);
        }

        .vertical-tab:hover {
            background: var(--bsu-mint);
            color: var(--bsu-dark);
        }
        .vertical-tab:hover i {
            color: var(--bsu-green);
        }

        .vertical-tab.active {
            background: linear-gradient(90deg, #fee2e2 0%, transparent 100%);
            color: var(--admin-dark);
            font-weight: 600;
            border-left: 3px solid var(--admin);
        }
        .vertical-tab.active i {
            color: var(--admin);
        }

        .logout-item {
            color: #dc2626 !important;
            border-top: 1px solid var(--border-color);
            margin-top: 20px;
        }

        .logout-item i {
            color: #dc2626 !important;
        }

        .logout-item:hover {
            background: #fee2e2 !important;
            color: #b91c1c !important;
        }

        .logout-item:hover i {
            color: #b91c1c !important;
        }

        /* Main Content Area */
        .main-content {
            flex: 1;
            min-width: 0;
        }

        /* Welcome Header inside main content */
        .welcome-header {
            background: linear-gradient(135deg, var(--bsu-dark) 0%, var(--bsu-green) 100%);
            border-radius: 24px;
            padding: 28px 32px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            box-shadow: var(--shadow-md);
            position: relative;
            overflow: hidden;
        }
        .welcome-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 250px;
            height: 250px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
        }

        .welcome-text h2 {
            color: white;
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: -0.3px;
        }

        .welcome-text p {
            color: #fcd5ce;
            font-size: 0.85rem;
        }

        .role-badge {
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(5px);
            padding: 5px 14px;
            border-radius: 30px;
            font-size: 0.7rem;
            display: inline-block;
            margin-top: 10px;
            font-weight: 500;
        }

        /* Tab Content */
        .tab-content {
            display: none;
            animation: fadeInUp 0.3s ease;
        }
        .tab-content.active-tab { display: block; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Cards */
        .info-card, .table-card {
            background: white;
            border-radius: 20px;
            border: 1px solid var(--border-color);
            overflow: hidden;
            margin-bottom: 24px;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s;
        }
        .info-card:hover, .table-card:hover { box-shadow: var(--shadow-md); }

        .info-card { padding: 28px; }

        .section-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--bsu-dark);
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 3px solid var(--bsu-mint);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .section-title i { color: var(--admin); font-size: 1.3rem; }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }

        .stat-value {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 8px;
            color: var(--admin);
        }

        .stat-label {
            font-size: 14px;
            color: #666;
            font-weight: 500;
        }

        .stat-label i {
            margin-right: 6px;
        }

        /* Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 28px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .info-label {
            font-size: 0.7rem;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-value {
            font-size: 1rem;
            font-weight: 500;
            color: var(--text-dark);
            padding: 6px 0;
            border-bottom: 1px dashed var(--border-color);
        }

        /* Tables */
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th {
            text-align: left;
            padding: 14px 12px;
            background: #f9fafb;
            font-weight: 600;
            font-size: 0.7rem;
            color: var(--text-muted);
            border-bottom: 2px solid var(--border-color);
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .data-table td {
            padding: 12px;
            border-bottom: 1px solid var(--border-color);
            font-size: 0.8rem;
        }

        .data-table tr:hover { background: #fef2f2; transition: background 0.2s; }

        .status-badge {
            display: inline-flex;
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 0.65rem;
            font-weight: 700;
        }
        .status-active { background: #d1fae5; color: var(--approved); }
        .status-inactive { background: #fee2e2; color: var(--rejected); }
        .status-pending { background: #fed7aa; color: var(--pending); }

        .btn-sm {
            padding: 5px 14px;
            border: none;
            border-radius: 30px;
            font-size: 0.7rem;
            font-weight: 600;
            cursor: pointer;
            margin: 0 3px;
            transition: all 0.2s;
        }
        .btn-sm:hover { transform: scale(1.02); opacity: 0.9; }
        .btn-approve { background: var(--approved); color: white; }
        .btn-reject { background: var(--rejected); color: white; }
        .btn-activate { background: var(--approved); color: white; }
        .btn-deactivate { background: var(--rejected); color: white; }
        .btn-view { background: var(--staff-color); color: white; }

        .alert {
            padding: 12px 18px;
            border-radius: 14px;
            margin-bottom: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        .alert-success { background: #d1fae5; color: #065f46; border-left: 4px solid var(--approved); }

        /* Password Form */
        .password-form { max-width: 500px; }
        .form-group { margin-bottom: 24px; }
        .form-group label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-dark);
        }
        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            font-size: 0.9rem;
            transition: all 0.2s;
        }
        .form-group input:focus {
            outline: none;
            border-color: var(--admin);
            box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.1);
        }
        .btn-save {
            background: var(--admin);
            color: white;
            padding: 12px 28px;
            border: none;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-save:hover {
            background: var(--admin-dark);
            transform: translateY(-2px);
        }

        .password-strength { margin-top: 8px; font-size: 0.75rem; }
        .strength-weak { color: var(--rejected); }
        .strength-medium { color: var(--pending); }
        .strength-strong { color: var(--approved); }

        /* Sub-section styling */
        .sub-section {
            margin-top: 32px;
        }

        /* Log Filter */
        .log-filter {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            width: 100%;
        }

        .log-filter .search-bar {
            flex: 1;
            min-width: 250px;
            max-width: 100%;
        }

        .log-filter .btn-view {
            white-space: nowrap;
            padding: 10px 18px;
        }

        .search-bar {
            width: 100%;
            max-width: 320px;
            padding: 10px 16px;
            border: 2px solid var(--border-color);
            border-radius: 50px;
            font-size: 0.8rem;
            background: white;
            transition: all 0.2s;
        }
        .search-bar:focus {
            outline: none;
            border-color: var(--admin);
            box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.1);
        }
        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 20px;
        }

        @media (max-width: 900px) {
            .dashboard-layout { flex-direction: column; padding: 10px; margin-top: 80px; }
            .vertical-tabs { width: 100%; position: static; display: flex; flex-wrap: wrap; gap: 6px; padding: 12px; border-radius: 40px; }
            .vertical-tab { width: auto; border-left: none; border-radius: 40px; padding: 8px 18px; }
            .vertical-tab.active { border-left: none; background: var(--admin); color: white; }
            .vertical-tab.active i { color: white; }
            .info-grid { grid-template-columns: 1fr; gap: 16px; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
            .table-header { flex-direction: column; align-items: flex-start; }
            .search-bar { max-width: 100%; }
            .welcome-header { padding: 20px; }
            .welcome-text h2 { font-size: 1.3rem; }
            .log-filter { flex-direction: column; align-items: stretch; }
            .log-filter .btn-view { text-align: center; }
        }

        @media (max-width: 480px) {
            .stats-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<?php 
    if(file_exists("navbar_admin.php")) { 
        include "navbar_admin.php"; 
    }
?>

<div class="dashboard-layout">
    <!-- Vertical Sidebar Tabs -->
    <div class="vertical-tabs">
        <button class="vertical-tab active" onclick="switchTab('dashboard')">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </button>
        <button class="vertical-tab" onclick="switchTab('profile')">
            <i class="fas fa-user-shield"></i> Admin Profile
        </button>
        <button class="vertical-tab" onclick="switchTab('security')">
            <i class="fas fa-lock"></i> Security
        </button>
        <button class="vertical-tab" onclick="switchTab('pending_staff')">
            <i class="fas fa-user-plus"></i> Pending Staff
            <?php if(count($pending_staff) > 0): ?>
                <span style="background: var(--admin); color: white; padding: 2px 8px; border-radius: 20px; font-size: 0.7rem; margin-left: auto;"><?php echo count($pending_staff); ?></span>
            <?php endif; ?>
        </button>
        <button class="vertical-tab" onclick="switchTab('rso_orgs')">
            <i class="fas fa-building"></i> RSO Organizations
        </button>
        <button class="vertical-tab" onclick="switchTab('staff_accounts')">
            <i class="fas fa-users"></i> Staff Accounts
        </button>
        <button class="vertical-tab" onclick="switchTab('audit_logs')">
            <i class="fas fa-history"></i> Audit Logs
        </button>
        
        <!-- Logout Button at the bottom -->
        <button class="vertical-tab logout-item" onclick="handleLogout()">
            <i class="fas fa-sign-out-alt"></i> Logout
        </button>
    </div>

    <div class="main-content">
        <!-- DASHBOARD TAB -->
        <div id="dashboard" class="tab-content active-tab">
            <div class="welcome-header">
                <div class="welcome-text">
                    <h2><i class="fas fa-crown"></i> Welcome, <?php echo htmlspecialchars($user_name); ?>!</h2>
                    <p>Security Administrator Dashboard - Manage staff accounts, RSO organizations, and monitor system security</p>
                    <span class="role-badge"><i class="fas fa-user-shield"></i> Security Administrator</span>
                </div>
                <div>
                    <i class="fas fa-shield-alt" style="color: white; font-size: 42px; opacity: 0.3;"></i>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card" onclick="switchTab('pending_staff')">
                    <div class="stat-value"><?php echo count($pending_staff); ?></div>
                    <div class="stat-label"><i class="fas fa-user-clock"></i> Pending Staff Approvals</div>
                </div>
                <div class="stat-card" onclick="switchTab('staff_accounts')">
                    <div class="stat-value"><?php echo $active_staff_count; ?></div>
                    <div class="stat-label"><i class="fas fa-user-check"></i> Active Staff</div>
                </div>
                <div class="stat-card" onclick="switchTab('rso_orgs')">
                    <div class="stat-value"><?php echo $active_count; ?></div>
                    <div class="stat-label"><i class="fas fa-building"></i> Active Organizations</div>
                </div>
                <div class="stat-card" onclick="switchTab('audit_logs')">
                    <div class="stat-value"><?php echo count($admin_audit_logs); ?></div>
                    <div class="stat-label"><i class="fas fa-history"></i> Recent Actions</div>
                </div>
            </div>
        </div>

        <!-- TAB 1: Admin Profile -->
        <div id="profile" class="tab-content">
            <div class="info-card">
                <h3 class="section-title">
                    <i class="fas fa-user-shield"></i> Security Administrator Profile
                </h3>
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">Full Name</span>
                        <span class="info-value"><?php echo htmlspecialchars($user_name); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Email Address</span>
                        <span class="info-value"><?php echo htmlspecialchars($user_email); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Role</span>
                        <span class="info-value"><i class="fas fa-crown"></i> Security Administrator</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Access Level</span>
                        <span class="info-value"><i class="fas fa-key"></i> Full System Control</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Last Login</span>
                        <span class="info-value"><i class="fas fa-calendar-alt"></i> <?php echo date('F d, Y h:i A'); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Account Status</span>
                        <span class="info-value"><span class="status-badge status-active"><i class="fas fa-circle"></i> Active</span></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 2: Security / Change Password -->
        <div id="security" class="tab-content">
            <div class="info-card">
                <h3 class="section-title">
                    <i class="fas fa-key"></i> Change Password
                </h3>
                
                <?php if ($password_change_success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> Password changed successfully!
                    </div>
                <?php endif; ?>
                
                <?php if ($password_change_error): ?>
                    <div class="alert alert-success" style="background: #fee2e2; color: #991b1b; border-left-color: var(--rejected);">
                        <i class="fas fa-exclamation-triangle"></i> <?php echo $password_error_message; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="password-form">
                    <div class="form-group">
                        <label><i class="fas fa-lock"></i> Current Password</label>
                        <input type="password" name="current_password" placeholder="Enter your current password" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-key"></i> New Password</label>
                        <input type="password" name="new_password" id="new_password" placeholder="Enter new password (min. 6 characters)" required onkeyup="checkPasswordStrength()">
                        <div class="password-strength" id="strengthMessage"></div>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-check-circle"></i> Confirm New Password</label>
                        <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm your new password" required onkeyup="checkPasswordMatch()">
                        <div class="password-strength" id="matchMessage"></div>
                    </div>
                    <button type="submit" name="change_password" class="btn-save"><i class="fas fa-save"></i> Update Password</button>
                </form>
                
                <div class="alert alert-success" style="margin-top: 24px; background: var(--bsu-mint); color: var(--bsu-dark); border-left-color: var(--bsu-green);">
                    <i class="fas fa-info-circle"></i> <strong>Security Note:</strong> Use a strong, unique password to protect your administrator account.
                </div>
            </div>
        </div>

                <!-- TAB 3: Pending Staff Accounts -->
        <div id="pending_staff" class="tab-content">
            <?php if ($staff_action_message): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $staff_action_message; ?></div>
            <?php endif; ?>
            
            <div class="table-card">
                <div style="padding: 20px 20px 0 20px;">
                    <h3 class="section-title"><i class="fas fa-user-plus"></i> Pending Staff Account Approvals</h3>
                </div>
                <?php if (count($pending_staff) > 0): ?>
                    <table class="data-table">
                        <thead>
                            <tr><th>ID</th><th>Name</th><th>Email</th><th>Position</th><th>Date Applied</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pending_staff as $staff): ?>
                            <tr>
                                <td><strong><?php echo $staff['id']; ?></strong></td>
                                <td><?php echo $staff['name']; ?></td>
                                <td><?php echo $staff['email']; ?></td>
                                <td><?php echo $staff['position']; ?></td>
                                <td><?php echo date('M d, Y', strtotime($staff['date_applied'])); ?></td>
                                <td>
                                    <form method="POST" style="display: inline-block;">
                                        <input type="hidden" name="staff_id" value="<?php echo $staff['id']; ?>">
                                        <input type="hidden" name="action_type" value="approve">
                                        <button type="submit" name="staff_action" class="btn-sm btn-approve"><i class="fas fa-check"></i> Approve</button>
                                    </form>
                                    <form method="POST" style="display: inline-block;">
                                        <input type="hidden" name="staff_id" value="<?php echo $staff['id']; ?>">
                                        <input type="hidden" name="action_type" value="reject">
                                        <button type="submit" name="staff_action" class="btn-sm btn-reject"><i class="fas fa-times"></i> Reject</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state" style="padding: 40px; text-align: center;">
                        <p>No pending staff applications</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- TAB 4: RSO Organizations -->
        <div id="rso_orgs" class="tab-content">
            <?php if ($rso_action_message): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $rso_action_message; ?></div>
            <?php endif; ?>
            <div class="table-card">
                <div style="padding: 20px 20px 0 20px;">
                    <h3 class="section-title"><i class="fas fa-building"></i> Recognized Student Organizations</h3>
                </div>
                <table class="data-table">
                    <thead>
                        <tr><th>ID</th><th>Organization Name</th><th>Email</th><th>Adviser</th><th>Members</th><th>Status</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rso_organizations as $org): ?>
                        <tr>
                            <td><strong><?php echo $org['id']; ?></strong></td>
                            <td><?php echo $org['name']; ?></td>
                            <td><?php echo $org['email']; ?></td>
                            <td><?php echo $org['adviser']; ?></td>
                            <td><?php echo $org['members']; ?> members</td>
                            <td><span class="status-badge status-<?php echo $org['status']; ?>"><?php echo ucfirst($org['status']); ?></span></td>
                            <td>
                                <?php if ($org['status'] === 'active'): ?>
                                    <form method="POST" style="display: inline-block;">
                                        <input type="hidden" name="rso_id" value="<?php echo $org['id']; ?>">
                                        <input type="hidden" name="action_type" value="deactivate">
                                        <button type="submit" name="rso_action" class="btn-sm btn-deactivate"><i class="fas fa-ban"></i> Deactivate</button>
                                    </form>
                                <?php elseif ($org['status'] === 'inactive'): ?>
                                    <form method="POST" style="display: inline-block;">
                                        <input type="hidden" name="rso_id" value="<?php echo $org['id']; ?>">
                                        <input type="hidden" name="action_type" value="activate">
                                        <button type="submit" name="rso_action" class="btn-sm btn-activate"><i class="fas fa-play"></i> Activate</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 5: Staff Accounts -->
        <div id="staff_accounts" class="tab-content">
            <?php if ($staff_status_message): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $staff_status_message; ?></div>
            <?php endif; ?>
        

            <div class="table-card">
                <div style="padding: 20px 20px 0 20px;">
                    <h3 class="section-title"><i class="fas fa-users"></i> SOAU Staff Accounts</h3>
                    <p style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 16px;">Manage staff account status (Activate/Deactivate)</p>
                </div>
                <table class="data-table">
                    <thead>
                        <tr><th>ID</th><th>Name</th><th>Email</th><th>Position</th><th>Date Approved</th><th>Status</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($active_staff as $staff): ?>
                        <tr>
                            <td><strong><?php echo $staff['id']; ?></strong></td>
                            <td><?php echo $staff['name']; ?></td>
                            <td><?php echo $staff['email']; ?></td>
                            <td><?php echo $staff['position']; ?></td>
                            <td><?php echo date('M d, Y', strtotime($staff['date_approved'])); ?></td>
                            <td><span class="status-badge status-<?php echo $staff['status']; ?>"><?php echo ucfirst($staff['status']); ?></span></td>
                            <td>
                                <?php if ($staff['status'] === 'active'): ?>
                                    <form method="POST" style="display: inline-block;">
                                        <input type="hidden" name="staff_id" value="<?php echo $staff['id']; ?>">
                                        <input type="hidden" name="action_type" value="deactivate">
                                        <button type="submit" name="staff_status_action" class="btn-sm btn-deactivate"><i class="fas fa-ban"></i> Deactivate</button>
                                    </form>
                                <?php else: ?>
                                    <form method="POST" style="display: inline-block;">
                                        <input type="hidden" name="staff_id" value="<?php echo $staff['id']; ?>">
                                        <input type="hidden" name="action_type" value="activate">
                                        <button type="submit" name="staff_status_action" class="btn-sm btn-activate"><i class="fas fa-play"></i> Activate</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 6: Audit Logs -->
        <div id="audit_logs" class="tab-content">
            <div class="info-card">
                <h3 class="section-title">
                    <i class="fas fa-history"></i> Administrator Audit Logs
                </h3>
                <p style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 14px;">
                    <i class="fas fa-info-circle"></i> Track all administrator actions including approvals, deactivations, and security changes
                </p>
                
                <div class="table-header">
                    <div class="log-filter">
                        <input type="text" id="auditSearch" class="search-bar" placeholder="🔍 Search by action, user, or IP..." onkeyup="filterAuditLogs()">
                        <button class="btn-sm btn-view" onclick="exportAuditLogs()"><i class="fas fa-download"></i> Export CSV</button>
                    </div>
                </div>
                
                <div style="overflow-x: auto;">
                    <table class="data-table" id="auditLogsTable">
                        <thead>
                            <tr><th>Timestamp</th><th>User</th><th>Action Performed</th><th>IP Address</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($admin_audit_logs as $log): ?>
                            <tr>
                                <td><?php echo $log['timestamp']; ?></td>
                                <td><?php echo $log['user']; ?></td>
                                <td><?php echo htmlspecialchars($log['action']); ?></td>
                                <td><?php echo $log['ip']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="alert alert-success" style="margin-top: 20px; background: #fee2e2; color: var(--admin-dark); border-left-color: var(--admin);">
                    <i class="fas fa-shield-alt"></i> All administrator actions are logged for security auditing purposes.
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function switchTab(tabName) {
        // Hide all tab contents
        document.querySelectorAll('.tab-content').forEach(tab => {
            tab.classList.remove('active-tab');
        });
        
        // Remove active class from all vertical tabs
        document.querySelectorAll('.vertical-tab').forEach(btn => {
            btn.classList.remove('active');
        });
        
        // Show selected tab content
        const selectedTab = document.getElementById(tabName);
        if (selectedTab) {
            selectedTab.classList.add('active-tab');
        }
        
        // Find and activate the clicked button
        const buttons = document.querySelectorAll('.vertical-tab');
        for (let btn of buttons) {
            const onclickAttr = btn.getAttribute('onclick');
            if (onclickAttr && onclickAttr.includes(`'${tabName}'`)) {
                btn.classList.add('active');
                break;
            }
        }
    }
    
    function handleLogout() {
        if (confirm('Are you sure you want to logout?')) {
            window.location.href = 'signin.php';
        }
    }
    
    function filterAuditLogs() {
        const input = document.getElementById('auditSearch');
        if (!input) return;
        const filter = input.value.toLowerCase();
        const rows = document.querySelectorAll('#auditLogsTable tbody tr');
        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.indexOf(filter) > -1 ? '' : 'none';
        });
    }
    
    function exportAuditLogs() {
        let csvContent = "Timestamp,User,Action Performed,IP Address\n";
        document.querySelectorAll('#auditLogsTable tbody tr').forEach(row => {
            const cells = row.querySelectorAll('td');
            const rowData = Array.from(cells).map(cell => '"' + cell.innerText.replace(/"/g, '""') + '"').join(',');
            csvContent += rowData + '\n';
        });
        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'admin_audit_logs_' + new Date().toISOString().slice(0,19) + '.csv';
        a.click();
        URL.revokeObjectURL(url);
    }
    
    function checkPasswordStrength() {
        const password = document.getElementById('new_password')?.value || '';
        const strengthMsg = document.getElementById('strengthMessage');
        if (!strengthMsg) return;
        
        if (password.length === 0) {
            strengthMsg.innerHTML = '';
            return;
        }
        
        let strength = '';
        let strengthClass = '';
        
        if (password.length < 6) {
            strength = '🔴 Weak - Too short';
            strengthClass = 'strength-weak';
        } else if (password.length < 10) {
            strength = '🟡 Medium - Could be stronger';
            strengthClass = 'strength-medium';
        } else {
            strength = '🟢 Strong - Good password!';
            strengthClass = 'strength-strong';
        }
        
        strengthMsg.innerHTML = strength;
        strengthMsg.className = 'password-strength ' + strengthClass;
    }
    
    function checkPasswordMatch() {
        const password = document.getElementById('new_password')?.value || '';
        const confirm = document.getElementById('confirm_password')?.value || '';
        const matchMsg = document.getElementById('matchMessage');
        if (!matchMsg) return;
        
        if (confirm.length === 0) {
            matchMsg.innerHTML = '';
            return;
        }
        
        if (password === confirm) {
            matchMsg.innerHTML = '✅ Passwords match';
            matchMsg.className = 'password-strength strength-strong';
        } else {
            matchMsg.innerHTML = '❌ Passwords do not match';
            matchMsg.className = 'password-strength strength-weak';
        }
    }
</script>

</body>
</html>