
<!DOCTYPE html>
<html lang="en">
<head>
<link rel="icon" href="assets/1.jpeg" type="assets/jpeg" />
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Education Dashboard</title>
    <link rel="stylesheet" href="../assets/css/fontawesome6.css">
    <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
    <link rel="icon" type="../assets/1.jpeg" href="../assets/OIP.jpeg">
    <link rel="stylesheet" href="../notification/notification.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        body {
            
            background-size: cover;
            display: flex;
            background: #f4f4f4;
            background: url('../assets/w.jepg') no-repeat center center fixed;
            color: #333;
            overflow-x: hidden;
            transition: background 0.3s, color 0.3s;
        }
        .calculator {
            background: rgba(46, 125, 50, 0.9);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 3px 3px 15px rgba(0, 0, 0, 0.5);
            max-width: 400px;
            width: 100%;
            text-align: center;
        }

        .display {
            width: 100%;
            height: 70px;
            background: white;
            font-size: 30px;
            text-align: right;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 10px;
            overflow: hidden;
            white-space: nowrap;
            border: 2px solid #1b5e20;
            font-weight: bold;
        }

        .buttons {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 8px;
        }

        .btn {
            background: white;
            color: black;
            font-size: 18px;
            border: none;
            padding: 15px;
            cursor: pointer;
            border-radius: 5px;
            transition: 0.3s;
            font-weight: bold;
        }

        .btn:hover {
            background: #1b5e20;
            color: white;
        }

        .operator { background: #ff9800; color: white; }
        .operator:hover { background: #e68900; }

        .clear { background: #d32f2f; color: white; }
        .clear:hover { background: #b71c1c; }

        .equal { background: #388e3c; color: white; }
        .equal:hover { background: #2e7d32; }


        /* Sidebar */
        .sidebar {
            width: 250px;
            height: 100vh;
            background: #2E7D32;
            padding-top: 20px;
            color: white;
            position: fixed;
            z-index: 1000;
            transition: width 0.3s;
        }
        .sidebar.collapsed {
            width: 60px;
        }
        .sidebar h2 {
            text-align: center;
            font-size: 20px;
            margin-bottom: 20px;
            transition: opacity 0.3s;
        }
        .sidebar.collapsed h2 {
            opacity: 0;
        }
        .sidebar ul {
            list-style: none;
            padding: 0;
        }
        .sidebar ul li {
            padding: 15px;
            display: flex;
            align-items: center;
            cursor: pointer;
            transition: 0.3s;
            white-space: nowrap;
        }
        .sidebar ul li:hover {
            background: #1B5E20;
        }
        .sidebar ul li i {
            margin-right: 10px;
            font-size: 18px;
        }
        .sidebar.collapsed ul li span {
            display: none;
        }

        /* Toggle Button */
        .toggle-btn {
            position: absolute;
            top: 10px;
            right: -25px;
            background: #2E7D32;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }
        .toggle-btn:hover {
            background: #1B5E20;
        }
        .container {
            max-width: 1200px;
            margin: auto;
            padding: 20px;
        }
        .content {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

.subjects {
    display: grid;
    gap: 20px;
    margin-top: 20px;
    width: 100%;
    max-width: 1200px;
    transition: grid-template-columns 0.3s ease;
}

/* Default: 3 cards per row */
.subjects.grid-default {
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
}

/* Sidebar collapsed: 4 cards per row */
.subjects.grid-collapsed {
    grid-template-columns: repeat(4, 1fr);
}

/* Individual cards */
.card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    text-decoration: none;
    color: #2E7D32;
    font-size: 18px;
    font-weight: bold;
    text-align: center;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    transition: transform 0.3s, box-shadow 0.3s;
}
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.2);
}
.card i {
    font-size: 30px;
    color: #2E7D32;
    margin-bottom: 10px;
}


/* Responsive */
            @media (max-width: 600px) {
            .subjects {
                grid-template-columns: 1fr;
            }
        }
        /* Main Content */
        .main-content {
            margin-left: 250px;
            padding: 20px;
            width: 100%;
            transition: margin-left 0.3s;
        }
        .sidebar.collapsed + .main-content {
            margin-left: 60px;
        }

        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            background: #fff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }
        .header .actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .widgets {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .widget {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        /* Default Light Mode Widgets */
.widget {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    text-align: center;
    color: #333;
    transition: background 0.3s ease, color 0.3s ease, box-shadow 0.3s ease;
}

/* Dark Mode Widgets */
body.dark-mode .widget {
    background: #1e1e1e;                 /* Dark background */
    color: white;                         /* White text */
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.6); /* Subtle dark shadow */
}

body.dark-mode .widget h3 {
    color: #ffffff;                       /* Heading white */
}

body.dark-mode .widget p {
    color: #f0f0f0;                       /* Paragraph slightly lighter */
}

/* Optional: Add hover effect in dark mode */
body.dark-mode .widget:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.7);
}

        .toggle-dark, .logout {
            cursor: pointer;
            padding: 10px;
            border-radius: 50%;
            background: #FFD700;
            transition: background 0.3s;
        }
        .toggle-dark:hover, .logout:hover {
            background: #FFC107;
        }
        .logout {
            padding: 10px 20px;
            border-radius: 5px;
            background: red;
            color: white;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: background 0.3s;
        }
        .logout:hover {
            background: darkred;
        }

        /* Dark Mode */
        .dark-mode {
            background: #333;
            color: white;
        }
        .dark-mode .header {
            background: #444;
        }
        .dark-mode .widget {
            background: #555;
            color: white;
        }
        .logout-icon {
    font-size: 20px;       /* Adjust size */
    color: #fff;           /* Icon color */
    padding: 8px;
    background: #ff4d4d;   /* Button background */
    border-radius: 6px;    /* Rounded edges */
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: background 0.3s, transform 0.2s;
}

.logout-icon:hover {
    background: #ff1a1a;
    transform: scale(1.1);
    cursor: pointer;
}
        .sidebar ul li a {
    text-decoration: none;
    color: white;  /* Ensures the text remains white */
    display: flex;
    align-items: center;
}

.sidebar ul li a i {
    color: white;  /* Ensures the icon remains white */
    margin-right: 10px;
    font-size: 18px;
}
 h1 {
            color: #2E7D32;
            margin-top: 20px;
        }
        p {
            color: #555;
        }
        /* Grid container for year buttons (3 in a row) */
        .year-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr); /* Three columns */
            gap: 15px;
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
        }
        /* ===== Default Light Theme ===== */
body {
  background-color: #f5f7fb;
  color: #222;
  transition: background 0.3s ease, color 0.3s ease;
}

/* ===== Dark Theme ===== */
body.dark-mode {
  background-color: #121212;
  color: #eaeaea;
}

/* Example dashboard elements */
.dark-mode .card {
  background-color: #1e1e1e;
}

.dark-mode .sidebar {
  background-color: #333;
}

.dark-mode a {
  color: #4da3ff;
}
/* ===== Action Icons Container ===== */
.actions {
  display: flex;
  align-items: center;
  gap: 14px;
}

/* ===== Theme Toggle Button ===== */
.theme-toggle {
  background: none;
  border: none;
  cursor: pointer;
  padding: 8px;
  border-radius: 50%;
  transition: all 0.3s ease;
}

/* ===== Moon Icon ===== */
.theme-toggle i {
  font-size: 18px;
  color: #555;
  transition: all 0.3s ease;
}

/* ===== Hover Effect ===== */
.theme-toggle:hover {
  background-color: rgba(20, 158, 242, 0.15);
}

.theme-toggle:hover i {
  color: #149EF2;
  transform: rotate(-20deg) scale(1.1);
}

/* ===== Active (Click) Effect ===== */
.theme-toggle:active i {
  transform: scale(0.95);
}

/* ===== Dark Mode State ===== */
body.dark-mode .theme-toggle i {
  color: #ffd369;
  text-shadow: 0 0 8px rgba(255, 211, 105, 0.6);
}

/* Optional: Bell Icon Styling for consistency */
.actions a i {
  font-size: 18px;
  color: #555;
  transition: color 0.3s ease;
}

.actions a:hover i {
  color: #149EF2;
}

        /* Make it responsive for smaller screens */
        @media (max-width: 600px) {
            .year-container {
                grid-template-columns: repeat(1, 1fr); /* Single column on mobile */
            }
        }
        /* Styling for each year button */
        .year-button {
            display: block;
            background-color: #2E7D32;
            color: white;
            padding: 15px;
            text-align: center;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
            box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);
        }
        .year-button:hover {
            background-color: #1b5e20;
            transform: scale(1.05);
        }
        /* Back button */
        .back-button {
            display: inline-block;
            background-color: #555;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
        .back-button:hover {
            background-color: #333;
        }
  /* Header Container */
.header-container {
    display: flex;
    justify-content: space-between; /* Divide into left and right sides */
    align-items: center;
    padding: 20px 30px;
    background: #ffffff;
    border-bottom: 1px solid #e0e0e0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    position: relative;
    z-index: 500;
    gap: 20px;
}

/* Left Side */
.header-left h2 {
    font-size: 1.5rem;
    font-weight: 600;
    color: #333;
}

.user-name {
    color: #183efcff;
}

/* Right Side */
.header-right {
    display: flex;
    align-items: center;
    gap: 20px;
}
.header-right {
    display: flex;
    align-items: center;
    gap: 15px;
}
.header-container {
    position: relative;
    z-index: 100;
}



/* Dark Mode & Logout Buttons */
.theme-toggle, .logout-icon {
    background: none;
    border: none;
    cursor: pointer;
    font-size: 1.4rem;
    color: #555;
    transition: color 0.3s ease;
}

.theme-toggle:hover {
    color: #2E7D32;
}

.logout-icon:hover {
    color: #dc3545;
}

/* Dark Mode Styling */
body.dark-mode .header-container {
    background: #1f1f1f;
    border-bottom: 1px solid #333;
}

body.dark-mode .header-left h2 {
    color: #eee;
}

body.dark-mode .user-name {
    color: #2E7D32;
}

body.dark-mode .notification-btn,
body.dark-mode .theme-toggle,
body.dark-mode .logout-icon {
    color: #eee;
}

body.dark-mode .notification-dropdown {
    background: #2c2c2c;
    border: 1px solid #444;
}

body.dark-mode .dropdown-header {
    background: #333;
    color: #eee;
    border-bottom: 1px solid #444;
}

body.dark-mode .notification-item:hover {
    background: #3a3a3a;
}

body.dark-mode .no-notifications {
    color: #bbb;
}
.cancel-icon {
    font: size 16px;
    cursor: pointer;
    color: #999;
    line: height 1px;
    margin: top 2px;
}
.cancel-icon:hover {
color:blue;
}
@media (max-width: 768px) {

    .header-container {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }

    .header-right {
        width: 100%;
        justify-content: flex-end;
    }

    .notification-dropdown {
        width: 90vw;
        right: 5vw;
    }
}
/* Modal background */
.modal {
    display: none; /* hidden by default */
    position: fixed;
    z-index: 10001;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.4);
    justify-content: center;
    align-items: center;
}

/* Modal box */
.modal-content {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    width: 300px;
    text-align: center;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}

/* Buttons */
.modal-buttons {
    margin-top: 15px;
    display: flex;
    justify-content: space-around;
}

.modal-buttons button {
    padding: 8px 16px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
}

#confirmOk {
    background-color: #27ae60;
    color: white;
}

