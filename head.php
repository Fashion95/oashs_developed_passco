<!DOCTYPE html>
<html lang="en">
<head>

    <!--<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">-->
    <title>Admin Dashboard</title>
    <link rel="icon" type="../assets/1.jpeg" href="../assets/OIP.jpeg">
    <link rel="stylesheet" href="../assets/css/fontawesome6.css">
    <link rel="stylesheet" href="styles1.css">
    <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
    <script defer src="script.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        body {
            /* display: flex;
            min-height: 100vh;
            background-color: #f8f9fa; */
            background: linear-gradient(135deg, #1a1a2e, #16213e);
            display: flex;
            justify-content: center;
            height: 100vh;
            font-family: 'Poppins', sans-serif;
            color: #fff;
        }
        .dashboard {
            display: flex;
            width: 100%;
        }
        .sidebar {
            width: 260px;
            background: #1f2b3a;
            color: white;
            padding: 20px;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.2);
        }
        .sidebar h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 1.8em;
            font-weight: bold;
        }
        .sidebar ul {
            list-style: none;
        }
        .sidebar ul li {
            margin: 15px 0;
        }
        .sidebar ul li a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 12px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            transition: 0.3s;
        }
        .sidebar ul li a i {
            margin-right: 10px;
        }
        .sidebar ul li a:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        .content {
                 flex-grow: 1;
                 margin-left: 260px;
                 padding: 30px;
                 min-width: 0;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }
        .header .icons {
            display: flex;
            gap: 15px;
        }
        .header .icons i {
            font-size: 20px;
            cursor: pointer;
            color: #1f2b3a;
            transition: 0.3s;
        }
        .header .icons i:hover {
            color: #2575fc;
        }
        .power-button {
            font-size: 24px;
            border: none;
            background: none;
            cursor: pointer;
            color: #e74c3c;
            transition: 0.3s;
        }
        .power-button:hover {
            color: #c0392b;
        }
        
        .stats1 {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        .stat-box1 {
            flex: 1;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0px 6px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            
        }
        .stat-box1 i {
            font-size: 30px;
            margin-bottom: 10px;
            color: blue;
        }
        .stat-box2 {
            flex: 1;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0px 6px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            
        }
        .stat-box2 i {
            font-size: 30px;
            margin-bottom: 10px;
            color: red;
        }
        .stat-box3 {
            flex: 1;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0px 6px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
           
        }
        .stat-box3 i {
            font-size: 30px;
            margin-bottom: 10px;
            color: #299f23ff;
        }
        .stat-box4 {
            flex: 1;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0px 6px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            
        }
        .stat-box4 i {
            font-size: 30px;
            margin-bottom: 10px;
            color:  #ffcc00;
        }

        .chart-container {
            margin-top: 20px;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0px 6px 10px rgba(0, 0, 0, 0.1);
        }
        /* 🔎 Stylish Search & Filter Bar */
.filter-section {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px;
    background: #1e1e2f;
    padding: 1rem;
    border-radius: 10px;
    margin-bottom: 1.5rem;
    box-shadow: 0px 4px 15px rgba(255, 204, 0, 0.1);
}

.filter-section input,
.filter-section select {
    padding: 0.7rem 1rem;
    border: 2px solid #444;
    border-radius: 8px;
    background: #2a2a3d;
    color: #fff;
    font-size: 1rem;
    outline: none;
    transition: all 0.3s ease;
}

.filter-section input::placeholder {
    color: #aaa;
}

.filter-section input:focus,
.filter-section select:focus {
    border-color: #ffcc00;
    box-shadow: 0px 0px 10px rgba(255, 204, 0, 0.4);
}

.filter-section select {
    cursor: pointer;
    color-scheme: dark;
}

.filter-section select option {
    background: #2a2a3d;
    color: #fff;
}

.filter-section .reset-btn {
    background: linear-gradient(135deg, #ffcc00, #ff9900);
    border: none;
    color: #222;
    font-weight: bold;
    padding: 0.7rem 1.2rem;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s ease;
}

.filter-section .reset-btn:hover {
    background: linear-gradient(135deg, #ff9900, #ff6600);
    transform: translateY(-2px);
}
/* 🌟 Subject Dropdown Styling (matches input boxes) */
.input-group select {
    width: 100%;
    padding: 0.8rem;
    border: 2px solid #444;
    border-radius: 8px;
    font-size: 1rem;
    background: #333;
    color: #fff;
    appearance: none; /* Removes default browser arrow */
    padding-left: 2.5rem;
    transition: all 0.3s ease;
    cursor: pointer;
}

.input-group select:focus {
    border-color: #ffcc00;
    outline: none;
    box-shadow: 0px 0px 12px rgba(255, 204, 0, 0.6);
}

.input-group select option {
    background: #222;
    color: #fff;
}

/* Add dropdown icon */
.input-group i.fa-book {
    position: absolute;
    left: 10px;
    top: 50%;
    transform: translateY(-50%);
    color: #ffcc00;
    font-size: 1.2rem;
}


        .task-manager {
            margin-top: 20px;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0px 6px 10px rgba(0, 0, 0, 0.1);
        }
        .task-manager ul {
            list-style: none;
            padding: 0;
        }
        .task-manager ul li {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
        }
        .task-manager button {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            border-radius: 5px;
        }
        @media (max-width: 768px) {
            .dashboard {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                position: relative;
                height: auto;
                text-align: center;
            }
            .sidebar ul li a {
                display: inline-block;
                margin: 5px;
            }
            .content {
                margin-left: 0;
            }
            .stats {
                flex-direction: column;
            }
        }
        .icon-container {
    position: relative;
    display: inline-block;
}

.badge {
    position: absolute;
    top: -5px;
    right: -10px;
    background: red;
    color: white;
    font-size: 12px;
    padding: 4px 6px;
    border-radius: 50%;
}
.power-button {
    font-size: 24px;
    border: none;
    background: none;
    cursor: pointer;
    color: #e74c3c;
    transition: color 0.3s ease-in-out, transform 0.2s ease-in-out;
}

.power-button:hover {
    color: #c0392b;
    transform: scale(1.1);
}

.container {
            background: #222;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0px 10px 40px rgba(0, 0, 0, 0.4);
            max-width: 600px;
            width: 100%;
            text-align: center;
        }
        .container h2 {
            font-size: 2rem;
            font-weight: bold;
            color: #ffcc00;
            margin-bottom: 1.5rem;
        }
        .input-group {
            text-align: left;
            margin-bottom: 1rem;
            position: relative;
        }
        .input-group label {
            font-weight: 600;
            color: #ddd;
            display: block;
            margin-bottom: 0.3rem;
        }
        .input-group input, .input-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #444;
            border-radius: 8px;
            font-size: 1rem;
            background: #333;
            color: #fff;
            transition: all 0.3s ease;
        }
        .input-group input:focus, .input-group textarea:focus {
            border-color: #ffcc00;
            outline: none;
            box-shadow: 0px 0px 12px rgba(255, 204, 0, 0.6);
        }
        .toggle-buttons {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
        }
        .toggle-btn {
            flex: 1;
            padding: 0.8rem;
            border: none;
            cursor: pointer;
            font-weight: bold;
            border-radius: 8px;
            background: #444;
            color: #ffcc00;
            transition: 0.3s;
        }
        .toggle-btn.active {
            background: #ffcc00;
            color: #222;
        }
        .send-btn {
            background: linear-gradient(135deg, #ffcc00, #ff9900);
            color: #222;
            font-weight: bold;
            padding: 0.9rem;
            width: 100%;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
            font-size: 1.1rem;
        }
        .send-btn:hover {
            background: linear-gradient(135deg, #ff9900, #ff6600);
        }
        .search-bar {
            display: flex;
            align-items: center;
            background: #333;
            padding: 0.5rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        .search-bar input {
            border: none;
            background: none;
            color: #fff;
            flex: 1;
            font-size: 1rem;
            outline: none;
            padding-left: 0.5rem;
        }
        .search-bar i {
            color: #ffcc00;
        }
        .recipient-list {
            text-align: left;
            max-height: 150px;
            overflow-y: auto;
            background: #333;
            padding: 0.5rem;
            border-radius: 8px;
        }
        .recipient-list label {
            display: block;
            padding: 0.3rem 0;
        }
        .home-link {
            display: block;
            margin-top: 1.5rem;
            color: #ffcc00;
            font-weight: bold;
            text-decoration: none;
        }
        .home-link:hover {
            text-decoration: underline;
        }
        .container {
            background: #222;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0px 10px 40px rgba(0, 0, 0, 0.4);
            max-width: 500px;
            width: 100%;
            text-align: center;
        }
        .container h2 {
            font-size: 2rem;
            font-weight: bold;
            color: #ffcc00;
            margin-bottom: 1.5rem;
        }
        .input-group {
            text-align: left;
            margin-bottom: 1.2rem;
            position: relative;
        }
        .input-group label {
            font-weight: 600;
            color: #ddd;
            display: block;
            margin-bottom: 0.3rem;
        }
        .input-group input {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #444;
            border-radius: 8px;
            font-size: 1rem;
            background: #333;
            color: #fff;
            transition: all 0.3s ease;
            padding-left: 2.5rem;
        }
        .input-group input:focus {
            border-color: #ffcc00;
            outline: none;
            box-shadow: 0px 0px 12px rgba(255, 204, 0, 0.6);
        }
        .input-group i {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #ffcc00;
            font-size: 1.2rem;
        }
        .drag-drop {
            border: 2px dashed #ffcc00;
            padding: 1.5rem;
            border-radius: 10px;
            text-align: center;
            cursor: pointer;
            margin-bottom: 1.2rem;
        }
        .drag-drop:hover {
            background: rgba(255, 204, 0, 0.1);
        }
        .upload-btn {
            background: linear-gradient(135deg, #ffcc00, #ff9900);
            color: #222;
            font-weight: bold;
            padding: 0.9rem;
            width: 100%;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
            font-size: 1.1rem;
        }
        .upload-btn:hover {
            background: linear-gradient(135deg, #ff9900, #ff6600);
        }
        .progress-bar {
            display: none;
            width: 100%;
            background: #444;
            border-radius: 5px;
            overflow: hidden;
            margin-top: 10px;
        }
        .progress-bar div {
            height: 10px;
            width: 0;
            background: #ffcc00;
            transition: width 0.3s;
        }
        .message {
            color: #28a745;
            font-weight: bold;
            margin-top: 1.5rem;
            display: none;
            font-size: 1.2rem;
        }
        .container {
            background: #222;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0px 10px 40px rgba(0, 0, 0, 0.4);
            max-width: 800px;
            width: 100%;
            text-align: center;
        }
        .container h2 {
            font-size: 2rem;
            font-weight: bold;
            color: #ffcc00;
            margin-bottom: 1.5rem;
        }
        .table-container {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
            background: #333;
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            padding: 1rem;
            border-bottom: 2px solid #444;
            text-align: left;
            color: #fff;
        }
        th {
            background: #ffcc00;
            color: #222;
        }
        .download-btn {
            background: linear-gradient(135deg, #ffcc00, #ff9900);
            color: #222;
            font-weight: bold;
            padding: 0.6rem 1rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }
        .download-btn:hover {
            background: linear-gradient(135deg, #ff9900, #ff6600);
        }
        .index-link {
            display: block;
            margin-top: 1.5rem;
            color: #ffcc00;
            font-weight: bold;
            text-decoration: none;
        }
        .index-link:hover {
            text-decoration: underline;
        }
        .container {
            background: #222;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0px 10px 40px rgba(0, 0, 0, 0.4);
            max-width: 800px;
            margin: auto;
        }
        .container h2 {
            font-size: 2rem;
            font-weight: bold;
            color: #ffcc00;
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .search-bar {
            display: flex;
            align-items: center;
            background: #333;
            padding: 0.8rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        .search-bar input {
            width: 100%;
            background: transparent;
            border: none;
            color: #fff;
            outline: none;
            font-size: 1rem;
            padding-left: 10px;
        }
        .search-bar i {
            color: #ffcc00;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background: #ffcc00;
            color: #222;
        }
        tr:nth-child(even) {
            background: #333;
        }
        .actions button {
            background: #ff9900;
            border: none;
            color: #222;
            padding: 5px 10px;
            margin: 2px;
            border-radius: 5px;
            cursor: pointer;
        }
        .actions button:hover {
            background: #ff6600;
        }
        * CSS - settings.css */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
}

.main-content {
    padding: 20px;
    max-width: 800px;
    margin: auto;
    background: white;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    border-radius: 10px;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 20px;
}

.settings-form input {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 5px;
}

.save-btn {
    background-color: #2E7D32;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.toggle-switch {
    display: flex;
    align-items: center;
    cursor: pointer;
}

.toggle-switch input {
    display: none;
}

.toggle-switch .slider {
    width: 40px;
    height: 20px;
    background: gray;
    border-radius: 10px;
    position: relative;
    transition: 0.3s;
}

.toggle-switch input:checked + .slider {
    background: #2E7D32;
}

.slider.round {
    border-radius: 20px;
}

.footer {
    text-align: center;
    background: #2E7D32;
    color: white;
    padding: 15px;
    position: fixed;
    bottom: 0;
    width: 100%;
}

.footer-link {
    color: yellow;
    text-decoration: none;
}

/* Toast styling */
.toast{
    position: fixed;
    top: 20px;
    right: 20px;
    background: #28a745;
    color: #fff;
    padding: 14px 18px;
    border-radius: 8px;
    display: none;
    z-index: 9999;
    box-shadow: 0 6px 15px rgba(0,0,0,.2);
    font-weight: 600;
}

/* Form elements */
form input, form select, form textarea {
    width: 100%;
    padding: 12px 14px;
    margin-bottom: 16px;
    border-radius: 8px;
    border: 1px solid #d1d9e6;
    font-size: 14px;
}

form button {
    width: 100%;
    padding: 14px;
    background: #007bff;
    border: none;
    border-radius: 10px;
    color: #fff;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

form button:hover {
    background: #0056b3;
}

/* Responsive */
@media (max-width:600px){
    form{ padding:25px 15px;}
}
//* FEEDBACK VIEW */
.feedback-view {
    max-width: 1100px;
    margin: auto;
    padding: 20px;
}

.feedback-view h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #2e7d32;
}

/* GRID */
.feedback-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 15px;
}

/* CARD */
.feedback-card {
    background: #fff;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

/* HEADER */
.feedback-header {
    display: flex;
    flex-direction: column;
    margin-bottom: 8px;
}

.feedback-header span {
    font-size: 0.85rem;
    color: #666;
}

/* MESSAGE */
.feedback-message {
    font-size: 0.95rem;
    line-height: 1.4;
    color: #333;
    margin: 10px 0;
}

/* TIME */
.feedback-time {
    font-size: 0.75rem;
    color: #888;
    text-align: right;
}

/* EMPTY STATE */
.empty {
    text-align: center;
    color: #777;
    font-size: 1rem;
}

/* DARK MODE */
body.dark-mode .feedback-card {
    background: #1f1f1f;
    color: #ddd;
    box-shadow: 0 4px 12px rgba(0,0,0,0.4);
}

body.dark-mode .feedback-header span,
body.dark-mode .feedback-time {
    color: #aaa;
}

body.dark-mode .feedback-message {
    color: #e0e0e0;
}

/* ----------------- Modern Feedback Styles ----------------- */
.feedback-header-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.feedback-search input {
    padding: 10px 12px;
    width: 250px;
    border-radius: 12px;
    border: 1px solid #ccc;
    font-size: 14px;
}

.feedback-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 18px;
}

.feedback-card {
    background: #fff;
    padding: 16px;
    border-radius: 12px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.05);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: transform 0.2s ease;
}

.feedback-card.unread {
    border-left: 5px solid #2563eb; /* Highlight unread */
}

.feedback-card:hover {
    transform: translateY(-2px);
}

.feedback-top {
    display: flex;
    justify-content: space-between;
    margin-bottom: 12px;
    font-size: 14px;
    color: #334155;
}

.feedback-message {
    font-size: 15px;
    color: #475569;
    margin-bottom: 12px;
}

.feedback-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.feedback-footer small {
    color: #94a3b8;
}

.actions button {
    margin-left: 6px;
    padding: 6px 12px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 500;
    transition: all 0.2s ease;
}

.actions .read-btn {
    background: #2563eb;
    color: #fff;
}

.actions .read-btn:hover {
    background: #1e40af;
}

.actions .delete-btn {
    background: #ef4444;
    color: #fff;
}

.actions .delete-btn:hover {
    background: #b91c1c;
}

.empty {
    font-size: 16px;
    color: #94a3b8;
    text-align: center;
    margin-top: 40px;
}
    </style>
</head>