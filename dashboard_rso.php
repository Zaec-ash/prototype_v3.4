<?php
// session_start();

// // Check if user is logged in
// if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
//     header("Location: signin.php");
//     exit();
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
        logOrgAction("Changed password");
    }
}

// Handle file upload submission
$upload_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_requirements'])) {
    $application_id = $_POST['application_id'] ?? '';
    $upload_message = "Requirements for application #$application_id have been submitted successfully!";
    logOrgAction("Submitted requirements for application #$application_id");
}

// Handle accomplishment report submission
$accomplishment_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_accomplishment'])) {
    $permit_id = $_POST['permit_id'] ?? '';
    $activity_title = $_POST['activity_title'] ?? '';
    $accomplishment_message = "Accomplishment report for #$permit_id - $activity_title has been submitted successfully!";
    logOrgAction("Submitted accomplishment report for permit #$permit_id - $activity_title");
}

// Function to log organization actions
function logOrgAction($actionDetails) {
    $logFile = 'org_audit_log.txt';
    $timestamp = date('Y-m-d H:i:s');
    $userName = $_SESSION['user_name'] ?? 'Unknown Organization';
    $logEntry = "[$timestamp] $userName - $actionDetails" . PHP_EOL;
    file_put_contents($logFile, $logEntry, FILE_APPEND);
}

// Sample audit logs for organization
$org_audit_logs = [
    ['timestamp' => '2026-04-28 09:15:23', 'user' => 'IT SOCIETY', 'action' => 'Submitted requirements for application #2024-001', 'ip' => '192.168.1.100'],
    ['timestamp' => '2026-04-27 14:20:10', 'user' => 'IT SOCIETY', 'action' => 'Changed password', 'ip' => '192.168.1.101'],
    ['timestamp' => '2026-04-25 11:05:33', 'user' => 'IT SOCIETY', 'action' => 'Submitted accomplishment report for permit #08-0114', 'ip' => '192.168.1.100'],
    ['timestamp' => '2026-04-20 16:45:22', 'user' => 'IT SOCIETY', 'action' => 'Viewed application #2024-002', 'ip' => '192.168.1.102'],
    ['timestamp' => '2026-04-15 10:30:45', 'user' => 'IT SOCIETY', 'action' => 'Downloaded approved permit #08-0114', 'ip' => '192.168.1.100'],
    ['timestamp' => '2026-04-10 09:00:00', 'user' => 'IT SOCIETY', 'action' => 'Logged in to dashboard', 'ip' => '192.168.1.100'],
    ['timestamp' => '2026-04-08 13:20:15', 'user' => 'IT SOCIETY', 'action' => 'Submitted new activity permit application', 'ip' => '192.168.1.101'],
];

// Sample application data
$applications = [
    [
        'id' => '2024-001',
        'type' => 'Activity Permit',
        'title' => 'IT Society General Assembly',
        'date_submitted' => '2024-01-15',
        'status' => 'pending',
        'campus_type' => 'On-Campus',
        'date_requested' => '2024-01-20',
        'remarks' => 'Waiting for SOAU approval',
        'requirements_status' => 'not_submitted'
    ],
    [
        'id' => '2024-002',
        'type' => 'Activity Permit',
        'title' => 'Programming Competition',
        'date_submitted' => '2024-01-20',
        'status' => 'pending',
        'campus_type' => 'On-Campus',
        'date_requested' => '2024-01-28',
        'remarks' => 'Waiting for SOAU approval',
        'requirements_status' => 'not_submitted'
    ],
    [
        'id' => '2024-003',
        'type' => 'Activity Permit',
        'title' => 'Community Outreach Program',
        'date_submitted' => '2024-01-25',
        'status' => 'pending',
        'campus_type' => 'Off-Campus',
        'date_requested' => '2024-02-05',
        'remarks' => 'Additional requirements needed',
        'requirements_status' => 'not_submitted'
    ],
    [
        'id' => '2024-004',
        'type' => 'Activity Permit',
        'title' => 'Year-end Party',
        'date_submitted' => '2024-01-10',
        'status' => 'approved',
        'campus_type' => 'On-Campus',
        'date_requested' => '2024-01-15',
        'remarks' => 'Approved by SOAU',
        'requirements_status' => 'submitted'
    ]
];

