<?php
// Handle organization approval/rejection
$org_action_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['org_action'])) {
    $org_id = $_POST['org_id'] ?? '';
    $action = $_POST['action_type'] ?? '';
    $status = $_POST['status_type'] ?? '';
    $remarks = $_POST['remarks'] ?? '';
    
    if ($action === 'approve') {
        $org_action_message = "Organization #$org_id has been approved as $status!";
        logStaffAction("Approved organization $org_id as $status");
    } elseif ($action === 'reject') {
        $org_action_message = "Organization #$org_id has been rejected. Reason: $remarks";
        logStaffAction("Rejected organization $org_id. Reason: $remarks");
    } elseif ($action === 'update_status') {
        $org_action_message = "Organization #$org_id status updated to $status!";
        logStaffAction("Updated organization $org_id status to $status");
    }
}

// Handle permit approval/rejection
$permit_action_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['permit_action'])) {
    $permit_id = $_POST['permit_id'] ?? '';
    $action = $_POST['action_type'] ?? '';
    $remarks = $_POST['remarks'] ?? '';
    
    if ($action === 'approve') {
        $permit_action_message = "Permit #$permit_id has been approved!";
        logStaffAction("Approved permit $permit_id");
    } elseif ($action === 'reject') {
        $permit_action_message = "Permit #$permit_id has been rejected. Reason: $remarks";
        logStaffAction("Rejected permit $permit_id. Reason: $remarks");
    }
}

// Handle report generation
$selected_type = $_POST['report_type'] ?? '';
$report_result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate_report'])) {
    $selected_type = $_POST['report_type'] ?? '';
    $report_result = [
        'type' => $selected_type,
        'count' => rand(5, 25),
        'percentage' => rand(10, 90)
    ];
    logStaffAction("Generated report for activity type: $selected_type");
}

// Function to log staff actions
function logStaffAction($actionDetails) {
    $logFile = 'staff_audit_log.txt';
    $timestamp = date('Y-m-d H:i:s');
    $userName = $_SESSION['user_name'] ?? 'Unknown Staff';
    $logEntry = "[$timestamp] $userName - $actionDetails" . PHP_EOL;
    file_put_contents($logFile, $logEntry, FILE_APPEND);
}

// Sample pending organizations (for approval)
$pending_orgs = [
    [
        'id' => 'RSO-001',
        'name' => 'Robotics Club',
        'email' => 'robotics@bsu.edu.ph',
        'adviser' => 'Engr. Mike Santos',
        'date_applied' => '2024-01-10',
        'type' => 'new',
        'status' => 'pending',
        'files' => [
            'letter' => 'letter_robotics.pdf',
            'application_form' => 'form_robotics.pdf',
            'description' => 'description_robotics.pdf',
            'id_cards' => 'ids_robotics.pdf',
            'action_plan' => 'plan_robotics.pdf',
            'members_list' => 'members_robotics.pdf',
            'constitution' => 'constitution_robotics.pdf',
            'sec_reg' => 'sec_robotics.pdf'
        ]
    ],
    [
        'id' => 'RSO-002',
        'name' => 'Debate Society',
        'email' => 'debate@bsu.edu.ph',
        'adviser' => 'Atty. Anna Reyes',
        'date_applied' => '2024-01-12',
        'type' => 'existing',
        'status' => 'pending',
        'files' => [
            'letter' => 'letter_debate.pdf',
            'application_form' => 'form_debate.pdf',
            'id_cards' => 'ids_debate.pdf',
            'action_plan' => 'plan_debate.pdf',
            'members_list' => 'members_debate.pdf',
            'constitution' => 'constitution_debate.pdf'
        ]
    ]
];

// Sample approved organizations with different statuses
$approved_orgs = [
    [
        'id' => 'RSO-003',
        'name' => 'IT SOCIETY',
        'email' => 'it.society@bsu.edu.ph',
        'adviser' => 'Prof. Jose Rizal',
        'date_approved' => '2023-06-15',
        'registration_status' => 'full',
        'members' => '42',
        'status_badge' => 'Full RSO Status',
        'badge_color' => 'approved'
    ],
    [
        'id' => 'RSO-004',
        'name' => 'STUDENT COUNCIL',
        'email' => 'student.council@bsu.edu.ph',
        'adviser' => 'Prof. Maria Santos',
        'date_approved' => '2023-08-20',
        'registration_status' => 'full',
        'members' => '35',
        'status_badge' => 'Full RSO Status',
        'badge_color' => 'approved'
    ],
    [
        'id' => 'RSO-005',
        'name' => 'Junior Marketing Association',
        'email' => 'jma@bsu.edu.ph',
        'adviser' => 'Prof. Ana Lopez',
        'date_approved' => '2024-01-15',
        'registration_status' => 'partial',
        'members' => '28',
        'status_badge' => 'Partial RSO Status',
        'badge_color' => 'pending'
    ],
    [
        'id' => 'RSO-006',
        'name' => 'BSU Chorale',
        'email' => 'chorale@bsu.edu.ph',
        'adviser' => 'Prof. Ricardo Cruz',
        'date_approved' => '2024-02-01',
        'registration_status' => 'new',
        'members' => '20',
        'status_badge' => 'New RSO Status',
        'badge_color' => 'info'
    ],
    [
        'id' => 'RSO-007',
        'name' => 'Dance Troupe',
        'email' => 'dance@bsu.edu.ph',
        'adviser' => 'Prof. Maria Clara',
        'date_approved' => '2024-02-10',
        'registration_status' => 'partial',
        'members' => '25',
        'status_badge' => 'Partial RSO Status',
        'badge_color' => 'pending'
    ]
];