#confirmCancel {
    background-color: #e74c3c;
    color: white;
}
//* ---------- Main Content ---------- */
.main-content {
    margin-left: 250px;      /* Width of sidebar */
    padding: 20px;
    padding-bottom: 80px;    /* Reserve space for footer */
    transition: margin-left 0.3s;
}

/* Collapsed sidebar adjustment */
.sidebar.collapsed + .main-content {
    margin-left: 60px;
}

/* Responsive adjustment for mobile */
@media (max-width: 768px) {
    .main-content {
        margin-left: 0;
        padding-bottom: 120px; /* Extra space for footer on mobile */
    }
}

/* Footer */
footer {
    background: #2E7D32;
    color: white;
    text-align: center;
    padding: 15px;
    position: fixed;
    bottom: 0;
    width: 100%;
    z-index: 1000; /* keep it above content */
}

/* Add padding to main content to prevent overlap */
.main-content {
    margin-left: 250px; /* keep sidebar offset */
    padding: 20px;
    padding-bottom: 80px; /* equal or slightly more than footer height */
    transition: margin-left 0.3s;
}

/* When sidebar collapsed */
.sidebar.collapsed + .main-content {
    margin-left: 60px;
}


/* Dark Mode Footer */
body.dark-mode footer {
    background: #333;
    color: #eaeaea;
}