// Sample approved activities that need accomplishment report submission
$completed_activities = [
    [
        'permit_id' => '08-0114',
        'organization' => 'IT SOCIETY',
        'activity_title' => 'CodeQuest: Debugging Challenge 2026',
        'type' => 'Seminar / Training',
        'start_date' => '2026-03-20',
        'end_date' => '2026-03-21',
        'venue' => 'ICT Hall',
        'approval_date' => '2026-03-10',
        'report_due' => '2026-03-28',
        'actual_submission' => 'Not Submitted',
        'report_status' => 'pending',
        'rating' => '-'
    ],
    [
        'permit_id' => '08-0117',
        'organization' => 'IT SOCIETY',
        'activity_title' => 'Leadership Summit: Empowering Voices',
        'type' => 'Meeting / Fellowship',
        'start_date' => '2026-05-12',
        'end_date' => '2026-05-14',
        'venue' => 'Multi-Purpose Hall',
        'approval_date' => '2026-04-15',
        'report_due' => '2026-05-21',
        'actual_submission' => 'Not Submitted',
        'report_status' => 'pending',
        'rating' => '-'
    ],
    [
        'permit_id' => '08-0123',
        'organization' => 'IT SOCIETY',
        'activity_title' => 'Marketing Bootcamp 2026',
        'type' => 'Seminar / Training',
        'start_date' => '2026-07-15',
        'end_date' => '2026-07-17',
        'venue' => 'Business Building',
        'approval_date' => '2026-06-28',
        'report_due' => '2026-07-24',
        'actual_submission' => '2026-07-22',
        'report_status' => 'submitted',
        'rating' => '88%'
    ]
];

// Sample submitted accomplishment reports for history
$submitted_reports = [
    [
        'permit_id' => '08-0105',
        'activity_title' => 'Hackathon 2025',
        'submission_date' => '2025-12-15',
        'status' => 'approved',
        'rating' => '92%'
    ],
    [
        'permit_id' => '08-0108',
        'activity_title' => 'Freshmen Orientation',
        'submission_date' => '2025-11-20',
        'status' => 'approved',
        'rating' => '87%'
    ]
];

// Universal Activity Data
$universal_activities = [
    [
        'permit_id' => '08-0114',
        'organization' => 'IT SOCIETY',
        'activity_title' => 'CodeQuest: Debugging Challenge 2026',
        'type' => 'Seminar / Training',
        'start_date' => '2026-03-20',
        'end_date' => '2026-03-21',
        'start_time' => '08:00 AM',
        'end_time' => '05:00 PM',
        'venue' => 'ICT Hall',
        'approval_date' => '2026-03-10',
        'report_due' => '2026-03-28',
        'actual_submission' => '2026-03-25',
        'rating' => '95%',
        'ap_points' => '+10',
        'ar_points' => '+5',
        'remarks' => 'High student engagement recorded.'
    ],
    [
        'permit_id' => '08-0117',
        'organization' => 'STUDENT COUNCIL',
        'activity_title' => 'Leadership Summit: Empowering Voices',
        'type' => 'Meeting / Fellowship',
        'start_date' => '2026-05-12',
        'end_date' => '2026-05-14',
        'start_time' => '09:00 AM',
        'end_time' => '04:00 PM',
        'venue' => 'Multi-Purpose Hall',
        'approval_date' => '2026-04-15',
        'report_due' => '2026-05-21',
        'actual_submission' => 'Pending',
        'rating' => '-',
        'ap_points' => '0',
        'ar_points' => '0',
        'remarks' => 'Venue confirmed.'
    ],
    [
        'permit_id' => '08-0120',
        'organization' => 'BSU Chorale',
        'activity_title' => 'Cultural Night: Voices in Harmony',
        'type' => 'Socialization',
        'start_date' => '2026-06-10',
        'end_date' => '2026-06-10',
        'start_time' => '06:00 PM',
        'end_time' => '09:00 PM',
        'venue' => 'University Auditorium',
        'approval_date' => '2026-05-20',
        'report_due' => '2026-06-17',
        'actual_submission' => 'Pending',
        'rating' => '-',
        'ap_points' => '0',
        'ar_points' => '0',
        'remarks' => 'Sound system approved.'
    ],
    [
        'permit_id' => '08-0123',
        'organization' => 'Junior Marketing Association',
        'activity_title' => 'Marketing Bootcamp 2026',
        'type' => 'Seminar / Training',
        'start_date' => '2026-07-15',
        'end_date' => '2026-07-17',
        'start_time' => '08:30 AM',
        'end_time' => '05:30 PM',
        'venue' => 'Business Building',
        'approval_date' => '2026-06-28',
        'report_due' => '2026-07-24',
        'actual_submission' => '2026-07-22',
        'rating' => '88%',
        'ap_points' => '+8',
        'ar_points' => '+4',
        'remarks' => 'Successful event with 150 participants.'
    ]
];