// Sample pending activity permits
$pending_permits = [
    [
        'id' => 'AP-2024-001',
        'organization' => 'IT SOCIETY',
        'activity_title' => 'Hackathon 2024',
        'type' => 'Contest/Competition',
        'start_date' => '2024-02-15',
        'end_date' => '2024-02-16',
        'start_time' => '08:00 AM',
        'end_time' => '06:00 PM',
        'venue' => 'ICT Building',
        'date_submitted' => '2024-01-20',
        'files' => [
            'activity design' => 'design.pdf',
            'program papers' => 'program_papers.pdf',
            'DSWD_permit' => 'DSWD_permit.pdf',
            'Solicitation Permit' => 'soli_permit.pdf',
            'Risk Assesment' => 'risk_assess.pdf'
        ]
    ],
    [
        'id' => 'AP-2024-002',
        'organization' => 'STUDENT COUNCIL',
        'activity_title' => 'Leadership Summit',
        'type' => 'Seminar/Training/Forum',
        'start_date' => '2024-02-20',
        'end_date' => '2024-02-22',
        'start_time' => '09:00 AM',
        'end_time' => '05:00 PM',
        'venue' => 'University Auditorium',
        'date_submitted' => '2024-01-18',
        'files' => [
            'activity design' => 'design.pdf',
            'program papers' => 'program_papers.pdf',
            'DSWD_permit' => 'DSWD_permit.pdf',
            'Solicitation Permit' => 'soli_permit.pdf',
            'Risk Assesment' => 'risk_assess.pdf'
        ]
    ]
];

// Sample approved permits
$approved_permits = [
    [
        'permit_id' => '08-0114',
        'organization' => 'IT SOCIETY',
        'activity_title' => 'CodeQuest: Debugging Challenge 2026',
        'type' => 'Seminar/Training/Forum',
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
        'remarks' => 'High student engagement recorded.',
        'accomplishment_report' => 'accomplishment_it.pdf',
        'evaluation_report' => 'evaluation_it.pdf'
    ],
    [
        'permit_id' => '08-0117',
        'organization' => 'STUDENT COUNCIL',
        'activity_title' => 'Leadership Summit',
        'type' => 'Meeting/Fellowship',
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
        'remarks' => 'Venue confirmed.',
        'accomplishment_report' => null,
        'evaluation_report' => null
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
        'remarks' => 'Sound system approved.',
        'accomplishment_report' => null,
        'evaluation_report' => null
    ],
    [
        'permit_id' => '08-0123',
        'organization' => 'Junior Marketing Association',
        'activity_title' => 'Marketing Bootcamp 2026',
        'type' => 'Seminar/Training/Forum',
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
        'remarks' => 'Successful event with 150 participants.',
        'accomplishment_report' => 'accomplishment_jma.pdf',
        'evaluation_report' => 'evaluation_jma.pdf'
    ]
];

// Sample reports for evaluation
$pending_evaluations = [
    [
        'permit_id' => '08-0114',
        'organization' => 'IT SOCIETY',
        'activity_title' => 'CodeQuest: Debugging Challenge 2026',
        'type' => 'Seminar/Training/Forum',
        'accomplishment_report' => 'accomplishment_it.pdf',
        'evaluation_report' => 'evaluation_it.pdf',
        'rating' => '95%',
        'status' => 'pending_review'
    ],
    [
        'permit_id' => '08-0115',
        'organization' => 'DEVCOM SOCIETY',
        'activity_title' => 'Social: Debate Challenge 2026',
        'type' => 'Seminar/Training/Forum',
        'accomplishment_report' => 'accomplishment_it.pdf',
        'evaluation_report' => 'evaluation_it.pdf',
        'rating' => '95%',
        'status' => 'pending_review'
    ]
];

// Sample audit logs (would normally come from database)
$audit_logs = [
    ['timestamp' => '2026-04-28 09:15:23', 'user' => 'SOAU Staff', 'action' => 'Approved organization RSO-003 as full', 'ip' => '192.168.1.100'],
    ['timestamp' => '2026-04-28 10:30:45', 'user' => 'SOAU Staff', 'action' => 'Approved permit AP-2024-001', 'ip' => '192.168.1.100'],
    ['timestamp' => '2026-04-27 14:20:10', 'user' => 'SOAU Staff', 'action' => 'Rejected organization RSO-005. Reason: Incomplete documents', 'ip' => '192.168.1.101'],
    ['timestamp' => '2026-04-27 11:05:33', 'user' => 'SOAU Staff', 'action' => 'Generated report for activity type: Seminar/Training/Forum', 'ip' => '192.168.1.100'],
    ['timestamp' => '2026-04-26 16:45:22', 'user' => 'SOAU Staff', 'action' => 'Updated organization RSO-007 status to partial', 'ip' => '192.168.1.102'],
];

// Sample system logs
$system_logs = [
    ['timestamp' => '2026-04-28 08:00:01', 'event' => 'System started', 'status' => 'Success'],
    ['timestamp' => '2026-04-28 09:15:30', 'event' => 'Staff login: SOAU Staff', 'status' => 'Success'],
    ['timestamp' => '2026-04-28 10:30:50', 'event' => 'Database backup completed', 'status' => 'Success'],
    ['timestamp' => '2026-04-28 12:00:15', 'event' => 'Session timeout check', 'status' => 'Info'],
    ['timestamp' => '2026-04-27 17:30:00', 'event' => 'System shutdown', 'status' => 'Warning'],
];