footer a {
    color: yellow;
    text-decoration: none;
    transition: color 0.3s ease;
}

footer a:hover {
    color: #fff;
}

body.dark-mode footer a {
    color: #ffd700;
}

body.dark-mode footer a:hover {
    color: #fff;
}

@media (max-width: 768px) {

    /* MAIN CONTENT */
    .main-content {
        margin-left: 0;
        padding: 15px;
    }

    /* HEADER STACK */
    .header-left,
    .header-right {
        flex-direction: row;
        justify-content: space-between;
        width: 100%;
    }

    /* NOTIFICATION DROPDOWN */
    .notificationDropdown {
        width: 95vw;
        right: 2.5vw;
        left: auto;
        top: 50px;
    }

    .notification-header,
    .notification-footer {
        text-align: center;
    }

    /* WIDGETS */
    .widgets {
        grid-template-columns: 1fr;
        gap: 15px;
    }

    /* MODAL */
    .modal {
        width: 95%;
        max-width: none;
    }
}
@media (max-width: 480px) {

    .widgets {
        grid-template-columns: 1fr;
    }

    .notificationDropdown {
        max-height: 70vh;
    }

    .modal {
        padding: 15px;
    }
}
@media (max-width: 600px) {
    .swal-popup-mobile {
        font-size: 16px !important;
    }
    .swal-title-mobile {
        font-size: 1.2rem !important;
    }
    .swal-content-mobile {
        font-size: 1rem !important;
    }
    .swal-confirm-mobile {
        padding: 10px 20px !important;
        font-size: 1rem !important;
    }
}
.feedback-container { max-width: 500px; margin: auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
    input, textarea { width: 100%; padding: 12px; margin: 10px 0; border-radius: 5px; border: 1px solid #ccc; }
    button { padding: 12px 20px; background: #2E7D32; color: #fff; border: none; border-radius: 5px; cursor: pointer; }
    button:hover { background: #1b5e20; }
    /* ===========================
   DARK MODE – FEEDBACK
=========================== */

/* Feedback container / page */
body.dark-mode .feedback-container,
body.dark-mode .feedback-card,
body.dark-mode .feedback-wrapper {
    background: #1e1e1e;
    color: #ffffff;
}

/* Headings */
body.dark-mode .feedback-container h1,
body.dark-mode .feedback-container h2,
body.dark-mode .feedback-container h3 {
    color: #ffffff;
}

/* Labels */
body.dark-mode .feedback-container label {
    color: #cccccc;
}

/* Inputs & textarea */
body.dark-mode .feedback-container input,
body.dark-mode .feedback-container textarea,
body.dark-mode .feedback-container select {
    background: #2a2a2a;
    color: #ffffff;
    border: 1px solid #444;
}

/* Placeholder text */
body.dark-mode .feedback-container input::placeholder,
body.dark-mode .feedback-container textarea::placeholder {
    color: #999;
}

/* Input focus */
body.dark-mode .feedback-container input:focus,
body.dark-mode .feedback-container textarea:focus,
body.dark-mode .feedback-container select:focus {
    border-color: #4caf50;
    box-shadow: 0 0 0 2px rgba(76, 175, 80, 0.25);
    outline: none;
}

/* Submit button */
body.dark-mode .feedback-container button,
body.dark-mode .feedback-container .btn-submit {
    background: #4caf50;
    color: #ffffff;
    border: none;
}

body.dark-mode .feedback-container button:hover,
body.dark-mode .feedback-container .btn-submit:hover {
    background: #43a047;
}

/* Cancel / secondary buttons */
body.dark-mode .feedback-container .btn-cancel {
    background: #333;
    color: #ccc;
}

body.dark-mode .feedback-container .btn-cancel:hover {
    background: #444;
}

/* Feedback modal */
body.dark-mode .feedback-modal,
body.dark-mode .modal.feedback-modal {
    background: rgba(0,0,0,0.7);
}

/* Modal content */
body.dark-mode .feedback-modal .modal-content {
    background: #1e1e1e;
    color: #fff;
    border: 1px solid #333;
}

/* Success / error messages */
body.dark-mode .feedback-success {
    background: rgba(76, 175, 80, 0.15);
    color: #4caf50;
}

body.dark-mode .feedback-error {
    background: rgba(244, 67, 54, 0.15);
    color: #f44336;
}
.readonly-input {
    background: #f1f1f1;
    color: #666;
    cursor: not-allowed;
}

body.dark-mode .readonly-input {
    background: #2a2a2a;
    color: #aaa;
}
/* MODERN TOAST UI */
.modern-toast {
    border-radius: 14px !important;
    padding: 14px 18px !important;
    font-size: 14px !important;
    font-weight: 500;
    backdrop-filter: blur(12px);
    box-shadow: 0 10px 30px rgba(0,0,0,.15);
}

/* SUCCESS */
.swal2-icon-success.modern-toast,
.swal2-success.modern-toast {
    background: linear-gradient(135deg, #22c55e, #16a34a) !important;
}

/* ERROR */
.swal2-icon-error.modern-toast,
.swal2-error.modern-toast {
    background: linear-gradient(135deg, #ef4444, #dc2626) !important;
}

/* WARNING */
.swal2-icon-warning.modern-toast {
    background: linear-gradient(135deg, #f59e0b, #d97706) !important;
}

/* MOBILE OPTIMIZATION */
@media (max-width: 600px) {
    .modern-toast {
        width: calc(100% - 30px) !important;
        margin: 10px auto !important;
        right: 0 !important;
        left: 0 !important;
    }
}


         ul { list-style: none; padding: 0; }
        
        li.unread { background-color: #e6f7ff; font-weight: bold; }
        .notif-message { flex-grow:1; }
        .notif-time { font-size:12px; color:#999; margin-left:10px; }
        .btn { cursor:pointer; padding:5px 10px; border:none; border-radius:5px; }
        .btn-read { background:#007bff; color:#fff; margin-right:5px; }
        .btn-delete { background:#dc3545; color:#fff; }
        .toast { position: fixed; top: 20px; right: 20px; background:#333; color:#fff; padding:10px 20px; border-radius:5px; opacity:0.9; z-index:9999; }
        .toast.success { background: #28a745; }
        .toast.error { background: #dc3545; }
        .toast.fade { opacity:0; transition: opacity 0.5s ease; }
        .back-btn { display:inline-block; padding:8px 15px; background:#2E7D32; color:white; border-radius:5px; text-decoration:none; margin-bottom:15px; }
    </style>
</head>



