// Statistics
$total_applications = count($applications);
$pending_applications = count(array_filter($applications, fn($app) => $app['status'] === 'pending'));
$approved_applications = count(array_filter($applications, fn($app) => $app['status'] === 'approved'));
$rejected_applications = count(array_filter($applications, fn($app) => $app['status'] === 'rejected'));
$pending_reports = count(array_filter($completed_activities, fn($act) => $act['report_status'] === 'pending'));

// Get user info from session
$user_email = $_SESSION['user_email'] ?? 'it.society@bsu.edu.ph';
$user_name = 'IT SOCIETY';
$user_role = 'RSO Officer';
$current_year = date('Y');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organization Dashboard | BSU ORG-Track</title>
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
            --info: #3498db;
            --staff: #2d6a4f;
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
        ::-webkit-scrollbar-thumb { background: var(--bsu-green); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--bsu-dark); }

        /* Navbar */
        .main-navbar {
            background: linear-gradient(135deg, var(--bsu-dark) 0%, var(--bsu-green) 100%);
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
            color: var(--bsu-green) !important;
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
            background: linear-gradient(90deg, var(--bsu-mint) 0%, transparent 100%);
            color: var(--bsu-dark);
            font-weight: 600;
            border-left: 3px solid var(--bsu-green);
        }
        .vertical-tab.active i {
            color: var(--bsu-green);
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
            color: #d6eaf8;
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
        .section-title i { color: var(--bsu-green); font-size: 1.3rem; }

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

        .stat-card.total {
            border-left: 4px solid #3498db;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        }

        .stat-card.pending {
            border-left: 4px solid #f39c12;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        }

        .stat-card.approved {
            border-left: 4px solid #27ae60;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        }

        .stat-card.reports {
            border-left: 4px solid #e74c3c;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        }

        .stat-value {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .stat-card.total .stat-value {
            color: #3498db;
        }

        .stat-card.pending .stat-value {
            color: #f39c12;
        }

        .stat-card.approved .stat-value {
            color: #27ae60;
        }

        .stat-card.reports .stat-value {
            color: #e74c3c;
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

        .data-table tr:hover { background: var(--bsu-mint); transition: background 0.2s; }

        .status-badge {
            display: inline-flex;
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 0.65rem;
            font-weight: 700;
        }
        .status-pending { background: #fed7aa; color: var(--pending); }
        .status-approved { background: #d1fae5; color: var(--approved); }
        .status-rejected { background: #fee2e2; color: var(--rejected); }
        .status-info { background: #d1ecf1; color: var(--info); }

        .requirements-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.65rem;
            font-weight: 600;
        }
        .requirements-submitted {
            background: #d1fae5;
            color: var(--approved);
        }
        .requirements-not-submitted {
            background: #fed7aa;
            color: var(--pending);
        }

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
        .btn-view { background: var(--staff); color: white; }
        .btn-edit { background: var(--pending); color: white; }
        .btn-primary {
            background: var(--bsu-green);
            color: white;
            padding: 12px 28px;
            border: none;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-primary:hover {
            background: var(--bsu-dark);
            transform: translateY(-2px);
        }
        .btn-requirements, .btn-report {
            background: #3498db;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 8px;
            font-size: 0.7rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-requirements:hover, .btn-report:hover {
            background: #2980b9;
            transform: translateY(-1px);
        }

        .alert {
            padding: 12px 18px;
            border-radius: 14px;
            margin-bottom: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        .alert-success { background: #d1fae5; color: #065f46; border-left: 4px solid var(--approved); }
        .alert-error { background: #fee2e2; color: #991b1b; border-left: 4px solid var(--rejected); }
        .alert-info { background: var(--bsu-mint); color: var(--bsu-dark); border-left: 4px solid var(--bsu-green); }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(4px);
            z-index: 2000;
            justify-content: center;
            align-items: center;
        }
        .modal.active { display: flex; }
        .modal-content {
            background: white;
            border-radius: 24px;
            max-width: 650px;
            width: 90%;
            max-height: 85vh;
            overflow-y: auto;
            box-shadow: var(--shadow-xl);
            animation: fadeInUp 0.3s ease;
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 24px;
            border-bottom: 2px solid var(--bsu-mint);
            background: var(--bsu-dark);
            color: white;
            border-radius: 24px 24px 0 0;
        }
        .close-modal {
            background: none;
            border: none;
            font-size: 1.6rem;
            cursor: pointer;
            color: white;
            transition: all 0.2s;
        }
        .close-modal:hover { color: var(--rejected); transform: rotate(90deg); }
        .modal-body { padding: 24px; }
        .modal-footer {
            padding: 20px 24px;
            border-top: 1px solid var(--border-color);
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            background: #f8f9fa;
        }

        .file-upload-list { list-style: none; padding: 0; }
        .file-upload-list li {
            padding: 15px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        .file-upload-list li:last-child { border-bottom: none; }
        .file-label {
            font-weight: 600;
            color: var(--text-dark);
            min-width: 180px;
        }
        .file-input {
            flex: 1;
            padding: 8px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 0.8rem;
        }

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
            border-color: var(--bsu-green);
            box-shadow: 0 0 0 3px rgba(45,106,79,0.1);
        }
        .password-strength { margin-top: 8px; font-size: 0.75rem; }
        .strength-weak { color: var(--rejected); }
        .strength-medium { color: var(--pending); }
        .strength-strong { color: var(--approved); }

        /* Universal Activity Table */
        .universal-table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-radius: 16px;
        }
        .universal-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }
        .universal-table th {
            background: #f8f9fa;
            padding: 14px 12px;
            font-size: 0.7rem;
            text-transform: uppercase;
            font-weight: 700;
            border-bottom: 2px solid var(--bsu-mint);
            text-align: left;
            color: var(--bsu-dark);
        }
        .universal-table td {
            padding: 12px;
            border-bottom: 1px solid #f0f0f0;
            background: white;
            font-size: 0.8rem;
        }
        .universal-table tr:hover td { background-color: #f9fbf9; }
        .col-org { font-weight: 700; color: var(--bsu-green); }
        .col-title { font-weight: 600; }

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
            border-color: var(--staff);
            box-shadow: 0 0 0 3px rgba(45,106,79,0.1);
        }
        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 20px;
        }

        .log-filter input {
            padding: 8px 14px;
            border: 2px solid var(--border-color);
            border-radius: 40px;
            flex: 1;
            min-width: 180px;
        }
        .view-link {
            color: var(--bsu-green);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.8rem;
        }
        .view-link:hover { text-decoration: underline; }

        .empty-state {
            text-align: center;
            padding: 60px;
            color: var(--text-muted);
        }
        .empty-state-icon { font-size: 4rem; margin-bottom: 16px; }

        @media (max-width: 900px) {
            .dashboard-layout { flex-direction: column; padding: 10px; margin-top: 80px; }
            .vertical-tabs { width: 100%; position: static; display: flex; flex-wrap: wrap; gap: 6px; padding: 12px; border-radius: 40px; }
            .vertical-tab { width: auto; border-left: none; border-radius: 40px; padding: 8px 18px; }
            .vertical-tab.active { border-left: none; background: var(--bsu-green); color: white; }
            .vertical-tab.active i { color: white; }
            .info-grid { grid-template-columns: 1fr; gap: 16px; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
            .table-header { flex-direction: column; align-items: flex-start; }
            .search-bar { max-width: 100%; }
            .welcome-header { padding: 20px; }
            .welcome-text h2 { font-size: 1.3rem; }
        }
    </style>
</head>
<body>

<?php 
    if(file_exists("navbar_rso.php")) { 
        include "navbar_rso.php"; 
    } else {
        // Fallback navbar if file doesn't exist
        echo '<div class="main-navbar">
            <div class="nav-brand"><a href="dashboard_rso.php"><i class="fas fa-leaf"></i> BSU ORG-Track</a></div>
        </div>';
    }
?>

<div class="dashboard-layout">
    <!-- Vertical Sidebar Tabs -->
    <div class="vertical-tabs">
        <button class="vertical-tab active" onclick="switchTab('dashboard')">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </button>
        <button class="vertical-tab" onclick="switchTab('profile')">
            <i class="fas fa-building"></i> Organization Profile
        </button>
        <button class="vertical-tab" onclick="switchTab('password')">
            <i class="fas fa-lock"></i> Security
        </button>
        <button class="vertical-tab" onclick="switchTab('applications')">
            <i class="fas fa-paper-plane"></i> Activity Permits
        </button>
        <button class="vertical-tab" onclick="switchTab('accomplishment')">
            <i class="fas fa-file-alt"></i> Accomplishment Reports
        </button>
        <button class="vertical-tab" onclick="switchTab('activities')">
            <i class="fas fa-chart-line"></i> Activity Viewing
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
                    <h2><i class="fas fa-clipboard-list"></i> Welcome, <?php echo htmlspecialchars($user_name); ?>!</h2>
                    <p>Organization Dashboard - Manage activity permits, submit accomplishment reports, and track your activities</p>
                    <span class="role-badge"><i class="fas fa-user-shield"></i> <?php echo htmlspecialchars($user_role); ?></span>
                </div>
                <div>
                    <i class="fas fa-leaf" style="color: white; font-size: 42px; opacity: 0.3;"></i>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card total" onclick="switchTab('applications')">
                    <div class="stat-value"><?php echo $total_applications; ?></div>
                    <div class="stat-label"><i class="fas fa-clipboard-list"></i> Total Applications</div>
                </div>
                <div class="stat-card pending" onclick="switchTab('applications')">
                    <div class="stat-value"><?php echo $pending_applications; ?></div>
                    <div class="stat-label"><i class="fas fa-clock"></i> Pending Review</div>
                </div>
                <div class="stat-card approved" onclick="switchTab('applications')">
                    <div class="stat-value"><?php echo $approved_applications; ?></div>
                    <div class="stat-label"><i class="fas fa-check-circle"></i> Approved Permits</div>
                </div>
                <div class="stat-card reports" onclick="switchTab('accomplishment')">
                    <div class="stat-value"><?php echo $pending_reports; ?></div>
                    <div class="stat-label"><i class="fas fa-file-alt"></i> Pending Reports</div>
                </div>
            </div>
        </div>

        <!-- TAB 1: Organization Profile -->
        <div id="profile" class="tab-content">
            <div class="info-card">
                <h3 class="section-title">
                    <i class="fas fa-building"></i> Organization Profile
                </h3>
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">Organization Name</span>
                        <span class="info-value"><?php echo htmlspecialchars($user_name); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Email Address</span>
                        <span class="info-value"><?php echo htmlspecialchars($user_email); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Organization Type</span>
                        <span class="info-value"><i class="fas fa-trophy"></i> Recognized Student Organization (RSO)</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Status</span>
                        <span class="info-value"><span class="status-badge status-approved"><i class="fas fa-circle"></i> Active</span></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Date Registered</span>
                        <span class="info-value">January 15, <?php echo $current_year - 1; ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Member Count</span>
                        <span class="info-value"><i class="fas fa-users"></i> 42 Active Members</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Faculty Adviser</span>
                        <span class="info-value"><i class="fas fa-chalkboard-user"></i> Prof. Maria Theresa Santos, Ph.D.</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Contact Number</span>
                        <span class="info-value"><i class="fas fa-phone"></i> +63 912 3456 789</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 2: Change Password -->
        <div id="password" class="tab-content">
            <div class="info-card">
                <h3 class="section-title">
                    <i class="fas fa-key"></i> Change Password
                </h3>
                
                <?php if ($password_change_success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> Password changed successfully! Your new password has been saved.
                    </div>
                <?php endif; ?>
                
                <?php if ($password_change_error): ?>
                    <div class="alert alert-error">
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
                    <button type="submit" name="change_password" class="btn-primary"><i class="fas fa-save"></i> Update Password</button>
                </form>
                
                <div class="alert alert-info" style="margin-top: 24px;">
                    <i class="fas fa-info-circle"></i> <strong>Note:</strong> Password change is simulated for demonstration purposes.
                </div>
            </div>
        </div>

        <!-- TAB 3: Activity Permit Applications -->
        <div id="applications" class="tab-content">
            <div class="info-card">
                <h3 class="section-title">
                    <i class="fas fa-paper-plane"></i> Activity Permit Applications
                </h3>
                
                <?php if ($upload_message): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?php echo $upload_message; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (count($applications) > 0): ?>
                    <div class="table-card" style="margin-bottom: 0;">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Activity Title</th>
                                    <th>Date Requested</th>
                                    <th>Campus Type</th>
                                    <th>Status</th>
                                    <th>Requirements</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($applications as $app): ?>
                                    <tr>
                                        <td><strong><?php echo $app['id']; ?></strong></td>
                                        <td><?php echo htmlspecialchars($app['title']); ?></td>
                                        <td><?php echo date('M d, Y', strtotime($app['date_requested'])); ?></td>
                                        <td><?php echo $app['campus_type']; ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo $app['status']; ?>">
                                                <?php echo ucfirst($app['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="requirements-badge requirements-<?php echo $app['requirements_status'] == 'submitted' ? 'submitted' : 'not-submitted'; ?>">
                                                <?php if ($app['requirements_status'] == 'submitted'): ?>
                                                    <i class="fas fa-check"></i> Submitted
                                                <?php else: ?>
                                                    <i class="fas fa-exclamation-triangle"></i> Pending
                                                <?php endif; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                                <a href="#" class="view-link" onclick="viewApplication('<?php echo $app['id']; ?>')"><i class="fas fa-eye"></i> View</a>
                                                <?php if ($app['status'] === 'pending' && $app['requirements_status'] !== 'submitted'): ?>
                                                    <button class="btn-requirements" onclick="openRequirementsModal('<?php echo $app['id']; ?>', '<?php echo htmlspecialchars($app['title']); ?>')">
                                                        <i class="fas fa-upload"></i> Submit Reqs
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-state-icon">📭</div>
                        <p>No applications found</p>
                    </div>
                <?php endif; ?>
                
                <div style="margin-top: 28px; text-align: center;">
                    <button class="btn-primary" onclick="newApplication()">
                        <i class="fas fa-plus"></i> New Application 
                    </button>
                </div>
            </div>
        </div>

        <!-- TAB 4: Accomplishment Reports Submission -->
        <div id="accomplishment" class="tab-content">
            <?php if ($accomplishment_message): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $accomplishment_message; ?>
                </div>
            <?php endif; ?>
            
            <!-- Pending Reports Submission Section -->
            <div class="info-card">
                <h3 class="section-title">
                    <i class="fas fa-clock"></i> Pending Accomplishment Reports
                </h3>
                
                <?php
                $pending_reports_list = array_filter($completed_activities, fn($act) => $act['report_status'] === 'pending');
                if (count($pending_reports_list) > 0):
                ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Permit ID</th>
                                <th>Activity Title</th>
                                <th>Type</th>
                                <th>Start Date</th>
                                <th>Venue</th>
                                <th>Report Due</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pending_reports_list as $activity): ?>
                                <tr>
                                    <td><strong><?php echo $activity['permit_id']; ?></strong></td>
                                    <td><?php echo htmlspecialchars($activity['activity_title']); ?></td>
                                    <td><?php echo $activity['type']; ?></td>
                                    <td><?php echo date('M d, Y', strtotime($activity['start_date'])); ?></td>
                                    <td><?php echo $activity['venue']; ?></td>
                                    <td><?php echo date('M d, Y', strtotime($activity['report_due'])); ?></td>
                                    <td>
                                        <span class="requirements-badge requirements-not-submitted">
                                            <i class="fas fa-hourglass-half"></i> Not Submitted
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn-report" onclick="openAccomplishmentModal('<?php echo $activity['permit_id']; ?>', '<?php echo htmlspecialchars($activity['activity_title']); ?>')">
                                            <i class="fas fa-upload"></i> Submit Report
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-state-icon">📋</div>
                        <p>No pending accomplishment reports</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Submitted Reports History Section -->
            <div class="info-card">
                <h3 class="section-title">
                    <i class="fas fa-history"></i> Submitted Reports History
                </h3>
                
                <?php if (count($submitted_reports) > 0): ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Permit ID</th>
                                <th>Activity Title</th>
                                <th>Submission Date</th>
                                <th>Rating</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($submitted_reports as $report): ?>
                                <tr>
                                    <td><strong><?php echo $report['permit_id']; ?></strong></td>
                                    <td><?php echo htmlspecialchars($report['activity_title']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($report['submission_date'])); ?></td>
                                    <td><strong><?php echo $report['rating']; ?></strong></td>
                                    <td>
                                        <span class="requirements-badge requirements-submitted">
                                            <i class="fas fa-check-circle"></i> <?php echo ucfirst($report['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="#" class="view-link" onclick="viewSubmittedReport('<?php echo $report['permit_id']; ?>')">
                                            <i class="fas fa-file-pdf"></i> View Report
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-state-icon">📭</div>
                        <p>No submitted reports yet</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- TAB 5: Universal Activity Viewing -->
        <div id="activities" class="tab-content">
            <div class="info-card">
                <h3 class="section-title">
                    <i class="fas fa-chart-line"></i> Organization Activity List
                </h3>
                
                <div class="table-header">
                    <div style="font-size: 0.85rem; color: var(--text-muted);">
                        <i class="fas fa-database"></i> Showing all approved activities and permits
                    </div>
                    <input type="text" id="activitySearch" class="search-bar" placeholder="🔍 Search activities..." onkeyup="filterActivities()">
                </div>

                <div class="universal-table-wrapper">
                    <table class="universal-table" id="activityTable">
                        <thead>
                            <tr>
                                <th>Permit ID</th>
                                <th class="col-org">Organization</th>
                                <th class="col-title">Activity Title</th>
                                <th>Type</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Venue</th>
                                <th>Rating %</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($universal_activities as $activity): ?>
                            <tr>
                                <td><?php echo $activity['permit_id']; ?></td>
                                <td class="col-org"><?php echo $activity['organization']; ?></td>
                                <td class="col-title"><?php echo $activity['activity_title']; ?></td>
                                <td><?php echo $activity['type']; ?></td>
                                <td><?php echo date('M d, Y', strtotime($activity['start_date'])); ?></td>
                                <td><?php echo date('M d, Y', strtotime($activity['end_date'])); ?></td>
                                <td><?php echo $activity['venue']; ?></td>
                                <td><?php echo $activity['rating']; ?></td>
                                <td><?php echo $activity['remarks']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="alert alert-info" style="margin-top: 20px;">
                    <i class="fas fa-info-circle"></i> This list shows all approved activities and permits across all recognized student organizations.
                </div>
            </div>
        </div>

        <!-- TAB 6: Audit Logs -->
        <div id="audit_logs" class="tab-content">
            <div class="info-card">
                <h3 class="section-title">
                    <i class="fas fa-history"></i> Organization Action Audit Logs
                </h3>
                <p style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 14px;">
                    <i class="fas fa-info-circle"></i> Track all organization actions including submissions, password changes, and more
                </p>
               <div class="log-filter" style="display: flex; gap: 12px; align-items: center;">
    <input type="text" id="auditSearch" class="search-bar" placeholder="Search by action, user, or IP..." onkeyup="filterAuditLogs()">
    <button class="btn-sm btn-view" onclick="exportAuditLogs()"><i class="fas fa-download"></i> Export CSV</button>
</div>
                
                <div style="overflow-x: auto;">
                    <table class="data-table" id="auditLogsTable">
                        <thead>
                            <tr><th>Timestamp</th><th>User</th><th>Action Performed</th><th>IP Address</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($org_audit_logs as $log): ?>
                            <tr>
                                <td><?php echo $log['timestamp']; ?></td>
                                <td><?php echo $log['user']; ?></td>
                                <td><?php echo htmlspecialchars($log['action']); ?></td>                               <td><?php echo $log['ip']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="alert alert-info" style="margin-top: 20px;">
                    <i class="fas fa-info-circle"></i> Audit logs track all actions performed by your organization account for security and transparency.
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Requirements Upload Modal -->
<div id="requirementsModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-upload"></i> Submit Activity Permit Requirements</h3>
            <button class="close-modal" onclick="closeRequirementsModal()">&times;</button>
        </div>
        <form method="POST" enctype="multipart/form-data" id="requirementsForm">
            <input type="hidden" name="application_id" id="modal_application_id">
            <div class="modal-body">
                <p style="margin-bottom: 15px; color: var(--text-muted);">
                    <strong>Application ID: <span id="modal_app_id_display"></span></strong><br>
                    Activity: <strong><span id="modal_activity_title"></span></strong>
                </p>
                
                <ul class="file-upload-list">
                    <li>
                        <span class="file-label"><i class="fas fa-file-alt"></i> Activity Proposal</span>
                        <input type="file" name="proposal" class="file-input" accept=".pdf,.doc,.docx" required>
                    </li>
                    <li>
                        <span class="file-label"><i class="fas fa-chart-line"></i> Budget Proposal</span>
                        <input type="file" name="budget" class="file-input" accept=".pdf,.doc,.docx" required>
                    </li>
                    <li>
                        <span class="file-label"><i class="fas fa-shield-alt"></i> Safety Plan</span>
                        <input type="file" name="safety_plan" class="file-input" accept=".pdf" required>
                    </li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-requirements" style="background: #95a5a6;" onclick="closeRequirementsModal()">Cancel</button>
                <button type="submit" name="submit_requirements" class="btn-requirements" style="background: var(--bsu-green);">Submit Requirements</button>
            </div>
        </form>
    </div>
</div>

<!-- Accomplishment Report Modal -->
<div id="accomplishmentModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-file-alt"></i> Submit Accomplishment Report</h3>
            <button class="close-modal" onclick="closeAccomplishmentModal()">&times;</button>
        </div>
        <form method="POST" enctype="multipart/form-data" id="accomplishmentForm">
            <input type="hidden" name="permit_id" id="modal_permit_id">
            <input type="hidden" name="activity_title" id="modal_activity_title_accomplishment">
            <div class="modal-body">
                <p style="margin-bottom: 20px; color: var(--text-muted);">
                    <strong>Permit ID: <span id="modal_permit_id_display"></span></strong><br>
                    Activity: <strong><span id="modal_activity_title_display"></span></strong>
                </p>
                
                <ul class="file-upload-list">
                    <li>
                        <span class="file-label"><i class="fas fa-file-pdf"></i> Accomplishment Report (.pdf)</span>
                        <input type="file" name="accomplishment_report" class="file-input" accept=".pdf" required>
                    </li>
                    <li>
                        <span class="file-label"><i class="fas fa-chart-bar"></i> Evaluation Report (.pdf)</span>
                        <input type="file" name="evaluation_report" class="file-input" accept=".pdf" required>
                    </li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-requirements" style="background: #95a5a6;" onclick="closeAccomplishmentModal()">Cancel</button>
                <button type="submit" name="submit_accomplishment" class="btn-requirements" style="background: var(--bsu-green);">Submit Report</button>
            </div>
        </form>
    </div>
</div>

<script>
    let currentRejectType = null;
    let currentRejectId = null;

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
    
    function filterActivities() {
        const input = document.getElementById("activitySearch");
        if (!input) return;
        const filter = input.value.toLowerCase();
        const table = document.getElementById("activityTable");
        if (!table) return;
        const tr = table.getElementsByTagName("tr");
        
        for (let i = 1; i < tr.length; i++) {
            const td = tr[i].getElementsByTagName("td");
            let found = false;
            for (let j = 0; j < td.length; j++) {
                if (td[j]) {
                    const textValue = td[j].textContent || td[j].innerText;
                    if (textValue.toLowerCase().indexOf(filter) > -1) {
                        found = true;
                        break;
                    }
                }
            }
            tr[i].style.display = found ? "" : "none";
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
        a.download = 'org_audit_logs_' + new Date().toISOString().slice(0,19) + '.csv';
        a.click();
        URL.revokeObjectURL(url);
    }
    
    function viewApplication(appId) {
        alert(`Viewing application #${appId}\n\nIn production, this would show the full application details.`);
    }
    
    function newApplication() {
        
        window.location.href = 'registration.php';
    }
    
    function openRequirementsModal(appId, appTitle) {
        document.getElementById('modal_application_id').value = appId;
        document.getElementById('modal_app_id_display').innerText = appId;
        document.getElementById('modal_activity_title').innerText = appTitle;
        document.getElementById('requirementsModal').classList.add('active');
    }
    
    function closeRequirementsModal() {
        document.getElementById('requirementsModal').classList.remove('active');
        document.getElementById('requirementsForm').reset();
    }
    
    function openAccomplishmentModal(permitId, activityTitle) {
        document.getElementById('modal_permit_id').value = permitId;
        document.getElementById('modal_activity_title_accomplishment').value = activityTitle;
        document.getElementById('modal_permit_id_display').innerText = permitId;
        document.getElementById('modal_activity_title_display').innerText = activityTitle;
        document.getElementById('accomplishmentModal').classList.add('active');
    }
    
    function closeAccomplishmentModal() {
        document.getElementById('accomplishmentModal').classList.remove('active');
        document.getElementById('accomplishmentForm').reset();
    }
    
    function viewSubmittedReport(permitId) {
        alert(`Viewing submitted report for Permit #${permitId}\n\nIn production, this would download or display the PDF file.`);
    }
    
    document.getElementById('requirementsForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const appId = document.getElementById('modal_application_id').value;
        alert(`✅ Requirements for application ${appId} have been submitted successfully!`);
        closeRequirementsModal();
        location.reload();
    });
    
    document.getElementById('accomplishmentForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const permitId = document.getElementById('modal_permit_id').value;
        alert(`✅ Accomplishment report for #${permitId} has been submitted successfully!`);
        closeAccomplishmentModal();
        location.reload();
    });
    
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
    
    // Close modals when clicking outside
    window.onclick = function(event) {
        const requirementsModal = document.getElementById('requirementsModal');
        const accomplishmentModal = document.getElementById('accomplishmentModal');
        if (event.target === requirementsModal) {
            closeRequirementsModal();
        }
        if (event.target === accomplishmentModal) {
            closeAccomplishmentModal();
        }
    }
</script>

</body>
</html>