// Get user info from session
$user_email = $_SESSION['user_email'] ?? 'staff@bsu.edu.ph';
$user_name = $_SESSION['user_name'] ?? 'SOAU Staff';
$current_year = date('Y');

// Calculate statistics from data arrays
$total_applications = count($pending_orgs) + count($approved_orgs);
$pending_applications = count($pending_orgs);
$approved_applications = count($approved_orgs);
$pending_reports = count($pending_evaluations);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOAU Staff Dashboard | BSU ORG-Track</title>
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
        /* Dashboard Layout - Vertical Sidebar */
.dashboard-layout {
    display: flex;
    max-width: 1600px;
    margin: 10px auto 0;  /* Fixed margin, not dependent on content */
    padding: 0 00px 0px 0px;
    gap: 28px;
    min-height: calc(100vh - 90px);  /* Ensures consistent height */
}

/* Vertical Sidebar Tabs */
.vertical-tabs {
    width: 280px;
    flex-shrink: 0;
    background: white;
    border-radius:  1px 24px;
    border: 1px solid var(--border-color);
    overflow: hidden;
    box-shadow: var(--shadow-sm);
    height: fit-content;
    position: sticky;
    top: 90px;  /* Fixed position from top of viewport */
    align-self: flex-start;  /* Prevents stretching */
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
        .tab-content.active { display: block; }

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
        .status-full { background: #d1fae5; color: var(--approved); }
        .status-partial { background: #fed7aa; color: var(--pending); }
        .status-new { background: #d1ecf1; color: var(--info); }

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
        .btn-update { background: var(--info); color: white; }
        .btn-outline { background: transparent; border: 1px solid var(--border-color); color: var(--text-muted); }

        .alert {
            padding: 12px 18px;
            border-radius: 14px;
            margin-bottom: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        .alert-success { background: #d1fae5; color: #065f46; border-left: 4px solid var(--approved); }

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
            max-width: 550px;
            width: 90%;
            padding: 24px;
            box-shadow: var(--shadow-xl);
            animation: fadeInUp 0.3s ease;
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
            padding-bottom: 12px;
            border-bottom: 2px solid var(--bsu-mint);
        }
        .close-modal {
            background: none;
            border: none;
            font-size: 1.6rem;
            cursor: pointer;
            color: var(--text-muted);
            transition: all 0.2s;
        }
        .close-modal:hover { color: var(--rejected); transform: rotate(90deg); }
        .remarks-textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid var(--border-color);
            border-radius: 14px;
            font-family: inherit;
            font-size: 0.85rem;
            resize: vertical;
            margin: 12px 0;
        }
        .remarks-textarea:focus {
            outline: none;
            border-color: var(--staff);
        }
        .modal-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 18px;
        }
        .file-list { list-style: none; padding: 0; }
        .file-list li {
            padding: 12px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .file-list li:last-child { border-bottom: none; }
        .file-link {
            color: var(--staff);
            text-decoration: none;
            font-weight: 500;
        }
        .file-link:hover { text-decoration: underline; }
        .file-icon { font-size: 1.1rem; margin-right: 10px; }
        
        .report-form {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 18px;
            margin-top: 18px;
        }
        select, .report-btn {
            padding: 10px 18px;
            border-radius: 40px;
            border: 1px solid var(--border-color);
            margin-right: 10px;
            font-size: 0.85rem;
        }
        .report-btn {
            background: var(--staff);
            color: white;
            border: none;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s;
        }
        .report-btn:hover { background: var(--bsu-dark); transform: translateY(-2px); }
        .status-select {
            padding: 4px 8px;
            border-radius: 30px;
            border: 1px solid var(--border-color);
            font-size: 0.7rem;
        }
        
        /* Search Bar */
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

        @media (max-width: 900px) {
            .dashboard-layout { flex-direction: column; padding: 10px; margin-top: 80px; }
            .vertical-tabs { width: 100%; position: static; display: flex; flex-wrap: wrap; gap: 6px; padding: 12px; border-radius: 40px; }
            .vertical-tab { width: auto; border-left: none; border-radius: 40px; padding: 8px 18px; }
            .vertical-tab.active { border-left: none; background: var(--bsu-green); color: white; }
            .vertical-tab.active i { color: white; }
            .vertical-tab:hover { background: var(--bsu-mint); }
            .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
            .data-table { display: block; overflow-x: auto; }
            .table-header { flex-direction: column; align-items: flex-start; }
            .search-bar { max-width: 100%; }
            .welcome-header { padding: 20px; }
            .welcome-text h2 { font-size: 1.3rem; }
        }

        .editable {
            background-color: #fffef5;
            cursor: text;
        }
        .editable:focus {
            background-color: #fff9c4;
            outline: none;
        }
    </style>
</head>
<body>

<?php 
    if(file_exists("navbar_staff.php")) { 
        include "navbar_staff.php"; 
    }
?>

<div class="dashboard-layout">
    <!-- Vertical Sidebar Tabs with Logout at Bottom -->
    <div class="vertical-tabs">
        <button class="vertical-tab active" onclick="switchTab('dashboard')">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </button>
        <button class="vertical-tab" onclick="switchTab('approve_org')">
            <i class="fas fa-building"></i> Approve Organizations
        </button>
        <button class="vertical-tab" onclick="switchTab('pending_permits')">
            <i class="fas fa-clock"></i> Pending Permits
        </button>
        <button class="vertical-tab" onclick="switchTab('approved_permits')">
            <i class="fas fa-check-circle"></i> Approved Permits
        </button>
        <button class="vertical-tab" onclick="switchTab('evaluate_reports')">
            <i class="fas fa-chart-line"></i> Accomplishment Reports
        </button>
        <button class="vertical-tab" onclick="switchTab('audit_logs')">
            <i class="fas fa-history"></i> Audit Logs
        </button>
        <button class="vertical-tab" onclick="switchTab('system_logs')">
            <i class="fas fa-server"></i> System Logs
        </button>
        
        <!-- Logout Button at the bottom -->
        <button class="vertical-tab logout-item" onclick="handleLogout()">
            <i class="fas fa-sign-out-alt"></i> Logout
        </button>
    </div>

    <div class="main-content">
        <!-- DASHBOARD TAB -->
        <div id="dashboard" class="tab-content active">
            <div class="welcome-header">
                <div class="welcome-text">
                    <h2><i class="fas fa-clipboard-list"></i> Welcome, <?php echo htmlspecialchars($user_name); ?>!</h2>
                    <p>SOAU Staff Dashboard - Manage organizations, activity permits, and monitor system logs</p>
                    <span class="role-badge"><i class="fas fa-user-shield"></i> SOAU Staff</span>
                </div>
                <div>
                    <i class="fas fa-leaf" style="color: white; font-size: 42px; opacity: 0.3;"></i>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card total" onclick="switchTab('approve_org')">
                    <div class="stat-value"><?php echo $total_applications; ?></div>
                    <div class="stat-label"><i class="fas fa-clipboard-list"></i> Total Applications</div>
                </div>
                <div class="stat-card pending" onclick="switchTab('approve_org')">
                    <div class="stat-value"><?php echo $pending_applications; ?></div>
                    <div class="stat-label"><i class="fas fa-clock"></i> Pending Review</div>
                </div>
                <div class="stat-card approved" onclick="switchTab('approve_org')">
                    <div class="stat-value"><?php echo $approved_applications; ?></div>
                    <div class="stat-label"><i class="fas fa-check-circle"></i> Approved Organizations</div>
                </div>
            </div>
            <div class="info-card">
                <h3 class="section-title"><i class="fas fa-chart-bar"></i> Activity Report Generator</h3>
                
                <form method="POST" class="report-form">
                    <label style="font-weight: 600;"><i class="fas fa-tag"></i> Select Activity Type:</label>
                    <select name="report_type" required>
                        <option value="" disabled selected>Select Nature of Activity...</option>
                        <option value="Meeting/Fellowship">Meeting/Fellowship</option>
                        <option value="Maintenance/Cleaning">Maintenance/Cleaning</option>
                        <option value="Seminar/Training/Forum">Seminar/Training/Forum</option>
                        <option value="Socialization">Socialization</option>
                        <option value="Contest/Competition">Contest/Competition</option>
                        <option value="Extension/Outreach">Extension/Outreach</option>
                        <option value="Campaign/Recruitment">Campaign/Recruitment</option>
                        <option value="Income Generating Activity">Income Generating Activity</option>
                        <option value="Collection of Fees/Fines">Collection of Fees/Fines</option>
                        <option value="Others">Others</option>
                    </select>
                    <button type="submit" name="generate_report" class="report-btn"><i class="fas fa-download"></i> Generate Report →</button>
                </form>

                <?php if ($report_result): ?>
                <div style="margin-top: 20px; padding: 18px; background: var(--bsu-mint); border-radius: 18px;">
                    <h4><i class="fas fa-file-alt"></i> Report Summary: <?php echo $report_result['type']; ?></h4>
                    <p>Total Activities: <strong><?php echo $report_result['count']; ?></strong></p>
                    <p>Percentage of Total: <strong><?php echo $report_result['percentage']; ?>%</strong></p>
                    <button class="btn-sm btn-view" onclick="downloadReport()"><i class="fas fa-print"></i> Download Report (PDF)</button>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- TAB 1: Approve Organizations -->
        <div id="approve_org" class="tab-content">
            <?php if ($org_action_message): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $org_action_message; ?></div>
            <?php endif; ?>
            
            <!-- Pending Organizations Section -->
            <div class="table-card">
                <div style="padding: 20px 20px 0 20px;">
                    <h3 class="section-title"><i class="fas fa-hourglass-half"></i> Pending Organization Approvals</h3>
                </div>
                <table class="data-table">
                    <thead>
                        <tr><th>ID</th><th>Organization Name</th><th>Email</th><th>Adviser</th><th>Date Applied</th><th>Type</th><th>Files</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pending_orgs as $org): ?>
                        <tr>
                            <td><strong><?php echo $org['id']; ?></strong></td>
                            <td><?php echo $org['name']; ?></td>
                            <td><?php echo $org['email']; ?></td>
                            <td><?php echo $org['adviser']; ?></td>
                            <td><?php echo date('M d, Y', strtotime($org['date_applied'])); ?></td>
                            <td><span class="status-badge status-pending"><?php echo ucfirst($org['type']); ?></span></td>
                            <td><button class="btn-sm btn-view" onclick="viewOrgFiles('<?php echo $org['id']; ?>', '<?php echo $org['type']; ?>')"><i class="fas fa-file-pdf"></i> View Files</button></td>
                            <td>
                                <form method="POST" style="display: inline-block;">
                                    <input type="hidden" name="org_id" value="<?php echo $org['id']; ?>">
                                    <input type="hidden" name="action_type" value="approve">
                                    <select name="status_type" class="status-select" required style="margin-right: 5px;">
                                        <option value="new">New RSO Status</option>
                                        <option value="partial">Partial RSO Status</option>
                                        <option value="full">Full RSO Status</option>
                                    </select>
                                    <button type="submit" name="org_action" class="btn-sm btn-approve"><i class="fas fa-check"></i> Approve</button>
                                </form>
                                <button class="btn-sm btn-reject" onclick="showRejectModal('org', '<?php echo $org['id']; ?>')"><i class="fas fa-times"></i> Reject</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Approved Organizations Section -->
            <div class="table-card">
                <div style="padding: 20px 20px 0 20px;">
                    <h3 class="section-title"><i class="fas fa-check-circle"></i> Approved Organizations</h3>
                </div>
                <table class="data-table">
                    <thead>
                        <tr><th>ID</th><th>Organization Name</th><th>Email</th><th>Adviser</th><th>Date Approved</th><th>Members</th><th>RSO Status</th><th>Files</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($approved_orgs as $org): ?>
                        <tr>
                            <td><strong><?php echo $org['id']; ?></strong></td>
                            <td><?php echo $org['name']; ?></td>
                            <td><?php echo $org['email']; ?></td>
                            <td><?php echo $org['adviser']; ?></td>
                            <td><?php echo date('M d, Y', strtotime($org['date_approved'])); ?></td>
                            <td><?php echo $org['members']; ?> members</td>
                            <td>
                                <span class="status-badge status-<?php echo $org['badge_color']; ?>">
                                    <?php echo $org['status_badge']; ?>
                                </span>
                            </td>
                            <td><button class="btn-sm btn-view" onclick="viewApprovedOrgFiles('<?php echo $org['id']; ?>', '<?php echo $org['registration_status']; ?>')"><i class="fas fa-folder-open"></i> View Files</button></td>
                            <td>
                                <form method="POST" style="display: inline-block;">
                                    <input type="hidden" name="org_id" value="<?php echo $org['id']; ?>">
                                    <input type="hidden" name="action_type" value="update_status">
                                    <select name="status_type" class="status-select" required>
                                        <option value="new" <?php echo $org['registration_status'] == 'new' ? 'selected' : ''; ?>>New RSO Status</option>
                                        <option value="partial" <?php echo $org['registration_status'] == 'partial' ? 'selected' : ''; ?>>Partial RSO Status</option>
                                        <option value="full" <?php echo $org['registration_status'] == 'full' ? 'selected' : ''; ?>>Full RSO Status</option>
                                    </select>
                                    <button type="submit" name="org_action" class="btn-sm btn-update"><i class="fas fa-sync-alt"></i> Update</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 2: Pending Activity Permits -->
        <div id="pending_permits" class="tab-content">
            <?php if ($permit_action_message): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $permit_action_message; ?></div>
            <?php endif; ?>
            
            <div class="table-card">
                <div style="padding: 20px 20px 0 20px;">
                    <h3 class="section-title"><i class="fas fa-hourglass-half"></i> Pending Activity Permits</h3>
                </div>
                <table class="data-table">
                    <thead>
                        <tr><th>Permit ID</th><th>Organization</th><th>Activity Title</th><th>Type</th><th>Date</th><th>Venue</th><th>Files</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pending_permits as $permit): ?>
                        <tr>
                            <td><strong><?php echo $permit['id']; ?></strong></td>
                            <td><?php echo $permit['organization']; ?></td>
                            <td><?php echo $permit['activity_title']; ?></td>
                            <td><?php echo $permit['type']; ?></td>
                            <td><?php echo date('M d, Y', strtotime($permit['start_date'])); ?></td>
                            <td><?php echo $permit['venue']; ?></td>
                            <td><button class="btn-sm btn-view" onclick="viewPermitFiles('<?php echo $permit['id']; ?>')"><i class="fas fa-file-alt"></i> View Files</button></td>
                            <td>
                                <form method="POST" style="display: inline-block;">
                                    <input type="hidden" name="permit_id" value="<?php echo $permit['id']; ?>">
                                    <input type="hidden" name="action_type" value="approve">
                                    <button type="submit" name="permit_action" class="btn-sm btn-approve"><i class="fas fa-check"></i> Approve</button>
                                </form>
                                <button class="btn-sm btn-reject" onclick="showRejectModal('permit', '<?php echo $permit['id']; ?>')"><i class="fas fa-times"></i> Reject</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 3: Approved Permits -->
        <div id="approved_permits" class="tab-content">
            <div class="table-card">
                <div style="padding: 20px 20px 0 20px;">
                    <h3 class="section-title"><i class="fas fa-check-circle"></i> Approved Activity Permits</h3>
                    <p style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 14px;"><i class="fas fa-pen"></i> Click on any editable field to modify | <i class="fas fa-search"></i> Use search to filter records</p>
                    
                    <div class="table-header">
                        <div style="font-size: 0.75rem; color: var(--text-muted);">
                            <i class="fas fa-database"></i> Showing <?php echo count($approved_permits); ?> approved permits
                        </div>
                        <input type="text" id="permitSearch" class="search-bar" placeholder="🔍 Search by Permit ID, Organization, Activity, Venue..." onkeyup="filterApprovedPermits()">
                    </div>
                </div>
                <div style="overflow-x: auto;">
                    <table class="data-table" id="approvedPermitsTable">
                        <thead>
                            <tr><th>Permit ID</th><th>Organization</th><th>Activity Title</th><th>Type</th><th>Start Date</th><th>End Date</th><th>Start Time</th><th>End Time</th><th>Venue</th><th>Approval Date</th><th>Report Due</th><th>Actual Sub.</th><th>Rating %</th><th>AP +/-</th><th>AR +/-</th><th>Remarks</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($approved_permits as $permit): ?>
                            <tr class="permit-row">
                                <td><?php echo $permit['permit_id']; ?></td>
                                <td><?php echo $permit['organization']; ?></td>
                                <td contenteditable="true" class="editable"><?php echo $permit['activity_title']; ?></td>
                                <td contenteditable="true" class="editable"><?php echo $permit['type']; ?></td>
                                <td contenteditable="true" class="editable"><?php echo $permit['start_date']; ?></td>
                                <td contenteditable="true" class="editable"><?php echo $permit['end_date']; ?></td>
                                <td contenteditable="true" class="editable"><?php echo $permit['start_time']; ?></td>
                                <td contenteditable="true" class="editable"><?php echo $permit['end_time']; ?></td>
                                <td contenteditable="true" class="editable"><?php echo $permit['venue']; ?></td>
                                <td contenteditable="true" class="editable"><?php echo $permit['approval_date']; ?></td>
                                <td contenteditable="true" class="editable"><?php echo $permit['report_due']; ?></td>
                                <td contenteditable="true" class="editable"><?php echo $permit['actual_submission']; ?></td>
                                <td contenteditable="true" class="editable"><?php echo $permit['rating']; ?></td>
                                <td contenteditable="true" class="editable"><?php echo $permit['ap_points']; ?></td>
                                <td contenteditable="true" class="editable"><?php echo $permit['ar_points']; ?></td>
                                <td contenteditable="true" class="editable"><?php echo $permit['remarks']; ?></td>
                                <td><button class="btn-sm btn-edit" onclick="saveEdit(this)"><i class="fas fa-save"></i> Save</button></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 4: Evaluate Reports -->
        <div id="evaluate_reports" class="tab-content">
            <div class="table-card">
                <div style="padding: 20px 20px 0 20px;">
                    <h3 class="section-title"><i class="fas fa-chart-line"></i> Pending Accomplishment Reports</h3>
                </div>
                <table class="data-table">
                    <thead>
                        <tr><th>Permit ID</th><th>Organization</th><th>Activity Title</th><th>Type</th><th>Rating</th><th>Accomplishment Report</th><th>Evaluation Report</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pending_evaluations as $eval): ?>
                        <tr>
                            <td><strong><?php echo $eval['permit_id']; ?></strong></td>
                            <td><?php echo $eval['organization']; ?></td>
                            <td><?php echo $eval['activity_title']; ?></td>
                            <td><?php echo $eval['type']; ?></td>
                            <td><?php echo $eval['rating']; ?></td>
                            <td><a href="#" class="file-link"><i class="fas fa-file-pdf"></i> <?php echo $eval['accomplishment_report']; ?></a></td>
                            <td><a href="#" class="file-link"><i class="fas fa-file-pdf"></i> <?php echo $eval['evaluation_report']; ?></a></td>
                            <td>
                                <button class="btn-sm btn-approve" onclick="approveEvaluation('<?php echo $eval['permit_id']; ?>')"><i class="fas fa-check"></i> Approve</button>
                                <button class="btn-sm btn-reject" onclick="rejectEvaluation('<?php echo $eval['permit_id']; ?>')"><i class="fas fa-times"></i> Disapprove</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>


        <!-- TAB 6: Audit Logs -->
        <div id="audit_logs" class="tab-content">
            <div class="table-card">
                <div style="padding: 20px 20px 0 20px;">
                    <h3 class="section-title"><i class="fas fa-history"></i> Staff Action Audit Logs</h3>
                    <p style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 14px;"><i class="fas fa-info-circle"></i> Track all staff actions including approvals, rejections, and updates</p>
                    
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
                            <?php foreach ($audit_logs as $log): ?>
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
            </div>
        </div>

        <!-- TAB 7: System Logs -->
        <div id="system_logs" class="tab-content">
            <div class="table-card">
                <div style="padding: 20px 20px 0 20px;">
                    <h3 class="section-title"><i class="fas fa-server"></i> System Event Logs</h3>
                    <p style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 14px;"><i class="fas fa-info-circle"></i> Monitor system events, startup/shutdown, and database operations</p>
                    
                    <div class="log-filter">
                        <input type="text" id="systemSearch" class="search-bar" placeholder="🔍 Search system events..." onkeyup="filterSystemLogs()">
                        <button class="btn-sm btn-view" onclick="refreshSystemLogs()"><i class="fas fa-sync-alt"></i> Refresh</button>
                    </div>
                </div>
                <div style="overflow-x: auto;">
                    <table class="data-table" id="systemLogsTable">
                        <thead>
                            <tr><th>Timestamp</th><th>Event</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($system_logs as $log): ?>
                            <tr>
                                <td><?php echo $log['timestamp']; ?></td>
                                <td><?php echo htmlspecialchars($log['event']); ?></td>
                                <td>
                                    <span class="status-badge <?php echo $log['status'] == 'Success' ? 'status-approved' : ($log['status'] == 'Warning' ? 'status-pending' : 'status-info'); ?>">
                                        <?php echo $log['status']; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-ban"></i> Reject Application</h3>
            <button class="close-modal" onclick="closeRejectModal()">&times;</button>
        </div>
        <div style="padding: 8px 0;">
            <p style="margin-bottom: 12px; color: var(--text-muted);">Please provide a reason for rejecting this application:</p>
            <textarea id="rejectRemarks" class="remarks-textarea" rows="4" placeholder="Enter remarks/reason for rejection..."></textarea>
            <div class="modal-buttons">
                <button class="btn-sm btn-outline" onclick="closeRejectModal()">Cancel</button>
                <button class="btn-sm btn-reject" id="confirmRejectBtn"><i class="fas fa-check"></i> Confirm Rejection</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal for viewing files -->
<div id="fileModal" class="modal">
    <div class="modal-content" style="max-width: 600px;">
        <div class="modal-header">
            <h3 id="modalTitle"><i class="fas fa-folder-open"></i> Organization Documents</h3>
            <button class="close-modal" onclick="closeModal()">&times;</button>
        </div>
        <div id="modalBody"></div>
    </div>
</div>

<script>
    let currentRejectType = null;
    let currentRejectId = null;

    function switchTab(tabName) {
        // Hide all tab contents
        document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
        
        // Remove active class from all vertical tabs
        document.querySelectorAll('.vertical-tab').forEach(btn => btn.classList.remove('active'));
        
        // Show selected tab content
        const selectedTab = document.getElementById(tabName);
        if (selectedTab) {
            selectedTab.classList.add('active');
        }
        
        // Find and activate the clicked button using onclick attribute
        const buttons = document.querySelectorAll('.vertical-tab');
        for (let btn of buttons) {
            const onclickAttr = btn.getAttribute('onclick');
            if (onclickAttr && onclickAttr.includes(`'${tabName}'`)) {
                btn.classList.add('active');
                break;
            }
        }
    }

    function showRejectModal(type, id) {
        currentRejectType = type;
        currentRejectId = id;
        document.getElementById('rejectModal').classList.add('active');
        document.getElementById('rejectRemarks').value = '';
    }

    function closeRejectModal() {
        document.getElementById('rejectModal').classList.remove('active');
        currentRejectType = null;
        currentRejectId = null;
    }

    document.getElementById('confirmRejectBtn')?.addEventListener('click', function() {
        const remarks = document.getElementById('rejectRemarks').value.trim();
        
        if (!remarks) {
            alert('Please provide a reason for rejection.');
            return;
        }
        
        const form = document.createElement('form');
        form.method = 'POST';
        form.style.display = 'none';
        
        const typeInput = document.createElement('input');
        typeInput.type = 'hidden';
        typeInput.name = currentRejectType === 'org' ? 'org_action' : 'permit_action';
        typeInput.value = '1';
        
        const idInput = document.createElement('input');
        idInput.type = 'hidden';
        idInput.name = currentRejectType === 'org' ? 'org_id' : 'permit_id';
        idInput.value = currentRejectId;
        
        const actionInput = document.createElement('input');
        actionInput.type = 'hidden';
        actionInput.name = 'action_type';
        actionInput.value = 'reject';
        
        const remarksInput = document.createElement('input');
        remarksInput.type = 'hidden';
        remarksInput.name = 'remarks';
        remarksInput.value = remarks;
        
        form.appendChild(typeInput);
        form.appendChild(idInput);
        form.appendChild(actionInput);
        form.appendChild(remarksInput);
        document.body.appendChild(form);
        
        alert(`Application ${currentRejectId} has been rejected.\nReason: ${remarks}`);
        form.submit();
    });

    function viewOrgFiles(orgId, orgType) {
        const modal = document.getElementById('fileModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalBody = document.getElementById('modalBody');
        
        modalTitle.innerHTML = '<i class="fas fa-folder-open"></i> Organization Documents - ' + orgId;
        
        let filesHtml = '<ul class="file-list">';
        if (orgType === 'new') {
            filesHtml += '<li>📄 Letter of Application: <a href="#" class="file-link">letter.pdf</a></li>';
            filesHtml += '<li>📄 Accomplished Application Form: <a href="#" class="file-link">form.pdf</a></li>';
            filesHtml += '<li>📄 Description of the Proposed Organization: <a href="#" class="file-link">description.pdf</a></li>';
            filesHtml += '<li>📄 Photocopy of BSU ID Cards: <a href="#" class="file-link">ids.pdf</a></li>';
            filesHtml += '<li>📄 Tentative Action Plan: <a href="#" class="file-link">action_plan.pdf</a></li>';
            filesHtml += '<li>📄 List of Members: <a href="#" class="file-link">members.pdf</a></li>';
            filesHtml += '<li>📄 Constitution & By-Laws: <a href="#" class="file-link">constitution.pdf</a></li>';
            filesHtml += '<li>📄 SEC Registration: <a href="#" class="file-link">sec_reg.pdf</a></li>';
        } else {
            filesHtml += '<li>📄 Letter of Application: <a href="#" class="file-link">letter.pdf</a></li>';
            filesHtml += '<li>📄 Application Form: <a href="#" class="file-link">form.pdf</a></li>';
            filesHtml += '<li>📄 BSU ID Cards: <a href="#" class="file-link">ids.pdf</a></li>';
            filesHtml += '<li>📄 Action Plan: <a href="#" class="file-link">action_plan.pdf</a></li>';
            filesHtml += '<li>📄 Members List: <a href="#" class="file-link">members.pdf</a></li>';
            filesHtml += '<li>📄 Constitution & By-Laws: <a href="#" class="file-link">constitution.pdf</a></li>';
        }
        filesHtml += '</ul>';
        
        modalBody.innerHTML = filesHtml;
        modal.classList.add('active');
    }

    function viewApprovedOrgFiles(orgId, status) {
        const modal = document.getElementById('fileModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalBody = document.getElementById('modalBody');
        
        modalTitle.innerHTML = '<i class="fas fa-folder-open"></i> Documents - ' + orgId + ' (' + status.toUpperCase() + ')';
        
        let filesHtml = '<ul class="file-list">';
        filesHtml += '<li>📄 Letter of Application: <a href="#" class="file-link">letter.pdf</a></li>';
        filesHtml += '<li>📄 Application Form: <a href="#" class="file-link">form.pdf</a></li>';
        filesHtml += '<li>📄 BSU ID Cards: <a href="#" class="file-link">ids.pdf</a></li>';
        filesHtml += '<li>📄 Action Plan: <a href="#" class="file-link">action_plan.pdf</a></li>';
        filesHtml += '<li>📄 Members List: <a href="#" class="file-link">members.pdf</a></li>';
        filesHtml += '<li>📄 Constitution & By-Laws: <a href="#" class="file-link">constitution.pdf</a></li>';
        
        if (status === 'new') {
            filesHtml += '<li>📄 Organization Description: <a href="#" class="file-link">description.pdf</a></li>';
            filesHtml += '<li>📄 SEC Registration: <a href="#" class="file-link">sec_reg.pdf</a></li>';
        }
        filesHtml += '</ul>';
        
        if (status === 'new') {
            filesHtml += '<div style="margin-top: 12px; padding: 10px; background: #d1ecf1; border-radius: 14px; font-size: 0.7rem;"><i class="fas fa-info-circle"></i> <strong>NEW RSO Status</strong> - Probationary period.</div>';
        } else if (status === 'partial') {
            filesHtml += '<div style="margin-top: 12px; padding: 10px; background: #fed7aa; border-radius: 14px; font-size: 0.7rem;"><i class="fas fa-exclamation-triangle"></i> <strong>PARTIAL RSO Status</strong> - Limited privileges.</div>';
        } else {
            filesHtml += '<div style="margin-top: 12px; padding: 10px; background: #d1fae5; border-radius: 14px; font-size: 0.7rem;"><i class="fas fa-check-circle"></i> <strong>FULL RSO Status</strong> - All privileges granted.</div>';
        }
        
        modalBody.innerHTML = filesHtml;
        modal.classList.add('active');
    }

    function viewPermitFiles(permitId) {
        const modal = document.getElementById('fileModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalBody = document.getElementById('modalBody');
        
        modalTitle.innerHTML = '<i class="fas fa-file-alt"></i> Permit Documents - ' + permitId;
        modalBody.innerHTML = `
            <ul class="file-list">
                <li>📄 Activity Design: <a href="#" class="file-link">design_${permitId}.pdf</a></li>
                <li>📄 Program Papers: <a href="#" class="file-link">program_${permitId}.pdf</a></li>
                <li>📄 DSWD Permit: <a href="#" class="file-link">dswd_${permitId}.pdf</a></li>
                <li>📄 Solicitation Permit: <a href="#" class="file-link">solicitation_${permitId}.pdf</a></li>
                <li>📄 Risk Assessment: <a href="#" class="file-link">risk_${permitId}.pdf</a></li>
            </ul>
        `;
        modal.classList.add('active');
    }
    
    function closeModal() {
        document.getElementById('fileModal').classList.remove('active');
    }

    function saveEdit(button) {
        button.innerHTML = '<i class="fas fa-check"></i> Saved!';
        button.style.background = '#10b981';
        setTimeout(() => {
            button.innerHTML = '<i class="fas fa-save"></i> Save';
            button.style.background = '#f59e0b';
        }, 2000);
    }

    function approveEvaluation(permitId) {
        alert('Accomplishment report for ' + permitId + ' has been APPROVED!');
    }

    function rejectEvaluation(permitId) {
        alert('Accomplishment report for ' + permitId + ' has been DISAPPROVED.');
    }

    function downloadReport() {
        alert('Downloading report as PDF...');
    }
    
    function filterApprovedPermits() {
        const input = document.getElementById('permitSearch');
        if (!input) return;
        const filter = input.value.toLowerCase();
        const table = document.getElementById('approvedPermitsTable');
        if (!table) return;
        const rows = table.getElementsByTagName('tr');
        
        for (let i = 1; i < rows.length; i++) {
            const row = rows[i];
            const cells = row.getElementsByTagName('td');
            let found = false;
            for (let j = 0; j < cells.length - 1; j++) {
                if (cells[j] && (cells[j].textContent || cells[j].innerText).toLowerCase().indexOf(filter) > -1) {
                    found = true;
                    break;
                }
            }
            row.style.display = found ? '' : 'none';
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

    function filterSystemLogs() {
        const input = document.getElementById('systemSearch');
        if (!input) return;
        const filter = input.value.toLowerCase();
        const rows = document.querySelectorAll('#systemLogsTable tbody tr');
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
        a.download = 'audit_logs_' + new Date().toISOString().slice(0,19) + '.csv';
        a.click();
        URL.revokeObjectURL(url);
    }

    function refreshSystemLogs() {
        location.reload();
    }
    
    function handleLogout() {
        if (confirm('Are you sure you want to logout?')) {
            window.location.href = 'index.php';
        }
    }
</script>

</body>
</html>