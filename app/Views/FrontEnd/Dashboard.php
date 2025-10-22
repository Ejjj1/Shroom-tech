
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShroomTech Dashboard - Hiyas Urban Mushroom Farm</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <style>
        /* ===== RESET & BASE STYLES ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #064e3b 0%, #065f46 25%, #047857 50%, #059669 75%, #10b981 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }
        
        /* ===== LAYOUT ===== */
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }
        
        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 320px;
            backdrop-filter: blur(24px);
            background: linear-gradient(135deg, #064e3b 0%, #065f46 25%, #047857 50%, #059669 75%, #10b981 100%);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            padding: 24px;
            position: fixed;
            height: 100vh;
            z-index: 50;
            transition: transform 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        /* Logo section */
        .logo-container {
            position: relative;
            margin-bottom: 40px;
        }
        
        .logo-button {
            display: flex;
            align-items: center;
            gap: 16px;
            width: 100%;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
        }
        
        .logo-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #059669, #10b981, #34d399);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 20px;
        }
        
        .logo-text h2 {
            font-size: 20px;
            font-weight: bold;
            color: #ffffffff;
            text-align: left;
        }
        
        .logo-text p {
            font-size: 14px;
            color: #ffffffff;
            text-align: left;
        }
        
        .logo-dropdown {
            position: absolute;
            left: 0;
            margin-top: 8px;
            width: 160px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
            overflow: hidden;
            z-index: 50;
            display: none;
        }
        
        .logo-dropdown.visible {
            display: block;
        }
        
        .logo-dropdown a {
            display: block;
            padding: 8px 16px;
            color: #060606ff;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        
        .logo-dropdown a:hover {
            background: #ef4444;
            color: white;
        }
        
        /* Navigation */
        .nav-menu {
            list-style: none;
        }
        
        .nav-menu li {
            margin-bottom: 8px;
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #ffffffff;
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .nav-link:hover {
          background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(52, 211, 153, 0.1));
          color: #059669;
          transform: translateX(6px);
          border-color: rgba(16, 185, 129, 0.2);
          box-shadow: 0 4px 12px rgba(16, 185, 129, 0.15);
        }
        
        .nav-link.active {
          background: linear-gradient(135deg, #059669, #10b981, #34d399);
          color: white;
          box-shadow: 
          0 10px 25px rgba(16, 185, 129, 0.3),
          inset 0 1px 0 rgba(255, 255, 255, 0.2);
          border-color: rgba(255, 255, 255, 0.2);
        }
        
        .nav-icon {
            font-size: 20px;
            width: 24px;
            text-align: center;
        }
        
        /* System status */
        .system-status {
            margin-top: 32px;
            padding: 16px;
            background: #ecfdf5;
            border-radius: 12px;
            border: 2px solid #10b981;
        }
        
        .status-header {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
        }
        
        .status-indicator {
            width: 10px;
            height: 10px;
            background: #10b981;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        .status-header span {
            font-weight: 600;
            color: #000000ff;
        }
        
        .status-details {
            font-size: 14px;
            color: #6b7280;
        }
        
        .status-details div {
            margin: 2px 0;
        }
        
        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: 320px;
            flex: 1;
            transition: all 0.3s ease;
            min-height: 100vh;
            max-height: 100vh; 
            overflow-y: auto;
        }
        
        /* Header */
        .header {
            backdrop-filter: blur(24px);
            padding: 12px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 40;
        }
        
        /* ===== MENU TOGGLE - FIXED ===== */
        .menu-toggle {
            font-size: 24px;
            color: #6b7280;
            background: none;
            border: none;
            cursor: pointer;
            padding: 8px;
            border-radius: 8px;
            transition: all 0.2s ease;
            position: relative;
            z-index: 70;
        }

        .menu-toggle:hover {
            background: #f3f4f6;
            color: #374151;
            transform: scale(1.1);
        }

        .menu-toggle:active {
            transform: scale(0.95);
        }
        
        .page-title {
            font-size: 24px;
            font-weight: bold;
            color: #ffffffff;
        }
        
        .farm-name {
            font-size: 14px;
            color: #ffffffff;
        }
        
        /* ===== CONTENT SECTIONS ===== */
        .content-section {
            display: none;
            animation: fadeIn 0.3s ease-in-out;
        }
        
        .content-section.active {
            display: block;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .section-content {
            padding: 12px;
            max-height: calc(100vh - 70px);
            overflow-y: auto;
        }

        /* ===== CRUD MANAGEMENT SECTION ===== */
        .crud-management-section {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(32px);
            border-radius: 20px;
            padding: 28px;
            box-shadow: 
                0 25px 50px rgba(0, 0, 0, 0.1),
                0 0 0 1px rgba(16, 185, 129, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(16, 185, 129, 0.15);
            margin-bottom: 20px;
        }
        
        .crud-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }
        
        .crud-title-main {
            font-size: 24px;
            font-weight: bold;
            color: #1f2937;
        }
        
        .add-user-btn {
            background: linear-gradient(135deg, #059669, #10b981);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .add-user-btn:hover {
            background: linear-gradient(135deg, #047857, #059669);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
        }
        
        .users-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .users-table th {
            background: linear-gradient(135deg, #059669, #10b981);
            color: white;
            padding: 16px;
            text-align: left;
            font-weight: 600;
        }
        
        .users-table td {
            padding: 16px;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .users-table tr:hover {
            background: #f9fafb;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        
        .edit-btn, .delete-btn {
            padding: 8px 16px;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .edit-btn {
            background: #3b82f6;
            color: white;
        }
        
        .edit-btn:hover {
            background: #2563eb;
            transform: translateY(-1px);
        }
        
        .delete-btn {
            background: #ef4444;
            color: white;
        }
        
        .delete-btn:hover {
            background: #dc2626;
            transform: translateY(-1px);
        }
        
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .modal.active {
            display: flex;
        }
        
        .modal-content {
            background: white;
            padding: 32px;
            border-radius: 16px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }
        
        .modal-title {
            font-size: 20px;
            font-weight: bold;
            color: #1f2937;
        }
        
        .close-modal {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #6b7280;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #374151;
        }
        
        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.2s ease;
        }
        
        .form-input:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
            outline: none;
        }
        
        .form-actions {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            margin-top: 24px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #059669, #10b981);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #047857, #059669);
            transform: translateY(-1px);
        }
        
        .btn-secondary {
            background: #6b7280;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .btn-secondary:hover {
            background: #4b5563;
            transform: translateY(-1px);
        }

        
        /* ===== MONITORING GRID ===== */
        .monitoring-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-bottom: 32px;
            min-height: 40vh;
        }
        
        .metric-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(24px);
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .metric-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 32px 64px -12px rgba(0, 0, 0, 0.35);
        }
        
        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        
        .card-icon {
            width: 64px;
            height: 64px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            font-weight: bold;
            box-shadow: 
                0 8px 20px rgba(0, 0, 0, 0.15),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
        }
        
        .temp-icon {
          background: linear-gradient(135deg, #f87171, #fb923c, #fbbf24);
        }
        
        .humidity-icon {
          background: linear-gradient(135deg, #06b6d4, #3b82f6, #6366f1);
        }
        
        .co2-icon {
          background: linear-gradient(135deg, #10b981, #34d399, #6ee7b7);
        }
        
        .light-icon {
          background: linear-gradient(135deg, #fbbf24, #f59e0b, #d97706);
        }
        
        .status-badge {
          padding: 6px 14px;
          border-radius: 20px;
          font-size: 12px;
          font-weight: 600;
          text-transform: uppercase;
          letter-spacing: 0.5px;
          box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .status-optimal {
          background: linear-gradient(135deg, #d1fae5, #a7f3d0);
          color: #064e3b;
          border: 2px solid #10b981;
          box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
        }
        
        .status-elevated {
          background: linear-gradient(135deg, #fef3c7, #fde68a);
          color: #92400e;
          border: 2px solid #f59e0b;
          box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2);
        }
        
        .status-critical {
          background: linear-gradient(135deg, #fecaca, #fca5a5);
          color: #991b1b;
          border: 2px solid #ef4444;
          box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
        }
        
        .status-low {
          background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
          color: #312e81;
          border: 2px solid #6366f1;
          box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);
        }
        
        .metric-value {
            font-size: 48px;
            font-weight: bold;
            background: linear-gradient(135deg, #064e3b, #059669, #10b981);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 16px;
            text-shadow: 0 2px 4px rgba(16, 185, 129, 0.1);
        }
        
        .metric-range {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 8px;
        }
        
        .metric-updated {
            font-size: 12px;
            color: #9ca3af;
        }
        
         /* ===== NEW CONTROLS SECTION ===== */
        .controls-container {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(32px);
            border-radius: 20px;
            padding: 28px;
            box-shadow: 
                0 25px 50px rgba(0, 0, 0, 0.1),
                0 0 0 1px rgba(16, 185, 129, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(16, 185, 129, 0.15);
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
        }
        
        .controls-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #1f2937;
        }
        
        .controls-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 16px;
        }
        
        .control-button {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 20px;
            border: 2px solid;
            border-radius: 16px;
            background: white;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            position: relative;
            overflow: hidden;
        }
        
        .control-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        
        .control-button:active {
            transform: scale(0.95);
        }
        
        .control-button .icon {
            font-size: 24px;
        }
        
        .control-button .status {
            font-size: 14px;
            opacity: 0.8;
        }
        
       .fogger-button {
        border-color: #cbd5e1;
        color: #64748b;
        background: #f8fafc;
      }

      .fogger-button.active {
          background: #3b82f6;
          color: white;
          border-color: #3b82f6;
      }

      .exhaust-button {
          border-color: #cbd5e1;
          color: #64748b;
          background: #f8fafc;
      }

      .exhaust-button.active {
          background: #ef4444;
          color: white;
          border-color: #ef4444;
      }
        
        /* Auto Mode Toggle */
        .auto-mode-container {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 16px;
            padding: 12px;
            background: #f9fafb;
            border-radius: 8px;
            font-size: 14px;
            color: #6b7280;
        }
        
        .auto-toggle {
            width: 40px;
            height: 22px;
            background: #d1d5db;
            border-radius: 22px;
            position: relative;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .auto-toggle.active {
            background: #10b981;
        }

        .auto-toggle::after {
            content: '';
            position: absolute;
            top: 2px;
            left: 2px;
            width: 18px;
            height: 18px;
            background: white;
            border-radius: 50%;
            transition: transform 0.35s cubic-bezier(0.25, 1.5, 0.5, 1);
        }

        .auto-toggle.active::after {
            transform: translateX(18px);
        }
        
        /* ===== ANALYTICS SECTION ===== */
        .analytics-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
            margin-bottom: 32px;
        }

        .date-picker {
          display: inline-flex;
          align-items: center;
          gap: 15px;
          padding: 20px 24px;
          background: #ffffff;
          border-radius: 12px;
          box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
          margin-bottom: 20px;
        }


        .date-picker label {
          font-weight: 600;
          color: #2c5f4f;
          font-size: 15px;
          white-space: nowrap;
        }

        .date-picker input[type="date"] {
          padding: 10px 16px;
          border: 2px solid #e0e0e0;
          border-radius: 8px;
          font-size: 15px;
          color: #333;
          background: #fafafa;
          transition: all 0.3s ease;
          font-family: inherit;
          width: 180px;
        }

        .date-picker input[type="date"]:focus {
            outline: none;
            border-color: #4CAF50;
            box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
        }

        .date-picker input[type="date"]:hover {
          border-color: #4CAF50;
          background: #ffffff;
        }

        .date-picker input[type="date"]:focus {
            outline: none;
            border-color: #4CAF50;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(76, 175, 80, 0.1);
        }

        /* Custom calendar icon styling */
        .date-picker input[type="date"]::-webkit-calendar-picker-indicator {
            cursor: pointer;
            filter: invert(46%) sepia(13%) saturate(1089%) hue-rotate(106deg) brightness(95%) contrast(88%);
            padding: 4px;
        }

        .date-picker input[type="date"]::-webkit-calendar-picker-indicator:hover {
            filter: invert(51%) sepia(78%) saturate(449%) hue-rotate(74deg) brightness(96%) contrast(91%);
        }


        .date-picker button {
            padding: 10px 28px;
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            white-space: nowrap;
            box-shadow: 0 2px 6px rgba(76, 175, 80, 0.3);
        }


        .date-picker button:hover {
          background: linear-gradient(135deg, #45a049 0%, #3d8b40 100%);
          transform: translateY(-2px);
          box-shadow: 0 4px 12px rgba(76, 175, 80, 0.4);
        }

        .date-picker button:active {
          transform: translateY(0);
          box-shadow: 0 2px 6px rgba(76, 175, 80, 0.3);
        }

        /* Custom date input styling */
        .date-picker input[type="date"]::-webkit-calendar-picker-indicator {
            background: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%2310b981'%3e%3cpath fill-rule='evenodd' d='M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z' clip-rule='evenodd'/%3e%3c/svg%3e") no-repeat;
            background-size: 16px;
            width: 16px;
            height: 16px;
            cursor: pointer;
        }

        .chart-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(24px);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.2);
            height: 400px;
        }
        
        .chart-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #1f2937;
        }
        
        .chart-canvas {
            position: relative;
            height: calc(100% - 60px);
            width: 100%;
        }

        /* ===== ALERTS SECTION ===== */
        .alerts-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(24px);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .alerts-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #1f2937;
        }
        
        .alert-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px;
            margin: 12px 0;
            border-radius: 12px;
            border-left: 4px solid;
            transition: transform 0.2s ease;
        }
        
        .alert-item:hover {
            transform: translateX(4px);
        }
        
        .alert-warning {
            border-left-color: #f59e0b;
            background: #fffbeb;
        }
        
        .alert-success {
            border-left-color: #10b981;
            background: #ecfdf5;
        }
        
        .alert-info {
            border-left-color: #f87171;
            background: #fef2f2;
        }
        
        .alert-teal {
            border-left-color: #14b8a6;
            background: #f0fdfa;
        }
        
        .alert-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 14px;
        }
        
        .alert-warning .alert-icon {
            background: #f59e0b;
        }
        
        .alert-success .alert-icon {
            background: #10b981;
        }
        
        .alert-info .alert-icon {
            background: #f87171;
        }
        
        .alert-teal .alert-icon {
            background: #14b8a6;
        }
        
        .alert-content .title {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 4px;
        }
        
        .alert-content .time {
            font-size: 12px;
            color: #6b7280;
        }
        .alert-empty {
          text-align: center;
          padding: 2rem;
          color: #666;
          background-color: #f5f5f5;
          border-radius: 6px;
          margin: 1rem 0;
          font-style: italic;
        }

        .alert-empty-icon {
          font-size: 2rem;
          margin-bottom: 0.5rem;
        }

        /* ===== NOTIFICATION SYSTEM ===== */
        .notification-container {
            position: relative;
            display: inline-block;
        }
        
        .notification-bell {
            background: none;
            border: none;
            font-size: 1.8rem;
            cursor: pointer;
            position: relative;
            color: #333;
            transition: transform 0.2s ease;
        }
        
        .notification-bell:hover {
            transform: scale(1.1);
        }
        
        .notification-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #e63946;
            color: #fff;
            font-size: 0.7rem;
            font-weight: bold;
            padding: 2px 6px;
            border-radius: 50%;
            display: inline-block;
        }
        
        .hidden {
            display: none !important;
        }
        
        .notification-dropdown {
            position: absolute;
            top: 45px;
            right: 0;
            width: 320px;
            max-height: 400px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
            overflow-y: auto;
            display: none;
            z-index: 1000;
            animation: fadeIn 0.1s ease-in-out;
        }
        
        .notification-dropdown.active {
            display: block;
        }
        
        .notification-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            background: #f9f9f9;
            border-radius: 10px 10px 0 0;
        }
        
        .notification-title {
            font-size: 1rem;
            font-weight: bold;
            color: #333;
        }
        
        .mark-all-read {
            background: none;
            border: none;
            color: #0077cc;
            font-size: 0.9rem;
            cursor: pointer;
            transition: color 0.2s ease;
        }
        
        .mark-all-read:hover {
            color: #005fa3;
        }
        
        .notification-list {
            max-height: 350px;
            overflow-y: auto;
        }
        
        .notification-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 15px;
            border-bottom: 1px solid #f1f1f1;
            transition: background 0.2s ease;
        }
        
        .notification-item.fresh,
        .alert-item.fresh {
            background-color: rgba(76, 175, 80, 0.15);
            border-left: 4px solid #4CAF50;
            animation: pulseHighlight 1s ease-in-out infinite alternate;
        }

        @keyframes pulseHighlight {
            from { background-color: rgba(76, 175, 80, 0.25); }
            to   { background-color: rgba(76, 175, 80, 0.15); }
        }

        .notification-item:hover {
            background: #f7f7f7;
        }
        
        .notification-icon {
            font-size: 1.4rem;
        }
        
        .notification-content {
            flex: 1;
        }
        
        .notification-message {
            font-size: 0.9rem;
            color: #333;
        }
        
        .notification-time {
            font-size: 0.75rem;
            color: #777;
        }
        
        .notification-empty {
            text-align: center;
            padding: 30px 15px;
            color: #aaa;
            font-size: 0.9rem;
        }
        
        .notification-empty-icon {
            font-size: 2rem;
            margin-bottom: 8px;
        }

        .notification-count.pulse {
          animation: heartbeat 2s infinite;
        }

               .admin-container {
            display: flex;
            min-height: 100vh;
        }

        .admin-sidebar {
            width: 250px;
            background-color: #1e293b;
            color: white;
            padding: 20px 0;
        }

        .admin-sidebar h2 {
            padding: 0 20px 20px;
            border-bottom: 1px solid #334155;
            margin-bottom: 20px;
        }

        .admin-nav {
            list-style: none;
        }

        .admin-nav-item {
            padding: 12px 20px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .admin-nav-item:hover, .admin-nav-item.active {
            background-color: #334155;
        }

        .admin-main {
            flex: 1;
            padding: 20px;
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e2e8f0;
        }

        .admin-title {
            font-size: 24px;
            font-weight: 600;
            color: #1e293b;
        }

        /* User Management Section */
        .admin-content-section {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .admin-section-content {
            padding: 20px;
        }

        .admin-crud-management-section {
            width: 100%;
        }

        .admin-crud-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .admin-add-user-btn {
            background-color: #10b981;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .admin-add-user-btn:hover {
            background-color: #059669;
        }

        /* Loading State */
        .admin-loading-state {
            text-align: center;
            padding: 40px;
        }

        .admin-loading-spinner {
            border: 3px solid #f3f4f6;
            border-top: 3px solid #10b981;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: admin-spin 1s linear infinite;
            margin: 0 auto 16px;
        }

        @keyframes admin-spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .admin-loading-text {
            color: #6b7280;
        }

        /* Empty State */
        .admin-empty-state {
            display: none;
            text-align: center;
            padding: 40px;
            color: #6b7280;
            background: #f9fafb;
            border-radius: 8px;
            margin: 20px 0;
        }

        /* Users Table */
        .admin-users-table {
            width: 100%;
            border-collapse: collapse;
            display: none;
        }

        .admin-users-table th {
            background-color: #f8fafc;
            padding: 12px 15px;
            text-align: left;
            font-weight: 600;
            color: #475569;
            border-bottom: 1px solid #e2e8f0;
        }

        .admin-users-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #e2e8f0;
        }

        .admin-users-table tbody tr:hover {
            background-color: #f8fafc;
        }

        .admin-status-active {
            color: #10b981;
            font-weight: 500;
        }

        .admin-status-inactive {
            color: #ef4444;
            font-weight: 500;
        }

        .admin-action-buttons {
            display: flex;
            gap: 8px;
        }

        .admin-action-btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .admin-edit-btn {
            background-color: #3b82f6;
            color: white;
        }

        .admin-edit-btn:hover {
            background-color: #2563eb;
        }

        .admin-delete-btn {
            background-color: #ef4444;
            color: white;
        }

        .admin-delete-btn:hover {
            background-color: #dc2626;
        }

        /* Pagination */
        .admin-pagination {
            display: none;
            justify-content: center;
            align-items: center;
            gap: 16px;
            margin-top: 20px;
            padding: 16px;
        }

        .admin-pagination-btn {
            padding: 8px 16px;
            background: #f3f4f6;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .admin-pagination-btn:hover:not(:disabled) {
            background: #e5e7eb;
        }

        .admin-pagination-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .admin-page-info {
            color: #6b7280;
        }

       /* USER MANAGEMENT MODAL - UNIQUE STYLES */
        .user-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 10000;
            align-items: center;
            justify-content: center;
        }

        .user-modal.active {
            display: flex;
        }

        .user-modal-content {
            background: white;
            border-radius: 12px;
            width: 90%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .user-modal-header {
            padding: 24px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .user-modal-title {
            font-size: 20px;
            font-weight: 700;
            color: #111827;
        }

        .user-close-btn {
            background: none;
            border: none;
            font-size: 28px;
            color: #6b7280;
            cursor: pointer;
            line-height: 1;
            padding: 0;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            transition: all 0.2s;
        }

        .user-close-btn:hover {
            background: #f3f4f6;
            color: #111827;
        }

        .user-modal-body {
            padding: 24px;
        }

        .user-form-group {
            margin-bottom: 20px;
        }

        .user-form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #374151;
            font-size: 14px;
        }

        .user-form-input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.2s;
        }

        .user-form-input:focus {
            outline: none;
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }

        .user-form-help {
            display: block;
            margin-top: 4px;
            color: #6b7280;
            font-size: 12px;
        }

        .user-form-actions {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            padding: 20px 24px;
            border-top: 1px solid #e5e7eb;
        }

        .user-btn-secondary {
            padding: 10px 20px;
            background: #f3f4f6;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .user-btn-secondary:hover {
            background: #e5e7eb;
        }

        .user-btn-primary {
            padding: 10px 20px;
            background: #10b981;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .user-btn-primary:hover {
            background: #059669;
        }

        .user-btn-danger {
            padding: 10px 20px;
            background: #ef4444;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .user-btn-danger:hover {
            background: #dc2626;
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 16px;
            margin-top: 20px;
            padding: 16px;
        }

        .pagination-btn {
            padding: 8px 16px;
            background: #f3f4f6;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .pagination-btn:hover:not(:disabled) {
            background: #e5e7eb;
        }

        .pagination-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* ===== HEARTBEAT ANIMATION ===== */
        @keyframes heartbeat {
          0% { transform: scale(1); }
          25% { transform: scale(1.3); }
          50% { transform: scale(1); }
          75% { transform: scale(1.3); }
          100% { transform: scale(1); }
        }

        .heartbeat {
          animation: heartbeat 0.6s ease-in-out;
        }

        .notification-count {
          transition: all 0.3s ease;
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
            }
            
            .sidebar {
                transform: translateX(-100%);
                z-index: 60;
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .monitoring-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }
            
            .analytics-grid {
                grid-template-columns: 1fr;
            }
            
            .header {
                padding: 12px 16px;
            }
            
            .page-title {
                font-size: 20px;
            }
            
            .farm-name {
                font-size: 12px;
            }

            .date-picker {
                flex-wrap: wrap;
                gap: 12px;
                }
            
            .date-picker label {
                width: 100%;
            }
            
            .date-picker input[type="date"] {
                flex: 1;
                max-width: none;
                min-width: 0;
            }
            
            .date-picker button {
                flex: 1;
                min-width: 120px;
            }
          }

        @media (min-width: 769px) {
            .menu-toggle {
                display: none;
            }
            
            .sidebar {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 320px;
            }
        }

        @media (max-width: 1024px) {
            .analytics-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .date-picker {
                padding: 16px;
            }
            
            .date-picker input[type="date"],
            .date-picker button {
                width: 100%;
            }
        }
        
        /* ===== ENHANCED ANIMATIONS ===== */
        @keyframes slideInFromLeft {
            from {
                transform: translateX(-100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <nav class="sidebar" id="sidebar">
            <div class="logo-container">
                <!-- Mushroom Button -->
                <button id="logoMenuButton" class="logo-button">
                    <div class="logo-icon"> 🍄 </div>
                    <div class="logo-text">
                        <h2><?= session()->get('First_Name') ?></h2>
                        <p>IoT Farm Monitor</p>
                    </div>
                </button>
                <!-- Dropdown -->
                <div id="logoDropdown" class="logo-dropdown">
                    <a href="<?= base_url('logout') ?>">🚪 Logout</a>
                </div>
            </div>
              
            <!-- Navigation Menu -->
            <ul class="nav-menu">
                <li>
                    <a href="#monitoring" class="nav-link active" data-section="monitoring">
                        <span class="nav-icon">📊</span>
                        <span>Live Monitoring</span>
                    </a>
                </li>
                <li>
                    <a href="#analytics" class="nav-link" data-section="analytics">
                        <span class="nav-icon">📈</span>
                        <span>Data Analytics</span>
                    </a>
                </li>
                <li>
                    <a href="#alerts" class="nav-link" data-section="alerts">
                        <span class="nav-icon">🚨</span>
                        <span>Alerts & History</span>
                    </a>
                </li>
                 <li>
                    <a href="#usermanagement" class="nav-link" data-section="usermanagement">
                        <span class="nav-icon">👥</span>
                        <span>User Management</span>
                    </a>
                </li>
            </ul>
            
            <!-- System Status -->
            <div class="system-status">
                <div class="status-header">
                    <div class="status-indicator"></div>
                    <span>System Status</span>
                </div>
                <div class="status-details">
                    <div>Uptime: 99.2%</div>
                    <div>Last sync: -- ago</div>
                </div>
            </div>
        </nav>
        
        <!-- Main Content -->
        <main class="main-content" id="mainContent">
            <!-- Header -->
            <header class="header">
                <button class="menu-toggle" id="menuToggle">☰</button>
                <h1 class="page-title" id="pageTitle">Live Monitoring</h1>
                <div class="farm-name">
                    Hiyas Urban Mushroom Farm
                </div>
                
                <div class="notification-container">
                    <button class="notification-bell" id="notificationBell">
                        🔔
                        <span class="notification-count hidden" id="notificationCount">0</span>
                    </button>
                    
                    <!-- Notification Dropdown -->
                    <div class="notification-dropdown" id="notificationDropdown">
                        <div class="notification-header">
                            <div class="notification-title">Notifications</div>
                            <button class="mark-all-read" id="markAllRead">Mark all as read</button>
                        </div>
                        <div class="notification-list" id="notificationList">
                            <div class="notification-empty">
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Live Monitoring Section -->
            <section class="content-section active" id="monitoring">
                <div class="section-content">
                    <!-- Monitoring Grid -->
                    <div class="monitoring-grid">
                        <!-- Temperature Card -->
                        <div class="metric-card">
                            <div class="card-header">
                                <div class="card-icon temp-icon"> 🌡️ </div>
                                <div class="status-badge status-optimal"> Optimal </div>
                            </div>
                            <div class="metric-value" id="temp-value">--°C</div>
                            <div class="metric-range">Optimal: 20-28°C</div>
                            <small class="metric-updated">Last updated: <span id="temp-time">-- ago</span></small>
                        </div>
                        
                        <!-- Humidity Card -->
                        <div class="metric-card">
                            <div class="card-header">
                                <div class="card-icon humidity-icon"> 💧 </div>
                                <div class="status-badge status-optimal"> Optimal </div>
                            </div>
                            <div class="metric-value" id="humid-value">--%</div>
                            <div class="metric-range">Optimal: < 80</div>
                            <small class="metric-updated">Last updated: <span id="humid-time">-- ago</span></small>
                        </div>
                        
                        <!-- CO2 Card -->
                        <div class="metric-card">
                            <div class="card-header">
                                <div class="card-icon co2-icon"> 🌬️ </div>
                                <div class="status-badge status-elevated"> Elevated </div>
                            </div>
                            <div class="metric-value" id="co2-value">-- ppm</div>
                            <div class="metric-range">Optimal: 400-800 ppm</div>
                            <small class="metric-updated">Last updated: <span id="co2-time">-- ago</span></small>
                        </div>
                    </div>
                    
                      <div class="controls-container">
                      <h2 class="controls-title">Environmental Controls</h2>

                      <!-- Control Buttons Grid -->
                      <div class="controls-grid">
                        <!-- Fogger Button -->
                        <button class="control-button fogger-button" id="foggerButton">
                          <div class="icon">💧</div>
                          <div>Fogger</div>
                          <div class="status" id="foggerStatus">OFF</div>
                        </button>

                        <!-- Fan 1 Button -->
                        <button class="control-button exhaust-button" id="fan1Button">
                          <div class="icon">🌡️</div>
                          <div> Temperature Exhaust Fan</div>
                          <div class="status" id="fan1Status">OFF</div>
                        </button>

                        <!-- Fan 2 Button -->
                        <button class="control-button exhaust-button" id="fan2Button">
                          <div class="icon">💨</div>
                          <div>CO2 Exhaust Fan</div>
                          <div class="status" id="fan2Status">OFF</div>
                        </button>
                      </div>

                      <!-- Auto Mode Toggle -->
                      <div class="auto-mode-container">
                        <span>🤖</span>
                        <span>Auto Mode:</span>
                        <div class="auto-toggle" id="autoToggle"></div>
                        <span id="autoStatus">Disabled</span>
                      </div>
                    </div>
                </div>
            </section>
            
            <!-- Analytics Section -->
            <section class="content-section" id="analytics">
                <div class="section-content">
                  <div class="date-picker" style="margin-bottom: 10px;">
                      <label for="date">Select Date:</label>
                      <input type="date" id="date" name="date">
                      <button onclick="loadTrends()">Load Trends</button>
                  </div>
                    <div class="analytics-grid">
                        <div class="chart-container">
                            <div class="chart-title">Environmental Trends (Last 24 Hours)</div>
                            <div class="chart-canvas">
                                <canvas id="environmentChart"></canvas>
                            </div>
                        </div>
                        
                        <div class="chart-container">
                            <div class="chart-title">Today's Performance</div>
                            <div class="chart-canvas">
                                <canvas id="performanceChart"></canvas>
                            </div>
                        </div>
                        
                        <!-- Temperature Chart -->
                        <div class="chart-container">
                            <div class="chart-title">Temperature Trends</div>
                            <div class="chart-canvas">
                                <canvas id="tempChart"></canvas>
                            </div>
                        </div>
                        
                        <!-- Humidity Chart -->
                        <div class="chart-container">
                            <div class="chart-title">Humidity Trends</div>
                            <div class="chart-canvas">
                                <canvas id="humidChart"></canvas>
                            </div>
                        </div>
                        
                        <!-- CO2 Chart -->
                        <div class="chart-container">
                            <div class="chart-title">CO₂ Trends</div>
                            <div class="chart-canvas">
                                <canvas id="co2Chart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

                        <!-- User Management Section -->
                  <section class="content-section" id="usermanagement">
                      <div class="section-content">
                          <div class="crud-management-section">
                              <div class="crud-header">
                                  <button class="add-user-btn" id="addUserBtn">
                                      Add New User
                                  </button>
                              </div>

                              <!-- Loading State -->
                              <div id="usersLoading" style="text-align: center; padding: 40px;">
                                  <div style="border: 3px solid #f3f4f6; border-top: 3px solid #10b981; border-radius: 50%; width: 40px; height: 40px; animation: spin 1s linear infinite; margin: 0 auto 16px;"></div>
                                  <p style="color: #6b7280;">Loading users...</p>
                              </div>

                              <!-- Empty State -->
                              <div id="usersEmpty" style="display: none; text-align: center; padding: 40px; color: #6b7280; background: #f9fafb; border-radius: 8px; margin: 20px 0;">
                                  <p>No users found. Add your first user!</p>
                              </div>

                              <table class="users-table" id="usersTable" style="display: none;">
                                  <thead>
                                      <tr>
                                          <th>ID</th>
                                          <th>First Name</th>
                                          <th>Last Name</th>
                                          <th>Email</th>
                                          <th>Role</th>
                                          <th>Status</th>
                                          <th>Actions</th>
                                      </tr>
                                  </thead>
                                  <tbody id="usersTableBody">
                                      <!-- Sample data for demonstration -->
                                      <tr>
                                          <td>1</td>
                                          <td>John</td>
                                          <td>Doe</td>
                                          <td>john.doe@example.com</td>
                                          <td>Administrator</td>
                                          <td><span class="status-badge status-active">Active</span></td>
                                          <td>
                                              <button class="action-btn edit-btn" onclick="editUser(1)">Edit</button>
                                              <button class="action-btn delete-btn" onclick="deleteUser(1, 'John Doe')">Delete</button>
                                          </td>
                                      </tr>
                                  </tbody>
                              </table>

                              <!-- Pagination -->
                              <div class="pagination" id="usersPagination" style="display: flex;">
                                  <button id="prevPage" class="pagination-btn">← Previous</button>
                                  <span id="pageInfo" style="color: #6b7280;">Page 1 of 1</span>
                                  <button id="nextPage" class="pagination-btn">Next →</button>
                              </div>
                          </div>
                      </div>
                  </section>

                  <!-- USER MODAL - COMPLETELY SEPARATE -->
                  <div class="user-modal" id="userModal">
                      <div class="user-modal-content">
                          <div class="user-modal-header">
                              <h3 class="user-modal-title" id="modalTitle">Add New User</h3>
                              <button class="user-close-btn" id="closeUserModal">×</button>
                          </div>
                          <div class="user-modal-body">
                              <form id="userForm">
                                  <input type="hidden" id="userId">
                                  
                                  <div class="user-form-group">
                                      <label class="user-form-label" for="firstName">First Name *</label>
                                      <input type="text" id="firstName" class="user-form-input" required>
                                  </div>

                                  <div class="user-form-group">
                                      <label class="user-form-label" for="lastName">Last Name *</label>
                                      <input type="text" id="lastName" class="user-form-input" required>
                                  </div>

                                  <div class="user-form-group">
                                      <label class="user-form-label" for="email">Email *</label>
                                      <input type="email" id="email" class="user-form-input" required>
                                  </div>

                                  <div class="user-form-group">
                                      <label class="user-form-label" for="password">
                                          Password <span id="passwordRequired" style="color: #ef4444;">*</span>
                                      </label>
                                      <input type="password" id="password" class="user-form-input">
                                      <small class="user-form-help">Leave blank to keep current password when editing</small>
                                  </div>

                                  <div class="user-form-group">
                                      <label class="user-form-label" for="role">Role *</label>
                                      <select id="role" class="user-form-input" required>
                                          <option value="">Select Role</option>
                                          <option value="admin">Administrator</option>
                                          <option value="staff">Staff</option>
                                      </select>
                                  </div>

                                  <div class="user-form-group">
                                      <label class="user-form-label" for="status">Status *</label>
                                      <select id="status" class="user-form-input" required>
                                          <option value="active">Active</option>
                                          <option value="inactive">Inactive</option>
                                      </select>
                                  </div>
                              </form>
                          </div>
                          <div class="user-form-actions">
                              <button type="button" class="user-btn-secondary" id="cancelUserBtn">Cancel</button>
                              <button type="submit" class="user-btn-primary" id="submitBtn" form="userForm">
                                  <span id="submitBtnText">Save User</span>
                                  <span id="submitBtnLoading" style="display: none;">Saving...</span>
                              </button>
                          </div>
                      </div>
                  </div>

                  <!-- DELETE CONFIRMATION MODAL - COMPLETELY SEPARATE -->
                  <div class="user-modal" id="deleteModal">
                      <div class="user-modal-content" style="max-width: 400px;">
                          <div class="user-modal-header">
                              <h3 class="user-modal-title">Confirm Delete</h3>
                              <button class="user-close-btn" id="closeDeleteModal">×</button>
                          </div>
                          <div class="user-modal-body">
                              <p style="margin-bottom: 12px;">Are you sure you want to delete user: <strong id="deleteUserName"></strong>?</p>
                              <p style="color: #f59e0b; font-weight: 600;">This action cannot be undone.</p>
                          </div>
                          <div class="user-form-actions">
                              <button type="button" class="user-btn-secondary" id="cancelDeleteBtn">Cancel</button>
                              <button type="button" class="user-btn-danger" id="confirmDeleteBtn">
                                  Delete User
                              </button>
                          </div>
                      </div>
                  </div>

            <!-- Alerts Section -->
            <section class="content-section" id="alerts">
                <div class="section-content">
                    <div class="alerts-container">
                        <div class="alerts-title">Recent Alerts & System Activity</div>
                        <!-- Alerts will load here -->
                        <div id="alerts-list"></div>
                    </div>
                </div>
            </section>
        </main>
    </div>
    
<script>
/* =========================
   APPLICATION STATE & DOM
========================= */
const AppState = {
  autoMode: false,
  foggerState: false,
  fan1State: false,
  fan2State: false,
  unreadCount: 0,
  lastAlertId: 0,
  tempChart: null,
  humidChart: null,
  co2Chart: null,
  envChart: null,
  perfChart: null,
  perfCounts: null,
  perfCountsLastReset: null,
  modalChart: null,
  availableDates: [] // Store dates that have data
};

const DOM = {
  navLinks: document.querySelectorAll('.nav-link'),
  contentSections: document.querySelectorAll('.content-section'),
  pageTitle: document.getElementById('pageTitle'),
  logoMenuButton: document.getElementById('logoMenuButton'),
  logoDropdown: document.getElementById('logoDropdown'),
  menuToggle: document.getElementById('menuToggle'),
  sidebar: document.getElementById('sidebar'),
  mainContent: document.getElementById('mainContent'),
  // Monitoring section controls
  foggerButton: document.getElementById('foggerButton'),
  foggerStatus: document.getElementById('foggerStatus'),
  fan1Button: document.getElementById('fan1Button'),
  fan1Status: document.getElementById('fan1Status'),
  fan2Button: document.getElementById('fan2Button'),
  fan2Status: document.getElementById('fan2Status'),
  autoToggle: document.getElementById('autoToggle'),
  autoStatus: document.getElementById('autoStatus'),
  // Modal elements
  modal: null,
  modalTitle: null,
  modalCanvas: null,
  modalClose: null,
  // Date picker
  dateInput: document.getElementById('date'),
  // Notifications
  notificationBell: document.getElementById("notificationBell"),
  notificationDropdown: document.getElementById("notificationDropdown"),
  notificationCount: document.getElementById("notificationCount"),
  notificationList: document.getElementById("notificationList"),
  markAllRead: document.getElementById("markAllRead"),
  alertsList: document.getElementById("alerts-list")
};

/* =========================
   USER MANAGEMENT 
========================= */
class UserManager {
    constructor() {
        this.currentPage = 1;
        this.totalPages = 1;
        this.users = [];
        this.userToDelete = null;
        this.isLoading = false;
        
        this.init();
    }

    init() {
        this.bindEvents();
        this.loadUsers();
    }

    bindEvents() {
        // Add user button
        document.getElementById('addUserBtn')?.addEventListener('click', () => this.openModal());
        
        // Form submission
        document.getElementById('userForm')?.addEventListener('submit', (e) => this.saveUser(e));
        
        // Modal close buttons
        document.getElementById('closeUserModal')?.addEventListener('click', () => this.closeModal());
        document.getElementById('cancelUserBtn')?.addEventListener('click', () => this.closeModal());
        document.getElementById('closeDeleteModal')?.addEventListener('click', () => this.closeDeleteModal());
        document.getElementById('cancelDeleteBtn')?.addEventListener('click', () => this.closeDeleteModal());
        
        // Delete confirmation
        document.getElementById('confirmDeleteBtn')?.addEventListener('click', () => this.confirmDelete());
        
        // Pagination
        document.getElementById('prevPage')?.addEventListener('click', () => this.previousPage());
        document.getElementById('nextPage')?.addEventListener('click', () => this.nextPage());
        
        // Password field validation
        const userIdField = document.getElementById('userId');
        if (userIdField) {
            userIdField.addEventListener('input', (e) => {
                this.togglePasswordRequired(!e.target.value);
            });
        }
        
        // Close modals on backdrop click
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('modal')) {
                this.closeModal();
                this.closeDeleteModal();
            }
        });
    }

    togglePasswordRequired(required) {
        const passwordRequired = document.getElementById('passwordRequired');
        const passwordField = document.getElementById('password');
        
        if (passwordRequired) {
            passwordRequired.style.display = required ? 'inline' : 'none';
        }
        if (passwordField) {
            passwordField.required = required;
        }
    }

    async loadUsers() {
    if (this.isLoading) return;
    
    this.isLoading = true;
    this.showLoading();
    
    try {
        console.log('Loading users from API...');
        const response = await fetch(`/api/users?page=${this.currentPage}&limit=10`, {
            method: 'GET',
            credentials: 'include',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        console.log('API Response status:', response.status);
        
        if (response.ok) {
            const result = await response.json();
            console.log('API Response data:', result);
            
            if (result.success) {
                this.users = result.data.users || [];
                this.totalPages = result.data.totalPages || 1;
                this.renderUsers();
                this.updatePagination();
            } else {
                throw new Error(result.message || 'Failed to load users');
            }
        } else {
            if (response.status === 401) {
                throw new Error('Please log in to access user management');
            } else if (response.status === 403) {
                throw new Error('You do not have permission to access user management');
            } else {
                throw new Error(`Server error: ${response.status}`);
            }
        }
    } catch (error) {
        console.error('Failed to load users:', error);
        this.showNotification('Failed to load users: ' + error.message, 'error');
        this.users = [];
        this.renderUsers();
        this.updatePagination();
    } finally {
        this.isLoading = false;
    }
}


    showLoading() {
        const loading = document.getElementById('usersLoading');
        const empty = document.getElementById('usersEmpty');
        const table = document.getElementById('usersTable');
        const pagination = document.getElementById('usersPagination');
        
        if (loading) loading.style.display = 'block';
        if (empty) empty.style.display = 'none';
        if (table) table.style.display = 'none';
        if (pagination) pagination.style.display = 'none';
    }

    renderUsers() {
    const tbody = document.getElementById('usersTableBody');
    const loading = document.getElementById('usersLoading');
    const empty = document.getElementById('usersEmpty');
    const table = document.getElementById('usersTable');
    const pagination = document.getElementById('usersPagination');
    
    // Hide loading
    if (loading) loading.style.display = 'none';
    
    if (!this.users.length) {
        // Show empty state
        if (empty) empty.style.display = 'block';
        if (table) table.style.display = 'none';
        if (pagination) pagination.style.display = 'none';
        return;
    }
    
    // Show table
    if (empty) empty.style.display = 'none';
    if (table) table.style.display = 'table';
    if (pagination) pagination.style.display = 'flex';
    
    // Render users
    if (tbody) {
        tbody.innerHTML = this.users.map(user => {
            console.log('Rendering user:', user); // Debug log
            return `
                <tr>
                    <td data-label="ID">${user.id}</td>
                    <td data-label="First Name">${this.escapeHtml(user.first_name)}</td>
                    <td data-label="Last Name">${this.escapeHtml(user.last_name)}</td>
                    <td data-label="Email">${this.escapeHtml(user.email)}</td>
                    <td data-label="Role">
                        <span class="status-badge ${this.getRoleClass(user.role)}">
                            ${this.formatRole(user.role)}
                        </span>
                    </td>
                    <td data-label="Status">
                        <span class="status-badge ${user.status === 'active' ? 'status-optimal' : 'status-critical'}">
                            ${user.status.charAt(0).toUpperCase() + user.status.slice(1)}
                        </span>
                    </td>
                    <td data-label="Actions">
                        <div class="action-buttons">
                            <button class="edit-btn" onclick="userManager.editUser(${user.id})">Edit</button>
                            <button class="delete-btn" onclick="userManager.promptDelete(${user.id}, '${this.escapeHtml(user.first_name)} ${this.escapeHtml(user.last_name)}')">Delete</button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
    }
} 

    updatePagination() {
        const prevBtn = document.getElementById('prevPage');
        const nextBtn = document.getElementById('nextPage');
        const pageInfo = document.getElementById('pageInfo');
        
        if (prevBtn) {
            prevBtn.disabled = this.currentPage === 1;
            prevBtn.style.opacity = this.currentPage === 1 ? '0.5' : '1';
            prevBtn.style.cursor = this.currentPage === 1 ? 'not-allowed' : 'pointer';
        }
        
        if (nextBtn) {
            nextBtn.disabled = this.currentPage === this.totalPages;
            nextBtn.style.opacity = this.currentPage === this.totalPages ? '0.5' : '1';
            nextBtn.style.cursor = this.currentPage === this.totalPages ? 'not-allowed' : 'pointer';
        }
        
        if (pageInfo) {
            pageInfo.textContent = `Page ${this.currentPage} of ${this.totalPages}`;
        }
    }

    previousPage() {
        if (this.currentPage > 1) {
            this.currentPage--;
            this.loadUsers();
        }
    }

    nextPage() {
        if (this.currentPage < this.totalPages) {
            this.currentPage++;
            this.loadUsers();
        }
    }

    openModal(userId = null) {
    this.resetForm();
    
    if (userId) {
        // Edit mode
        document.getElementById('modalTitle').textContent = 'Edit User';
        document.getElementById('userId').value = userId;
        
        // Small delay to ensure DOM is ready before populating
        setTimeout(() => {
            this.populateForm(userId);
        }, 10);
    } else {
        // Add mode
        document.getElementById('modalTitle').textContent = 'Add New User';
        this.togglePasswordRequired(true);
        
        // Clear password placeholder for new users
        const passwordField = document.getElementById('password');
        if (passwordField) {
            passwordField.placeholder = 'Enter password';
        }
    }
    
    document.getElementById('userModal').classList.add('active');
  }

    closeModal() {
        document.getElementById('userModal').classList.remove('active');
        this.resetForm();
    }

    populateForm(userId) {
    const user = this.users.find(u => u.id == userId);
    if (!user) {
        console.error('User not found for ID:', userId);
        return;
    }
    
    console.log('Populating form with user data:', user);
    
    // Populate all form fields with user data
    document.getElementById('firstName').value = user.first_name || '';
    document.getElementById('lastName').value = user.last_name || '';
    document.getElementById('email').value = user.email || '';
    document.getElementById('role').value = user.role || 'user';
    document.getElementById('status').value = user.status || 'active';
    
    // For password field - we don't populate it for security reasons
    // but we can add a placeholder to indicate it's set
    const passwordField = document.getElementById('password');
    if (passwordField) {
        passwordField.placeholder = 'Leave blank to keep current password';
        passwordField.value = ''; // Clear any existing value for security
    }
    
    // Password not required for edits
    this.togglePasswordRequired(false);
}


    resetForm() {
    const form = document.getElementById('userForm');
    if (form) {
        form.reset();
        document.getElementById('userId').value = '';
        document.getElementById('modalTitle').textContent = 'Add New User';
        
        // Reset password field specifically
        const passwordField = document.getElementById('password');
        if (passwordField) {
            passwordField.placeholder = 'Enter password';
            passwordField.value = '';
        }
        
        this.togglePasswordRequired(true);
    }
}


    async saveUser(e) {
        e.preventDefault();
        
        const submitBtn = document.getElementById('submitBtn');
        const submitText = document.getElementById('submitBtnText');
        const submitLoading = document.getElementById('submitBtnLoading');
        
        // Show loading state
        submitBtn.disabled = true;
        submitText.style.display = 'none';
        submitLoading.style.display = 'inline';
        
        try {
            const formData = {
                first_name: document.getElementById('firstName').value.trim(),
                last_name: document.getElementById('lastName').value.trim(),
                email: document.getElementById('email').value.trim(),
                role: document.getElementById('role').value,
                status: document.getElementById('status').value
            };
            
            const userId = document.getElementById('userId').value;
            const password = document.getElementById('password').value;
            
            if (password) {
                formData.password = password;
            }
            
            // Validate required fields
            if (!formData.first_name || !formData.last_name || !formData.email || !formData.role) {
                throw new Error('Please fill in all required fields');
            }
            
            // Validate email format
            if (!this.isValidEmail(formData.email)) {
                throw new Error('Please enter a valid email address');
            }
            
            const method = userId ? 'PUT' : 'POST';
            const url = userId ? `/api/users/${userId}` : '/api/users';
            
            console.log('Saving user:', { method, url, formData });
            
            const response = await fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(formData)
            });
            
            const result = await response.json();
            
            if (!response.ok) {
                throw new Error(result.message || 'Failed to save user');
            }
            
            this.showNotification(userId ? 'User updated successfully!' : 'User created successfully!', 'success');
            this.closeModal();
            this.loadUsers(); // Reload users
            
        } catch (error) {
            this.showNotification(error.message, 'error');
            console.error('Error saving user:', error);
        } finally {
            // Reset button state
            submitBtn.disabled = false;
            submitText.style.display = 'inline';
            submitLoading.style.display = 'none';
        }
    }

    editUser(userId) {
        this.openModal(userId);
    }

    promptDelete(userId, userName) {
        this.userToDelete = userId;
        document.getElementById('deleteUserName').textContent = userName;
        document.getElementById('deleteModal').classList.add('active');
    }

    closeDeleteModal() {
        document.getElementById('deleteModal').classList.remove('active');
        this.userToDelete = null;
    }

    async confirmDelete() {
        if (!this.userToDelete) return;
        
        const confirmBtn = document.getElementById('confirmDeleteBtn');
        const originalText = confirmBtn.textContent;
        
        try {
            confirmBtn.disabled = true;
            confirmBtn.textContent = 'Deleting...';
            
            const response = await fetch(`/api/users/${this.userToDelete}`, {
                method: 'DELETE'
            });
            
            const result = await response.json();
            
            if (!response.ok) {
                throw new Error(result.message || 'Failed to delete user');
            }
            
            this.showNotification('User deleted successfully!', 'success');
            this.closeDeleteModal();
            this.loadUsers(); // Reload users
            
        } catch (error) {
            this.showNotification('Failed to delete user: ' + error.message, 'error');
            console.error('Error deleting user:', error);
        } finally {
            confirmBtn.disabled = false;
            confirmBtn.textContent = originalText;
        }
    }

    // Utility methods
    escapeHtml(unsafe) {
        if (!unsafe) return '';
        return unsafe
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    getRoleClass(role) {
        const classes = {
            'admin': 'status-critical',
            'staff': 'status-optimal'
        };
        return classes[role] || 'status-elevated';
    }

    formatRole(role) {
        const formats = {
            'admin': 'Administrator',
            'staff': 'Staff'
        };
        return formats[role] || role;
    }

    showNotification(message, type = 'info') {
        // Remove existing notification
        const existingNotification = document.getElementById('userManagerNotification');
        if (existingNotification) {
            existingNotification.remove();
        }
        
        // Create new notification
        const notification = document.createElement('div');
        notification.id = 'userManagerNotification';
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 16px 24px;
            background: ${type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : '#3b82f6'};
            color: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            z-index: 10000;
            font-weight: 600;
            max-width: 400px;
            transform: translateX(100%);
            transition: transform 0.3s ease;
        `;
        notification.textContent = message;
        document.body.appendChild(notification);
        
        // Animate in
        requestAnimationFrame(() => {
            notification.style.transform = 'translateX(0)';
        });
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 300);
            }
        }, 5000);
    }
}

// Initialize the UserManager when the DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.userManager = new UserManager();
});


/* =========================
   MODAL FUNCTIONALITY
========================= */
const Modal = {
  init() {
    // Create modal HTML structure
    const modalHTML = `
      <div id="chartModal" class="modal">
        <div class="modal-content">
          <div class="modal-header">
            <h2 id="modalTitle">Chart Details</h2>
            <span class="modal-close">&times;</span>
          </div>
          <div class="modal-body">
            <canvas id="modalChart"></canvas>
          </div>
          <div class="modal-footer">
            <button id="modalCloseBtn" class="modal-btn">Close</button>
          </div>
        </div>
      </div>
    `;

    // Add modal to body
    document.body.insertAdjacentHTML('beforeend', modalHTML);

    // Store DOM references
    DOM.modal = document.getElementById('chartModal');
    DOM.modalTitle = document.getElementById('modalTitle');
    DOM.modalCanvas = document.getElementById('modalChart');
    DOM.modalClose = document.querySelector('.modal-close');
    
    const modalCloseBtn = document.getElementById('modalCloseBtn');

    // Event listeners
    DOM.modalClose.addEventListener('click', () => this.close());
    modalCloseBtn.addEventListener('click', () => this.close());
    
    // Close modal when clicking outside
    DOM.modal.addEventListener('click', (e) => {
      if (e.target === DOM.modal) {
        this.close();
      }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && DOM.modal.style.display === 'block') {
        this.close();
      }
    });

    // Add CSS for modal
    this.addModalStyles();
  },

  addModalStyles() {
    const styles = `
      <style>
        .modal {
          display: none;
          position: fixed;
          z-index: 1000;
          left: 0;
          top: 0;
          width: 100%;
          height: 100%;
          background-color: rgba(0,0,0,0.7);
          backdrop-filter: blur(5px);
        }

        .modal-content {
          background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
          margin: 2% auto;
          padding: 0;
          border-radius: 16px;
          width: 90%;
          max-width: 1000px;
          max-height: 85vh;
          box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
          border: 1px solid rgba(255, 255, 255, 0.2);
          display: flex;
          flex-direction: column;
          overflow: hidden;
        }

        .modal-header {
          background: linear-gradient(135deg, #064e3b 0%, #059669 100%);
          color: white;
          padding: 20px 24px;
          display: flex;
          justify-content: space-between;
          align-items: center;
          border-radius: 16px 16px 0 0;
        }

        .modal-header h2 {
          margin: 0;
          font-size: 24px;
          font-weight: 600;
        }

        .modal-close {
          font-size: 28px;
          font-weight: bold;
          cursor: pointer;
          color: white;
          transition: color 0.3s ease;
        }

        .modal-close:hover {
          color: #fbbf24;
        }

        .modal-body {
          flex: 1;
          padding: 24px;
          min-height: 400px;
          max-height: 60vh;
        }

        #modalChart {
          width: 100% !important;
          height: 100% !important;
        }

        .modal-footer {
          padding: 16px 24px;
          background: #f8fafc;
          border-top: 1px solid #e5e7eb;
          border-radius: 0 0 16px 16px;
          text-align: right;
        }

        .modal-btn {
          background: linear-gradient(135deg, #064e3b 0%, #059669 100%);
          color: white;
          border: none;
          padding: 10px 24px;
          border-radius: 8px;
          cursor: pointer;
          font-weight: 600;
          transition: all 0.3s ease;
        }

        .modal-btn:hover {
          transform: translateY(-2px);
          box-shadow: 0 4px 12px rgba(6, 78, 59, 0.3);
        }

        @media (max-width: 768px) {
          .modal-content {
            width: 95%;
            margin: 5% auto;
            max-height: 90vh;
          }
          
          .modal-body {
            padding: 16px;
            max-height: 70vh;
          }
        }
      </style>
    `;

    document.head.insertAdjacentHTML('beforeend', styles);
  },

  open(title, data, chartType) {
    // Check if data is available
    if (!data || data.length === 0 || !this.hasValidData(data, chartType)) {
      Utils.showToast('No data available for this date to display in modal', 'warning', 3000);
      return;
    }

    DOM.modalTitle.textContent = title;
    DOM.modal.style.display = 'block';
    
    // Destroy existing modal chart
    if (AppState.modalChart) {
      AppState.modalChart.destroy();
    }

    // Create new chart in modal
    this.createModalChart(data, chartType);
    
    // Prevent body scroll
    document.body.style.overflow = 'hidden';
  },

  close() {
    DOM.modal.style.display = 'none';
    
    // Destroy modal chart
    if (AppState.modalChart) {
      AppState.modalChart.destroy();
      AppState.modalChart = null;
    }
    
    // Restore body scroll
    document.body.style.overflow = 'auto';
  },

  hasValidData(data, chartType) {
    if (!data || data.length === 0) return false;

    const hasData = data.some(item => {
      switch (chartType) {
        case 'temperature': return item.temperature !== null;
        case 'humidity': return item.humidity !== null;
        case 'co2': return item.co2 !== null;
        case 'light': return item.light !== null;
        case 'environment': 
          return item.temperature !== null || item.humidity !== null || item.co2 !== null;
        default: return false;
      }
    });

    return hasData;
  },

  createModalChart(data, chartType) {
    const ctx = DOM.modalCanvas.getContext('2d');
    
    // Process data for 24-hour format
    const processedData = this.process24HourData(data, chartType);
    
    const config = this.getChartConfig(processedData, chartType);
    
    AppState.modalChart = new Chart(ctx, config);
  },

  process24HourData(data, chartType) {
    if (!Array.isArray(data) || data.length === 0) {
      return { labels: [], datasets: [] };
    }

    // Group data by hour for better visualization in 24-hour format
    const hourlyData = {};
    
    data.forEach(item => {
      if (!item.timestamp) return;
      
      // Extract hour from timestamp (format: HH:MM)
      const hour = item.timestamp.split(':')[0];
      
      if (!hourlyData[hour]) {
        hourlyData[hour] = {
          count: 0,
          sum: { temp: 0, humid: 0, co2: 0, light: 0 },
          values: { temp: [], humid: [], co2: [], light: [] }
        };
      }
      
      // Collect all values for averaging
      if (item.temperature !== null) {
        hourlyData[hour].sum.temp += item.temperature;
        hourlyData[hour].values.temp.push(item.temperature);
      }
      if (item.humidity !== null) {
        hourlyData[hour].sum.humid += item.humidity;
        hourlyData[hour].values.humid.push(item.humidity);
      }
      if (item.co2 !== null) {
        hourlyData[hour].sum.co2 += item.co2;
        hourlyData[hour].values.co2.push(item.co2);
      }
      if (item.light !== null) {
        hourlyData[hour].sum.light += item.light;
        hourlyData[hour].values.light.push(item.light);
      }
      
      hourlyData[hour].count++;
    });

    // Create labels for 24 hours
    const labels = [];
    for (let i = 0; i < 24; i++) {
      labels.push(`${i.toString().padStart(2, '0')}:00`);
    }

    // Calculate averages for each hour
    const datasets = [];
    
    switch (chartType) {
      case 'temperature':
        datasets.push({
          label: 'Temperature (°C)',
          data: labels.map(hour => {
            const hourData = hourlyData[hour.split(':')[0]];
            if (hourData && hourData.values.temp.length > 0) {
              return hourData.sum.temp / hourData.values.temp.length;
            }
            return null;
          }),
          borderColor: '#FF6B6B',
          backgroundColor: 'rgba(255, 107, 107, 0.1)',
          tension: 0.4,
          fill: true
        });
        break;

      case 'humidity':
        datasets.push({
          label: 'Humidity (%)',
          data: labels.map(hour => {
            const hourData = hourlyData[hour.split(':')[0]];
            if (hourData && hourData.values.humid.length > 0) {
              return hourData.sum.humid / hourData.values.humid.length;
            }
            return null;
          }),
          borderColor: '#4ECDC4',
          backgroundColor: 'rgba(78, 205, 196, 0.1)',
          tension: 0.4,
          fill: true
        });
        break;

      case 'co2':
        datasets.push({
          label: 'CO₂ (ppm)',
          data: labels.map(hour => {
            const hourData = hourlyData[hour.split(':')[0]];
            if (hourData && hourData.values.co2.length > 0) {
              return hourData.sum.co2 / hourData.values.co2.length;
            }
            return null;
          }),
          borderColor: '#5fdb40ff',
          backgroundColor: 'rgba(95, 219, 64, 0.1)',
          tension: 0.4,
          fill: true
        });
        break;

      case 'light':
        datasets.push({
          label: 'Light Intensity (lux)',
          data: labels.map(hour => {
            const hourData = hourlyData[hour.split(':')[0]];
            if (hourData && hourData.values.light.length > 0) {
              return hourData.sum.light / hourData.values.light.length;
            }
            return null;
          }),
          borderColor: '#FFD700',
          backgroundColor: 'rgba(255, 215, 0, 0.1)',
          tension: 0.4,
          fill: true
        });
        break;

      case 'environment':
        datasets.push(
          {
            label: 'Temperature (°C)',
            data: labels.map(hour => {
              const hourData = hourlyData[hour.split(':')[0]];
              if (hourData && hourData.values.temp.length > 0) {
                return hourData.sum.temp / hourData.values.temp.length;
              }
              return null;
            }),
            borderColor: '#FF6B6B',
            backgroundColor: 'rgba(255, 107, 107, 0.1)',
            tension: 0.4,
            fill: true,
            yAxisID: 'y'
          },
          {
            label: 'Humidity (%)',
            data: labels.map(hour => {
              const hourData = hourlyData[hour.split(':')[0]];
              if (hourData && hourData.values.humid.length > 0) {
                return hourData.sum.humid / hourData.values.humid.length;
              }
              return null;
            }),
            borderColor: '#4ECDC4',
            backgroundColor: 'rgba(78, 205, 196, 0.1)',
            tension: 0.4,
            fill: true,
            yAxisID: 'y1'
          },
          {
            label: 'CO₂ (ppm)',
            data: labels.map(hour => {
              const hourData = hourlyData[hour.split(':')[0]];
              if (hourData && hourData.values.co2.length > 0) {
                return hourData.sum.co2 / hourData.values.co2.length;
              }
              return null;
            }),
            borderColor: '#5fdb40ff',
            backgroundColor: 'rgba(95, 219, 64, 0.1)',
            tension: 0.4,
            fill: true,
            yAxisID: 'y2'
          }
        );
        break;
    }

    return { labels, datasets };
  },

  getChartConfig(data, chartType) {
    const baseConfig = {
      type: 'line',
      data: data,
      options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
          mode: 'index',
          intersect: false,
        },
        plugins: {
          legend: {
            display: true,
            position: 'top',
          },
          tooltip: {
            mode: 'index',
            intersect: false
          }
        },
        scales: {
          x: {
            title: {
              display: true,
              text: 'Time of Day (24-Hour Format)'
            },
            ticks: {
              maxTicksLimit: 24
            }
          }
        }
      }
    };

    // Add Y-axis configuration based on chart type
    switch (chartType) {
      case 'temperature':
        baseConfig.options.scales.y = {
          title: { display: true, text: 'Temperature (°C)' },
          min: 15,
          max: 40,
          ticks: { stepSize: 5 }
        };
        break;

      case 'humidity':
        baseConfig.options.scales.y = {
          title: { display: true, text: 'Humidity (%)' },
          min: 0,
          max: 100,
          ticks: { stepSize: 20 }
        };
        break;

      case 'co2':
        baseConfig.options.scales.y = {
          title: { display: true, text: 'CO₂ (ppm)' },
          min: 0,
          max: 2000,
          ticks: { stepSize: 500 }
        };
        break;

      case 'light':
        baseConfig.options.scales.y = {
          title: { display: true, text: 'Light Intensity (lux)' },
          min: 0,
          max: 1500,
          ticks: { stepSize: 300 }
        };
        break;

      case 'environment':
        baseConfig.options.scales.y = {
          type: 'linear',
          display: true,
          position: 'left',
          title: { display: true, text: 'Temperature (°C)' },
          min: 15,
          max: 40
        };
        baseConfig.options.scales.y1 = {
          type: 'linear',
          display: true,
          position: 'right',
          title: { display: true, text: 'Humidity (%)' },
          min: 0,
          max: 100,
          grid: {
            drawOnChartArea: false,
          },
        };
        baseConfig.options.scales.y2 = {
          type: 'linear',
          display: false, // Hide third Y-axis to avoid clutter
        };
        break;
    }

    return baseConfig;
  }
};

/* =========================
   DATE PICKER ENHANCEMENTS
========================= */
const DatePicker = {
  init() {
    this.loadAvailableDates();
    this.addCustomStyles();
  },

  async loadAvailableDates() {
    try {
      // Fetch available dates from your API
      const response = await fetch('/api/available-dates');
      if (response.ok) {
        const dates = await response.json();
        AppState.availableDates = dates.map(date => new Date(date).toISOString().split('T')[0]);
        this.updateDatePicker();
      }
    } catch (error) {
      console.warn('Could not load available dates:', error);
      // If API is not available, we'll handle it gracefully
    }
  },

  addCustomStyles() {
    const styles = `
      <style>
        /* Style for date input */
        .date-picker input[type="date"] {
          position: relative;
        }
        
        /* Custom calendar styling */
        .date-picker input[type="date"]::-webkit-calendar-picker-indicator {
          cursor: pointer;
          filter: invert(46%) sepia(13%) saturate(1089%) hue-rotate(106deg) brightness(95%) contrast(88%);
        }
        
        /* Disabled dates styling */
        .date-picker input[type="date"]:disabled {
          background-color: #f3f4f6;
          color: #9ca3af;
          cursor: not-allowed;
        }
        
        /* Custom date picker container */
        .date-picker {
          position: relative;
        }
        
        .date-status {
          font-size: 12px;
          color: #6b7280;
          margin-top: 4px;
          display: flex;
          align-items: center;
          gap: 4px;
        }
        
        .date-status.has-data::before {
          content: "✅";
        }
        
        .date-status.no-data::before {
          content: "❌";
        }
      </style>
    `;
    document.head.insertAdjacentHTML('beforeend', styles);
  },

  updateDatePicker() {
    if (!DOM.dateInput) return;

    // Add event listener for date changes
    DOM.dateInput.addEventListener('change', (e) => {
      this.handleDateSelection(e.target.value);
    });

    // Add date status indicator
    const dateStatus = document.createElement('div');
    dateStatus.className = 'date-status';
    dateStatus.id = 'dateStatus';
    DOM.dateInput.parentNode.appendChild(dateStatus);

    // Check initial date
    this.handleDateSelection(DOM.dateInput.value);
  },

  async handleDateSelection(selectedDate) {
    const dateStatus = document.getElementById('dateStatus');
    
    if (!selectedDate) {
      if (dateStatus) dateStatus.textContent = 'Please select a date';
      return;
    }
  },

  async checkDateHasData(date) {
    // First check cached available dates
    if (AppState.availableDates.length > 0) {
      return AppState.availableDates.includes(date);
    }

    // Fallback: Check by making API call
    try {
      const startDate = `${date} 00:00:00`;
      const endDate = `${date} 23:59:59`;
      
      const response = await fetch(`/api/historyrange?start=${encodeURIComponent(startDate)}&end=${encodeURIComponent(endDate)}`);
      if (response.ok) {
        const data = await response.json();
        return data && data.length > 0;
      }
    } catch (error) {
      console.warn('Error checking date data:', error);
    }

    return false;
  },

  // Method to manually mark a date as having data (useful when new data is added)
  markDateAsAvailable(date) {
    const dateStr = new Date(date).toISOString().split('T')[0];
    if (!AppState.availableDates.includes(dateStr)) {
      AppState.availableDates.push(dateStr);
      this.updateDatePicker();
    }
  }
};

/* =========================
   NAVIGATION
========================= */
const Navigation = {
  init() {
    DOM.navLinks.forEach(link => {
      link.addEventListener('click', function (e) {
        e.preventDefault();
        DOM.navLinks.forEach(l => l.classList.remove('active'));
        this.classList.add('active');

        DOM.contentSections.forEach(section => section.classList.remove('active'));
        const targetSection = this.getAttribute('data-section');
        const section = document.getElementById(targetSection);
        if (section) section.classList.add('active');

        const titles = {
          'monitoring': 'Live Monitoring',
          'analytics': 'Data Analytics',
          'alerts': 'Alerts & History',
          'usermanagement': 'User Management'
        };
        DOM.pageTitle.textContent = titles[targetSection] || 'Dashboard';
      });
    });
  }
};

/* =========================
   SIDEBAR - FIXED
========================= */
const Sidebar = {
  isOpen: false,

  init() {
    // Logo dropdown functionality
    DOM.logoMenuButton.addEventListener('click', () => {
      DOM.logoDropdown.classList.toggle('visible');
    });
    
    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
      if (!DOM.logoMenuButton.contains(e.target) && !DOM.logoDropdown.contains(e.target)) {
        DOM.logoDropdown.classList.remove('visible');
      }
    });
    
    // Mobile menu toggle functionality - FIXED
    DOM.menuToggle.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
      this.toggleMobileSidebar();
    });
    
    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', (e) => {
      if (window.innerWidth <= 768 && this.isOpen) {
        if (!DOM.sidebar.contains(e.target) && !DOM.menuToggle.contains(e.target)) {
          this.closeMobileSidebar();
        }
      }
    });
    
    // Close sidebar when clicking nav links on mobile
    DOM.navLinks.forEach(link => {
      link.addEventListener('click', () => {
        if (window.innerWidth <= 768) {
          this.closeMobileSidebar();
        }
      });
    });
    
    // Handle window resize
    window.addEventListener('resize', () => {
      if (window.innerWidth > 768) {
        this.closeMobileSidebar();
        this.removeOverlay();
      }
    });
    
    // Initialize state
    this.initializeState();
  },

  initializeState() {
    if (window.innerWidth <= 768) {
      DOM.sidebar.classList.remove('show');
      this.isOpen = false;
    }
  },

  toggleMobileSidebar() {
    console.log('Toggle clicked, current state:', this.isOpen); // Debug log
    
    if (this.isOpen) {
      this.closeMobileSidebar();
    } else {
      this.openMobileSidebar();
    }
  },

  openMobileSidebar() {
    console.log('Opening sidebar'); // Debug log
    DOM.sidebar.classList.add('show');
    this.isOpen = true;
    this.addOverlay();
  },

  closeMobileSidebar() {
    console.log('Closing sidebar'); // Debug log
    DOM.sidebar.classList.remove('show');
    this.isOpen = false;
    this.removeOverlay();
  },

  addOverlay() {
    let overlay = document.getElementById('mobile-overlay');
    if (!overlay) {
      overlay = document.createElement('div');
      overlay.id = 'mobile-overlay';
      overlay.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 25;
        opacity: 0;
        transition: opacity 0.3s ease;
        pointer-events: all;
      `;
      
      overlay.addEventListener('click', (e) => {
        e.preventDefault();
        this.closeMobileSidebar();
      });
      
      document.body.appendChild(overlay);
    }
    
    // Fade in overlay
    requestAnimationFrame(() => {
      overlay.style.opacity = '1';
    });
  },

  removeOverlay() {
    const overlay = document.getElementById('mobile-overlay');
    if (overlay) {
      overlay.style.opacity = '0';
      setTimeout(() => {
        if (overlay && overlay.parentNode) {
          overlay.parentNode.removeChild(overlay);
        }
      }, 300);
    }
  }
};

/* =========================
   DEVICE CONTROLS
========================= */
const DeviceControls = {
  refreshInterval: null,
  refreshRate: 3000, // Refresh every 3 seconds

  init() {
    // Init Fogger
    this.initControlButton(DOM.foggerButton, DOM.foggerStatus, "fogger");

    // Init Fan1
    this.initControlButton(DOM.fan1Button, DOM.fan1Status, "fan1");

    // Init Fan2
    this.initControlButton(DOM.fan2Button, DOM.fan2Status, "fan2");

    // Auto toggles
    this.initAutoToggle(DOM.autoToggle, DOM.autoStatus);

    // Get initial states
    this.refreshDeviceStates();

    // Start auto-refresh
    this.startAutoRefresh();
  },

  startAutoRefresh() {
    // Clear existing interval if any
    if (this.refreshInterval) {
      clearInterval(this.refreshInterval);
    }

    // Start new refresh interval
    this.refreshInterval = setInterval(() => {
      this.refreshDeviceStates();
    }, this.refreshRate);

    console.log(`🔄 Device controls auto-refresh started (${this.refreshRate}ms)`);
  },

  stopAutoRefresh() {
    if (this.refreshInterval) {
      clearInterval(this.refreshInterval);
      this.refreshInterval = null;
      console.log('🛑 Device controls auto-refresh stopped');
    }
  },

  initControlButton(button, statusElement, deviceType) {
    if (!button || !statusElement) return;

    button.addEventListener("click", async () => {
      if (!AppState.autoMode) {
        const currentState = AppState[deviceType + "State"];
        const newState = !currentState;

        try {
          const result = await this.sendDeviceCommand(
            deviceType,
            newState ? "on" : "off"
          );

          if (result && result.state !== undefined) {
            AppState[deviceType + "State"] = result.state === "ON";
          } else {
            AppState[deviceType + "State"] = newState;
          }

          this.updateDeviceDisplay(deviceType);
          
          // Force immediate refresh to sync with server
          setTimeout(() => this.refreshDeviceStates(), 500);
        } catch (error) {
          console.error(`Failed to toggle ${deviceType}:`, error);
        }
      } else {
        this.showAutoModeMessage();
      }
    });
  },

  initAutoToggle(toggle, statusElement) {
    if (!toggle || !statusElement) return;

    toggle.addEventListener("click", async () => {
      const newAutoMode = !AppState.autoMode;
      await this.setAutoMode(newAutoMode);
      
      // Force immediate refresh after auto mode change
      setTimeout(() => this.refreshDeviceStates(), 500);
    });
  },

  updateDeviceDisplay(deviceType) {
    const state = AppState[deviceType + "State"];

    const button = DOM[`${deviceType}Button`];
    const status = DOM[`${deviceType}Status`];

    if (!button || !status) return;

    if (AppState.autoMode) {
      status.textContent = "AUTO";
      status.style.color = "#64748b";

      button.style.opacity = "0.7";
      button.style.cursor = "not-allowed";
      button.style.background = "#e2e8f0";
      button.style.color = "#475569";
      button.style.borderColor = "#cbd5e1";
      button.style.boxShadow = "none";
    } else {
      status.textContent = state ? "ON" : "OFF";
      status.style.color = state ? "#059669" : "#64748b";

      if (state) {
        // ON state - subtle green
        button.style.background = "#d1fae5";
        button.style.color = "#065f46";
        button.style.borderColor = "#a7f3d0";
        button.style.boxShadow = "0 1px 2px rgba(6, 95, 70, 0.1)";
      } else {
        // OFF state - gray
        button.style.background = "#f8fafc";
        button.style.color = "#475569";
        button.style.borderColor = "#e2e8f0";
        button.style.boxShadow = "0 1px 2px rgba(0, 0, 0, 0.05)";
      }
      button.style.opacity = "1";
      button.style.cursor = "pointer";
      button.style.transition = "all 0.2s ease";
    }
  },

  updateAutoModeDisplay() {
    const statusText = AppState.autoMode ? "Enabled" : "Disabled";

    if (DOM.autoToggle) {
      if (AppState.autoMode) {
        DOM.autoToggle.classList.add("active");
        DOM.autoToggle.style.background = "#d1fae5";
        DOM.autoToggle.style.color = "#065f46";
        DOM.autoToggle.style.borderColor = "#a7f3d0";
      } else {
        DOM.autoToggle.classList.remove("active");
        DOM.autoToggle.style.background = "#f8fafc";
        DOM.autoToggle.style.color = "#475569";
        DOM.autoToggle.style.borderColor = "#e2e8f0";
      }
    }

    if (DOM.autoStatus) {
      DOM.autoStatus.textContent = statusText;
      DOM.autoStatus.style.color = AppState.autoMode ? "#059669" : "#64748b";
    }

    ["fogger", "fan1", "fan2"].forEach(device => this.updateDeviceDisplay(device));
  },

  showAutoModeMessage() {
    Utils.showToast("Auto mode is enabled. Disable auto mode to use manual controls.", "warning", 3000);
  },

  async sendDeviceCommand(device, state) {
    console.log(`Command sent → ${device.toUpperCase()}: ${state}`);

    try {
      const endpoint = `/api/device/${device}/${state}`;
      const response = await fetch(endpoint, { method: "POST" });
      const result = await response.json();
      console.log("✅ Server response:", result);

      return result;
    } catch (error) {
      console.error("❌ Failed to send command:", error);
      throw error;
    }
  },

  async setAutoMode(enabled) {
    console.log(`🔄 Setting auto mode: ${enabled}`);

    try {
      const devices = ["fogger", "fan1", "fan2"];

      if (enabled) {
        const results = await Promise.all(
          devices.map(d =>
            fetch(`/api/device/${d}/auto`, { method: "POST" }).then(r => r.json())
          )
        );

        if (results.every(r => r.mode === "AUTO")) {
          AppState.autoMode = true;
          AppState.foggerState = results[0].state === "ON";
          AppState.fan1State = results[1].state === "ON";
          AppState.fan2State = results[2].state === "ON";
        } else {
          throw new Error("Failed to set all devices to AUTO");
        }
      } else {
        await Promise.all(
          devices.map(d =>
            fetch(`/api/device/${d}/off`, { method: "POST" })
          )
        );

        AppState.autoMode = false;
        AppState.foggerState = false;
        AppState.fan1State = false;
        AppState.fan2State = false;
      }

      this.updateAutoModeDisplay();
    } catch (error) {
      console.error("❌ Failed to set auto mode:", error);
      AppState.autoMode = !enabled; // rollback
      this.updateAutoModeDisplay();
    }
  },

  async refreshDeviceStates() {
    try {
      const devices = ["fogger", "fan1", "fan2"];
      const results = await Promise.all(
        devices.map(d =>
          fetch(`/api/device/${d}`).then(r => r.json())
        )
      );

      // Store previous states to detect changes
      const previousStates = {
        autoMode: AppState.autoMode,
        foggerState: AppState.foggerState,
        fan1State: AppState.fan1State,
        fan2State: AppState.fan2State
      };

      // Update current states
      AppState.autoMode = results.every(r => r.mode === "AUTO");
      AppState.foggerState = results[0].state === "ON";
      AppState.fan1State = results[1].state === "ON";
      AppState.fan2State = results[2].state === "ON";

      // Check if any state changed
      const stateChanged = 
        previousStates.autoMode !== AppState.autoMode ||
        previousStates.foggerState !== AppState.foggerState ||
        previousStates.fan1State !== AppState.fan1State ||
        previousStates.fan2State !== AppState.fan2State;

      // Only update display if states changed (to avoid unnecessary DOM updates)
      if (stateChanged) {
        console.log("🔄 Device states updated from server:", {
          autoMode: AppState.autoMode,
          fogger: `${results[0].mode}/${results[0].state}`,
          fan1: `${results[1].mode}/${results[1].state}`,
          fan2: `${results[2].mode}/${results[2].state}`
        });

        this.updateAutoModeDisplay();
      }

    } catch (error) {
      console.log("❌ Could not fetch device states:", error);
    }
  },

  // Method to manually trigger refresh (can be called from other components)
  forceRefresh() {
    this.refreshDeviceStates();
  },

  // Cleanup method to stop auto-refresh when needed
  destroy() {
    this.stopAutoRefresh();
  }
};

/* =========================
   CHARTS
========================= */
const Charts = {
  currentData: null,

  init() {
    this.initDatePicker();
    this.loadTrends();
    this.addChartClickHandlers();
  },

  initDatePicker() {
    const today = new Date().toISOString().split('T')[0];
    if (DOM.dateInput) {
      DOM.dateInput.value = today;
    }
  },

  addChartClickHandlers() {
    // Add click handlers to all chart containers except performance chart
    const chartSelectors = [
      '#environmentChart',
      '#tempChart', 
      '#humidChart',
      '#co2Chart',
      '#lightChart'
    ];

    chartSelectors.forEach(selector => {
      const element = document.querySelector(selector);
      if (element) {
        element.style.cursor = 'pointer';
        const container = element.closest('.chart-container');
        if (container) {
          container.style.cursor = 'pointer';
          container.addEventListener('click', (e) => {
            if (!this.currentData || !this.hasValidDataForModal(this.currentData, selector)) {
              Utils.showToast('No data available to display in modal view', 'warning', 3000);
              return;
            }
            
            const chartType = this.getChartTypeFromSelector(selector);
            const title = this.getModalTitle(chartType);
            Modal.open(title, this.currentData, chartType);
          });
        }
      }
    });
  },

  hasValidDataForModal(data, selector) {
    if (!data || data.length === 0) return false;

    const chartType = this.getChartTypeFromSelector(selector);
    return Modal.hasValidData(data, chartType);
  },

  getChartTypeFromSelector(selector) {
    const map = {
      '#environmentChart': 'environment',
      '#tempChart': 'temperature',
      '#humidChart': 'humidity', 
      '#co2Chart': 'co2',
      '#lightChart': 'light'
    };
    return map[selector] || 'environment';
  },

  getModalTitle(chartType) {
    const titles = {
      'environment': 'Environmental Trends - 24 Hour Overview',
      'temperature': 'Temperature Trends - 24 Hour Overview',
      'humidity': 'Humidity Trends - 24 Hour Overview',
      'co2': 'CO₂ Trends - 24 Hour Overview',
      'light': 'Light Intensity Trends - 24 Hour Overview'
    };
    return titles[chartType];
  },

  async loadTrends() {
    const selectedDate = DOM.dateInput ? DOM.dateInput.value : new Date().toISOString().split('T')[0];
    
    if (!selectedDate) {
      Utils.showToast("Please select a date", "warning", 3000);
      return;
    }

    // Show loading state
    this.showLoadingState(true);

    try {
      const data = await this.fetchDataByDate(selectedDate);
      console.log("Raw data from API:", data);
      
      if (!data || data.length === 0) {
        Utils.showToast("No data available for selected date", "warning", 4000);
        this.clearAllCharts();
        this.showNoDataState();
        return;
      }

      // Store current data for modal use
      this.currentData = this.processRawData(data);
      console.log("Processed data:", this.currentData);
      
      this.updateAllCharts(this.currentData);
      this.updateChartTitles(selectedDate);
      
      // Mark this date as available
      DatePicker.markDateAsAvailable(selectedDate);
      
      Utils.showToast(`Data loaded for ${selectedDate}`, "success", 2000);
    } catch (error) {
      console.error("Error loading data:", error);
      Utils.showToast("Failed to load data for the selected date", "error", 4000);
      this.clearAllCharts();
      this.showNoDataState();
    } finally {
      this.showLoadingState(false);
    }
  },

  showLoadingState(show) {
    const loadBtn = document.querySelector('button[onclick="loadTrends()"]');
    if (loadBtn) {
      if (show) {
        loadBtn.textContent = "Loading...";
        loadBtn.disabled = true;
      } else {
        loadBtn.textContent = "Load Trends";
        loadBtn.disabled = false;
      }
    }
  },

  showNoDataState() {
    // Add a visual indicator that no data is available
    const analyticsSection = document.getElementById('analytics');
    if (analyticsSection) {
      let noDataBanner = analyticsSection.querySelector('.no-data-banner');
      if (!noDataBanner) {
        noDataBanner = document.createElement('div');
        noDataBanner.className = 'no-data-banner';
        noDataBanner.innerHTML = `
          <div style="text-align: center; padding: 40px; background: #fef3c7; border-radius: 8px; margin: 20px 0;">
            <div style="font-size: 48px; margin-bottom: 16px;">📊</div>
            <div style="font-size: 18px; font-weight: 600; color: #92400e; margin-bottom: 8px;">No Data Available</div>
            <div style="font-size: 14px; color: #92400e;">Please select a different date or check your sensor connections</div>
          </div>
        `;
        analyticsSection.querySelector('.section-content').prepend(noDataBanner);
      }
    }
  },

  async fetchDataByDate(selectedDate) {
    const startDate = `${selectedDate} 00:00:00`;
    const endDate = `${selectedDate} 23:59:59`;
    
    console.log(`Fetching data from ${startDate} to ${endDate}`);
    
    try {
      const response = await fetch(`/api/historyrange?start=${encodeURIComponent(startDate)}&end=${encodeURIComponent(endDate)}`);
      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }
      const data = await response.json();
      console.log("API Response:", data);
      return data;
    } catch (error) {
      console.error('Fetch error:', error);
      throw error;
    }
  },

  processRawData(data) {
    if (!Array.isArray(data) || data.length === 0) {
      console.warn("No data to process");
      return [];
    }

    return data.map(item => {
      if (!item.timestamp) {
        console.warn("Item missing timestamp:", item);
        return null;
      }

      try {
        // Parse and format timestamp to show actual time in 24-hour format
        let date;
        if (item.timestamp.includes('T')) {
          date = new Date(item.timestamp);
        } else {
          date = new Date(item.timestamp.replace(' ', 'T'));
        }

        if (isNaN(date.getTime())) {
          console.warn("Invalid date:", item.timestamp);
          return null;
        }

        // Format as HH:MM in 24-hour format
        const hours = date.getHours().toString().padStart(2, '0');
        const minutes = date.getMinutes().toString().padStart(2, '0');
        const formattedTime = `${hours}:${minutes}`;

        return {
          timestamp: formattedTime,
          temperature: item.temperature !== null && !isNaN(parseFloat(item.temperature)) ? parseFloat(item.temperature) : null,
          humidity: item.humidity !== null && !isNaN(parseFloat(item.humidity)) ? parseFloat(item.humidity) : null,
          co2: item.co2 !== null && !isNaN(parseFloat(item.co2)) ? parseFloat(item.co2) : null,
          light: item.light !== null && !isNaN(parseFloat(item.light)) ? parseFloat(item.light) : null,
          // Keep original timestamp for reference
          originalTimestamp: item.timestamp
        };
      } catch (error) {
        console.warn("Error processing item:", item, error);
        return null;
      }
    }).filter(item => item !== null); // Remove null items
  },

  updateAllCharts(data) {
    console.log("Updating charts with data:", data);
    
    this.updateEnvironmentChart(data);
    this.updateTempChart(data);
    this.updateHumidChart(data);
    this.updateCO2Chart(data);
    this.updateLightChart(data);
    
    // Remove any existing no-data banner
    const noDataBanner = document.querySelector('.no-data-banner');
    if (noDataBanner) {
      noDataBanner.remove();
    }
    
    // Performance chart updates independently
    this.initPerformanceChart();
  },

  clearAllCharts() {
    const chartIds = ['environmentChart', 'tempChart', 'humidChart', 'co2Chart', 'lightChart', 'performanceChart'];
    
    chartIds.forEach(chartId => {
      const ctx = document.getElementById(chartId);
      if (ctx) {
        if (AppState[chartId.replace('Chart', '') + 'Chart']) {
          AppState[chartId.replace('Chart', '') + 'Chart'].destroy();
          AppState[chartId.replace('Chart', '') + 'Chart'] = null;
        }
        
        const noDataDiv = document.createElement('div');
        noDataDiv.className = 'no-data-message';
        noDataDiv.innerHTML = `
          <div style="text-align: center; padding: 40px; color: #666;">
            <div style="font-size: 48px; margin-bottom: 16px;">📊</div>
            <div style="font-size: 16px; font-weight: 500;">No data available</div>
            <div style="font-size: 14px; margin-top: 8px;">Select a different date or check sensor data</div>
          </div>
        `;
        ctx.innerHTML = '';
        ctx.appendChild(noDataDiv);
      }
    });
  },

  updateChartTitles(selectedDate) {
    const dateObj = new Date(selectedDate);
    const formattedDate = dateObj.toLocaleDateString('en-US', { 
      weekday: 'long', 
      year: 'numeric', 
      month: 'long', 
      day: 'numeric' 
    });
    
    const envTitle = document.querySelector('#environmentChart')?.closest('.chart-container')?.querySelector('.chart-title');
    const tempTitle = document.querySelector('#tempChart')?.closest('.chart-container')?.querySelector('.chart-title');
    const humidTitle = document.querySelector('#humidChart')?.closest('.chart-container')?.querySelector('.chart-title');
    const co2Title = document.querySelector('#co2Chart')?.closest('.chart-container')?.querySelector('.chart-title');
    const lightTitle = document.querySelector('#lightChart')?.closest('.chart-container')?.querySelector('.chart-title'); 
    
    if (envTitle) envTitle.textContent = `Environmental Trends - ${formattedDate} (Actual Data)`;
    if (tempTitle) tempTitle.textContent = `Temperature Trends - ${formattedDate} (Actual Data)`;
    if (humidTitle) humidTitle.textContent = `Humidity Trends - ${formattedDate} (Actual Data)`;
    if (co2Title) co2Title.textContent = `CO₂ Trends - ${formattedDate} (Actual Data)`;
    if (lightTitle) lightTitle.textContent = `Light Intensity Trends - ${formattedDate} (Actual Data)`;
  },

  updateEnvironmentChart(data) {
    const ctxEnv = document.getElementById('environmentChart');
    if (!ctxEnv) return;
    
    ctxEnv.innerHTML = '';
    
    if (AppState.envChart) {
      AppState.envChart.destroy();
    }

    const labels = data.map(d => d.timestamp);
    const temps = data.map(d => d.temperature);
    const humids = data.map(d => d.humidity);
    const co2s = data.map(d => d.co2);

    const hasData = temps.some(t => t !== null) || humids.some(h => h !== null) || co2s.some(c => c !== null);
    
    if (!hasData) {
      this.showNoDataMessage(ctxEnv);
      return;
    }

    try {
      AppState.envChart = new Chart(ctxEnv, {
        type: 'line',
        data: {
          labels,
          datasets: [
            { 
              label: 'Temperature (°C)', 
              data: temps,  
              borderColor: '#FF6B6B',  
              backgroundColor: 'rgba(255, 107, 107, 0.1)',
              tension: 0.1,
              fill: false,
              spanGaps: false,
              pointRadius: 3,
              pointHoverRadius: 6
            },
            { 
              label: 'Humidity (%)',    
              data: humids, 
              borderColor: '#4ECDC4',  
              backgroundColor: 'rgba(78, 205, 196, 0.1)',
              tension: 0.1,
              fill: false,
              spanGaps: false,
              pointRadius: 3,
              pointHoverRadius: 6
            },
            { 
              label: 'CO₂ (ppm)',       
              data: co2s,    
              borderColor: '#5fdb40ff', 
              backgroundColor: 'rgba(95, 219, 64, 0.1)',
              tension: 0.1,
              fill: false,
              spanGaps: false,
              pointRadius: 3,
              pointHoverRadius: 6
            }
          ]
        },
        options: { 
          responsive: true, 
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: true,
              position: 'top',
            },
            tooltip: {
              mode: 'index',
              intersect: false,
              callbacks: {
                label: function(context) {
                  let label = context.dataset.label || '';
                  if (label) {
                    label += ': ';
                  }
                  if (context.parsed.y !== null) {
                    label += context.parsed.y.toFixed(2);
                  } else {
                    label += 'No data';
                  }
                  return label;
                }
              }
            }
          },
          scales: {
            x: {
              title: {
                display: true,
                text: 'Time of Day (Actual Readings)'
              },
              ticks: {
                maxTicksLimit: 12
              }
            },
            y: {
              beginAtZero: false
            }
          }
        }
      });
    } catch (error) {
      console.error("Error creating environment chart:", error);
      this.showNoDataMessage(ctxEnv);
    }
  },

  updateTempChart(data) {
    const ctx = document.getElementById('tempChart');
    if (!ctx) return;
    
    ctx.innerHTML = '';
    if (AppState.tempChart) AppState.tempChart.destroy();

    const labels = data.map(d => d.timestamp);
    const temps = data.map(d => d.temperature);

    const hasData = temps.some(t => t !== null);
    if (!hasData) {
      this.showNoDataMessage(ctx);
      return;
    }

    try {
      AppState.tempChart = new Chart(ctx, {
        type: 'line',
        data: { 
          labels, 
          datasets: [{ 
            label: 'Temperature (°C)', 
            data: temps, 
            borderColor: '#FF6B6B', 
            backgroundColor: 'rgba(255, 107, 107, 0.2)',
            tension: 0.1,
            fill: false,
            spanGaps: false,
            pointRadius: 4,
            pointHoverRadius: 8
          }] 
        },
        options: {
          responsive: true, 
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
            tooltip: {
              callbacks: {
                label: function(context) {
                  return `Temperature: ${context.parsed.y}°C`;
                }
              }
            }
          },
          scales: { 
            x: {
              title: { display: true, text: 'Time of Day (Actual Readings)' },
              ticks: { maxTicksLimit: 12 }
            },
            y: { 
              title: { display: true, text: 'Temperature (°C)' },
              min: 15,
              max: 40,
              ticks: {
                stepSize: 5
              }
            } 
          }
        }
      });
    } catch (error) {
      console.error("Error creating temperature chart:", error);
      this.showNoDataMessage(ctx);
    }
  },

  updateHumidChart(data) {
    const ctx = document.getElementById('humidChart');
    if (!ctx) return;
    
    ctx.innerHTML = '';
    if (AppState.humidChart) AppState.humidChart.destroy();

    const labels = data.map(d => d.timestamp);
    const humids = data.map(d => d.humidity);

    const hasData = humids.some(h => h !== null);
    if (!hasData) {
      this.showNoDataMessage(ctx);
      return;
    }

    try {
      AppState.humidChart = new Chart(ctx, {
        type: 'line',
        data: { 
          labels, 
          datasets: [{ 
            label: 'Humidity (%)', 
            data: humids, 
            borderColor: '#4ECDC4', 
            backgroundColor: 'rgba(78, 205, 196, 0.2)',
            tension: 0.1,
            fill: false,
            spanGaps: false,
            pointRadius: 4,
            pointHoverRadius: 8
          }] 
        },
        options: {
          responsive: true, 
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
            tooltip: {
              callbacks: {
                label: function(context) {
                  return `Humidity: ${context.parsed.y}%`;
                }
              }
            }
          },
          scales: { 
            x: {
              title: { display: true, text: 'Time of Day (Actual Readings)' },
              ticks: { maxTicksLimit: 12 }
            },
            y: { 
              title: { display: true, text: 'Humidity (%)' },
              min: 0,
              max: 100,
              ticks: {
                stepSize: 20
              }
            } 
          }
        }
      });
    } catch (error) {
      console.error("Error creating humidity chart:", error);
      this.showNoDataMessage(ctx);
    }
  },

  updateCO2Chart(data) {
    const ctx = document.getElementById('co2Chart');
    if (!ctx) return;
    
    ctx.innerHTML = '';
    if (AppState.co2Chart) AppState.co2Chart.destroy();

    const labels = data.map(d => d.timestamp);
    const co2s = data.map(d => d.co2);

    const hasData = co2s.some(c => c !== null);
    if (!hasData) {
      this.showNoDataMessage(ctx);
      return;
    }

    try {
      AppState.co2Chart = new Chart(ctx, {
        type: 'line',
        data: { 
          labels, 
          datasets: [{ 
            label: 'CO₂ (ppm)', 
            data: co2s, 
            borderColor: '#5fdb40ff', 
            backgroundColor: 'rgba(95, 219, 64, 0.2)',
            tension: 0.1,
            fill: false,
            spanGaps: false,
            pointRadius: 4,
            pointHoverRadius: 8
          }] 
        },
        options: {
          responsive: true, 
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
            tooltip: {
              callbacks: {
                label: function(context) {
                  return `CO₂: ${context.parsed.y} ppm`;
                }
              }
            }
          },
          scales: { 
            x: {
              title: { display: true, text: 'Time of Day (Actual Readings)' },
              ticks: { maxTicksLimit: 12 }
            },
            y: { 
              title: { display: true, text: 'CO₂ (ppm)' },
              min: 0,
              max: 2000,
              ticks: {
                stepSize: 500
              }
            } 
          }
        }
      });
    } catch (error) {
      console.error("Error creating CO2 chart:", error);
      this.showNoDataMessage(ctx);
    }
  },

  updateLightChart(data) {
    const ctx = document.getElementById('lightChart');
    if (!ctx) return;
    
    ctx.innerHTML = '';
    if (AppState.lightChart) AppState.lightChart.destroy();

    const labels = data.map(d => d.timestamp);
    const lights = data.map(d => d.light);

    const hasData = lights.some(l => l !== null);
    if (!hasData) {
      this.showNoDataMessage(ctx);
      return;
    }

    try {
      AppState.lightChart = new Chart(ctx, {
        type: 'line',
        data: { 
          labels, 
          datasets: [{ 
            label: 'Light Intensity (lux)', 
            data: lights, 
            borderColor: '#FFD700', 
            backgroundColor: 'rgba(255, 215, 0, 0.2)',
            tension: 0.1,
            fill: false,
            spanGaps: false,
            pointRadius: 4,
            pointHoverRadius: 8
          }] 
        },
        options: {
          responsive: true, 
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
            tooltip: {
              callbacks: {
                label: function(context) {
                  return `Light: ${context.parsed.y} lux`;
                }
              }
            }
          },
          scales: { 
            x: { 
              title: { display: true, text: 'Time of Day (Actual Readings)' },
              ticks: { maxTicksLimit: 12 }
            },
            y: { 
              title: { display: true, text: 'Light Intensity (lux)' },
              min: 0,
              max: 1500,
              ticks: {
                stepSize: 300
              }
            } 
          }
        }
      });
    } catch (error) {
      console.error("Error creating light chart:", error);
      this.showNoDataMessage(ctx);
    }
  },

  showNoDataMessage(canvasElement) {
    const noDataDiv = document.createElement('div');
    noDataDiv.className = 'no-data-message';
    noDataDiv.innerHTML = `
      <div style="text-align: center; padding: 40px; color: #666;">
        <div style="font-size: 48px; margin-bottom: 16px;">📊</div>
        <div style="font-size: 16px; font-weight: 500;">No data available</div>
        <div style="font-size: 14px; margin-top: 8px;">Select a different date or check sensor data</div>
      </div>
    `;
    canvasElement.appendChild(noDataDiv);
  },

  initPerformanceChart() {
    const saved = JSON.parse(localStorage.getItem("perfCounts")) || null;

    if (saved) {
      AppState.perfCounts = saved.counts;
      AppState.perfCountsLastReset = saved.lastReset;
    } else {
      AppState.perfCounts = { optimal: 0, warning: 0, critical: 0 };
      AppState.perfCountsLastReset = Date.now();
    }

    const now = Date.now();
    const DAY = 24 * 60 * 60 * 1000;

    if (now - AppState.perfCountsLastReset >= DAY) {
      AppState.perfCounts = { optimal: 0, warning: 0, critical: 0 };
      AppState.perfCountsLastReset = now;
    }

    Promise.all([
      fetch('/api/temp').then(r => r.json()),
      fetch('/api/humid').then(r => r.json()),
      fetch('/api/co2').then(r => r.json()),
      fetch('/api/light').then(r => r.json())
    ])
    .then(([temp, humid, co2, light]) => {
      const statusResults = [];

       
     if (temp.value > 32) statusResults.push("critical");
      else if (temp.value > 28) statusResults.push("warning");
      else if (temp.value < 20) statusResults.push("warning");
      else statusResults.push("optimal");

     
      if (humid.value < 75) statusResults.push("critical");
      else if (humid.value < 79.9) statusResults.push("warning");
      else statusResults.push("optimal");

      
      if (co2.value > 1000) statusResults.push("critical");
      else if (co2.value > 900) statusResults.push("warning");
      else statusResults.push("optimal");

      if (light.value < 200 || light.value > 1200) statusResults.push("critical");
      else if (light.value < 300 || light.value > 1000) statusResults.push("warning");
      else statusResults.push("optimal");

      statusResults.forEach(s => AppState.perfCounts[s]++);

      localStorage.setItem("perfCounts", JSON.stringify({
        counts: AppState.perfCounts,
        lastReset: AppState.perfCountsLastReset
      }));

      const ctxPerf = document.getElementById('performanceChart');
      if (!ctxPerf) return;

      // Check if we have any performance data
      const totalReadings = AppState.perfCounts.optimal + AppState.perfCounts.warning + AppState.perfCounts.critical;
      
      if (totalReadings === 0) {
        // No data available - show message
        if (AppState.perfChart) {
          AppState.perfChart.destroy();
          AppState.perfChart = null;
        }
        
        ctxPerf.innerHTML = `
          <div style="text-align: center; padding: 40px; color: #666;">
            <div style="font-size: 48px; margin-bottom: 16px;">📊</div>
            <div style="font-size: 16px; font-weight: 500;">No Performance Data</div>
            <div style="font-size: 14px; margin-top: 8px;">Performance data will appear after sensor readings</div>
          </div>
        `;
        
        // Hide reset label
        let resetLabel = document.getElementById("perfResetLabel");
        if (resetLabel) {
          resetLabel.style.display = 'none';
        }
        
        return;
      }

      if (AppState.perfChart) {
        AppState.perfChart.data.datasets[0].data = [
          AppState.perfCounts.optimal,
          AppState.perfCounts.warning,
          AppState.perfCounts.critical
        ];
        AppState.perfChart.update();
      } else {
        // Clear any existing no-data message
        ctxPerf.innerHTML = '';
        
        AppState.perfChart = new Chart(ctxPerf, {
          type: 'doughnut',
          data: {
            labels: ['Optimal', 'Warning', 'Critical'],
            datasets: [{
              data: [
                AppState.perfCounts.optimal,
                AppState.perfCounts.warning,
                AppState.perfCounts.critical
              ],
              backgroundColor: ['#4CAF50', '#FFC107', '#F44336'],
              borderWidth: 2,
              borderColor: '#ffffff'
            }]
          },
          options: { 
            responsive: true, 
            maintainAspectRatio: false, 
            plugins: { 
              legend: { 
                position: "bottom",
                labels: {
                  padding: 20,
                  usePointStyle: true,
                  pointStyle: 'circle'
                }
              },
              title: {
                display: true,
                text: "Today's Performance",
                font: {
                  size: 16,
                  weight: 'bold'
                },
                padding: 20
              },
              tooltip: {
                callbacks: {
                  label: function(context) {
                    const label = context.label || '';
                    const value = context.raw || 0;
                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                    const percentage = total > 0 ? Math.round((value / total) * 100) : 0;
                    return `${label}: ${value} (${percentage}%)`;
                  }
                }
              }
            },
            cutout: '60%',
            animation: {
              animateScale: true,
              animateRotate: true
            }
          }
        });
      }

      let resetLabel = document.getElementById("perfResetLabel");
      if (!resetLabel) {
        resetLabel = document.createElement("div");
        resetLabel.id = "perfResetLabel";
        resetLabel.style.textAlign = "center";
        resetLabel.style.marginTop = "6px";
        resetLabel.style.fontSize = "12px";
        resetLabel.style.color = "#666";
        ctxPerf.parentNode.appendChild(resetLabel);
      }
      resetLabel.textContent = "Last Reset: " + new Date(AppState.perfCountsLastReset).toLocaleString();
      resetLabel.style.display = 'block';
    })
    .catch(err => {
      console.error("Perf chart error:", err);
      
      const ctxPerf = document.getElementById('performanceChart');
      if (ctxPerf) {
        ctxPerf.innerHTML = `
          <div style="text-align: center; padding: 40px; color: #666;">
            <div style="font-size: 48px; margin-bottom: 16px;">❌</div>
            <div style="font-size: 16px; font-weight: 500;">Failed to load performance data</div>
            <div style="font-size: 14px; margin-top: 8px;">Please check your connection</div>
          </div>
        `;
      }
    });
  }
};

// Global function for the button onclick event
function loadTrends() {
  Charts.loadTrends();
}

/* =========================
   NOTIFICATIONS
========================= */
const Notifications = {
  init() {
    if (!DOM.notificationBell || !DOM.notificationDropdown) {
      console.error("Notification DOM not ready");
      return;
    }

    // Load lastAlertId from localStorage on init, but set a reasonable starting point
    const storedLastAlertId = localStorage.getItem('lastAlertId');
    AppState.lastAlertId = storedLastAlertId ? parseInt(storedLastAlertId) : 0;
    
    // If lastAlertId is 0, try to get a reasonable starting point from current alerts
    if (AppState.lastAlertId === 0) {
      this.initializeLastAlertId();
    }

    DOM.notificationBell.addEventListener("click", (e) => {
      e.stopPropagation();
      DOM.notificationDropdown.classList.toggle("active");
    });

    DOM.notificationDropdown.addEventListener("click", (e) => {
      e.stopPropagation();
    });

    document.addEventListener("click", () => {
      DOM.notificationDropdown.classList.remove("active");
    });

    DOM.markAllRead.addEventListener("click", () => {
      this.resetNotificationCount();
    });

    if ("Notification" in window) {
      Notification.requestPermission();
    }

    setInterval(() => {
      document.querySelectorAll(".time").forEach(el => {
        const iso = el.getAttribute("data-timestamp");
        if (iso) el.textContent = Utils.timeAgo(new Date(iso + " UTC"));
      });
    }, 5000);
  },

  // Initialize lastAlertId to a reasonable starting point
  async initializeLastAlertId() {
    try {
      const response = await fetch("/api/alerts");
      const alerts = await response.json();
      
      if (alerts && alerts.length > 0) {
        // Find the most recent alert and set lastAlertId to its ID minus 1
        // This ensures we only get truly new alerts, not existing ones
        const maxAlertId = Math.max(...alerts.map(alert => alert.AlertID));
        AppState.lastAlertId = maxAlertId;
        localStorage.setItem('lastAlertId', maxAlertId.toString());
        console.log(`Initialized lastAlertId to ${maxAlertId} from current alerts`);
      }
    } catch (error) {
      console.error("Failed to initialize lastAlertId:", error);
    }
  },

  getSensorIcon(message) {
    const lowerMessage = message.toLowerCase();
    
    if (lowerMessage.includes('temperature') || lowerMessage.includes('temp')) {
      return '🌡️';
    } else if (lowerMessage.includes('humidity') || lowerMessage.includes('humid')) {
      return '💧';
    } else if (lowerMessage.includes('co2') || lowerMessage.includes('carbon')) {
      return '🌬️';
    } else if (lowerMessage.includes('light') || lowerMessage.includes('lux')) {
      return '☀️';
    } else if (lowerMessage.includes('fogger') || lowerMessage.includes('mist')) {
      return '💨';
    } else if (lowerMessage.includes('fan') || lowerMessage.includes('exhaust')) {
      return '🌀';
    } else if (lowerMessage.includes('system') || lowerMessage.includes('auto')) {
      return '🤖';
    } else if (lowerMessage.includes('critical') || lowerMessage.includes('emergency')) {
      return '🚨';
    } else if (lowerMessage.includes('warning') || lowerMessage.includes('alert')) {
      return '⚠️';
    } else {
      return 'ℹ️';
    }
  },

  resetNotificationCount() {
    AppState.unreadCount = 0;
    DOM.notificationCount.textContent = "0";
    DOM.notificationCount.classList.add("hidden");
    DOM.notificationCount.classList.remove("heartbeat");
    DOM.notificationCount.classList.remove("pulse");
    document.querySelectorAll(".notification-item.fresh, .alert-item.fresh")
      .forEach(el => el.classList.remove("fresh"));
    
    // Also reset lastAlertId to current max when marking all as read
    this.syncLastAlertId();
  },

  // Sync lastAlertId with the current maximum alert ID
  async syncLastAlertId() {
    try {
      const response = await fetch("/api/alerts");
      const alerts = await response.json();
      
      if (alerts && alerts.length > 0) {
        const maxAlertId = Math.max(...alerts.map(alert => alert.AlertID));
        AppState.lastAlertId = maxAlertId;
        localStorage.setItem('lastAlertId', maxAlertId.toString());
      }
    } catch (error) {
      console.error("Failed to sync lastAlertId:", error);
    }
  },

  autoResetNotificationCount() {
    // Auto reset notification count after 30 seconds if there are unread notifications
    if (AppState.unreadCount > 0) {
      setTimeout(() => {
        this.resetNotificationCount();
        console.log("Notification count auto-reset after 10 seconds");
      }, 10000); // 10 seconds
    }
  },

  render(alerts) {
    // Clear the notification list first
    DOM.notificationList.innerHTML = '';
    
    // If there are no alerts, show the empty message
    if (!alerts || alerts.length === 0) {
      const emptyDiv = document.createElement("div");
      emptyDiv.className = "notification-empty";
      emptyDiv.innerHTML = `
        <div class="notification-empty-icon">🔕</div>
        <div>No new notifications</div>
      `;
      DOM.notificationList.appendChild(emptyDiv);
      
      // Reset count if no alerts
      if (AppState.unreadCount > 0) {
        this.resetNotificationCount();
      }
      return;
    }

    // Filter to only show new alerts (AlertID > lastAlertId)
    const newAlerts = alerts.filter(alert => alert.AlertID > AppState.lastAlertId);
    
    // If no new alerts, show empty message
    if (newAlerts.length === 0) {
      const emptyDiv = document.createElement("div");
      emptyDiv.className = "notification-empty";
      emptyDiv.innerHTML = `
        <div class="notification-empty-icon">🔕</div>
        <div>No new notifications</div>
      `;
      DOM.notificationList.appendChild(emptyDiv);
      return;
    }

    // Only show a maximum of 5 new alerts at a time to prevent overwhelming the user
    const alertsToShow = newAlerts.slice(0, 5);

    // Render the new alerts
    alertsToShow.forEach(alert => {
      // Use sensor-specific icons based on message content
      const icon = this.getSensorIcon(alert.Message);

      const createdAt = new Date(alert.TimeStamp + " UTC");
      const timeText  = Utils.timeAgo(createdAt);

      const div = document.createElement("div");
      div.classList.add("notification-item", "fresh");
      div.innerHTML = `
        <div class="notification-icon">${icon}</div>
        <div class="notification-content">
          <div class="title">${alert.Message}</div>
          <small class="time" data-timestamp="${alert.TimeStamp}">${timeText}</small>
        </div>
      `;

      DOM.notificationList.prepend(div);

      // Update the lastAlertId to the highest ID and save to localStorage
      AppState.lastAlertId = Math.max(AppState.lastAlertId, alert.AlertID);
      localStorage.setItem('lastAlertId', AppState.lastAlertId.toString());
    });

    // Update unread count (limited to max 5)
    AppState.unreadCount = Math.min(alertsToShow.length, 5);
    DOM.notificationCount.textContent = AppState.unreadCount;
    
    if (AppState.unreadCount > 0) {
      DOM.notificationCount.classList.remove("hidden");

      // Add heartbeat animation
      DOM.notificationCount.classList.add("heartbeat");

      // Remove the animation class after it completes to allow re-triggering
      setTimeout(() => {
        DOM.notificationCount.classList.remove("heartbeat");
        if (AppState.unreadCount > 0) {
          DOM.notificationCount.classList.add("pulse");
        }
      }, 600);

      // Auto remove fresh class after 10 seconds (same as alerts)
      setTimeout(() => {
        document.querySelectorAll(".notification-item.fresh").forEach(item => {
          item.classList.remove("fresh");
        });
      }, 10000);
    } else {
      DOM.notificationCount.classList.add("hidden");
    }

    // Auto reset notification count after 10 seconds
    this.autoResetNotificationCount();

    // Limit to 5 notifications max
    while (DOM.notificationList.children.length > 5) {
      DOM.notificationList.removeChild(DOM.notificationList.lastChild);
    }
  },

  refreshAlertsAndNotifications() {
    fetch("/api/alerts")
      .then(res => res.json())
      .then(alerts => {
        Notifications.render(alerts);
        Alerts.render(alerts);
      })
      .catch(err => console.error("Failed to fetch alerts/notifications:", err));
  }
};

/* =========================
   ALERTS LIST
========================= */
const Alerts = {
  // Only show alerts from the last 2 hours (adjust as needed)
  maxAlertAge: 10 * 60 * 1000,

  getSensorIcon(message) {
    const lowerMessage = message.toLowerCase();
    
    if (lowerMessage.includes('temperature') || lowerMessage.includes('temp')) {
      return '🌡️';
    } else if (lowerMessage.includes('humidity') || lowerMessage.includes('humid')) {
      return '💧';
    } else if (lowerMessage.includes('co2') || lowerMessage.includes('carbon')) {
      return '🌬️';
    } else if (lowerMessage.includes('light') || lowerMessage.includes('lux')) {
      return '☀️';
    } else if (lowerMessage.includes('fogger') || lowerMessage.includes('mist')) {
      return '💨';
    } else if (lowerMessage.includes('fan') || lowerMessage.includes('exhaust')) {
      return '🌀';
    } else if (lowerMessage.includes('system') || lowerMessage.includes('auto')) {
      return '🤖';
    } else if (lowerMessage.includes('critical') || lowerMessage.includes('emergency')) {
      return '🚨';
    } else if (lowerMessage.includes('warning') || lowerMessage.includes('alert')) {
      return '⚠️';
    } else {
      return 'ℹ️';
    }
  },

  render(alerts) {
    DOM.alertsList.innerHTML = "";
    
    if (!alerts || alerts.length === 0) {
      const emptyDiv = document.createElement("div");
      emptyDiv.className = "alert-empty";
      emptyDiv.innerHTML = `
        <div class="alert-empty-icon">📋</div>
        <div>No recent alerts</div>
      `;
      DOM.alertsList.appendChild(emptyDiv);
      return;
    }

    const now = Date.now();
    const recentAlerts = alerts
      .filter(alert => {
        if (!alert.TimeStamp) return false;
        const alertTime = new Date(alert.TimeStamp + " UTC").getTime();
        return (now - alertTime) <= this.maxAlertAge;
      })
      .slice(0, 10); // Limit to 10 most recent

    if (recentAlerts.length === 0) {
      const emptyDiv = document.createElement("div");
      emptyDiv.className = "alert-empty";
      emptyDiv.innerHTML = `
        <div class="alert-empty-icon">📋</div>
        <div>No alerts in the last 2 hours</div>
      `;
      DOM.alertsList.appendChild(emptyDiv);
      return;
    }

    recentAlerts.forEach(alert => {
      let cssClass = "alert-info";
      
      // Use sensor-specific icons based on message content
      const icon = this.getSensorIcon(alert.Message);

      // Set CSS class based on severity
      if (alert.Severity === "Critical") { 
        cssClass = "alert-critical"; 
      } else if (alert.Severity === "Warning") { 
        cssClass = "alert-warning"; 
      }

      const createdAt = new Date(alert.TimeStamp + " UTC");
      const timeText  = Utils.timeAgo(createdAt);

      const div = document.createElement("div");
      div.classList.add("alert-item", cssClass);

      const ageSeconds = (now - createdAt.getTime()) / 1000;
      if (ageSeconds < 10) {
        div.classList.add("fresh");
        setTimeout(() => div.classList.remove("fresh"), 10000);
      }

      div.innerHTML = `
        <div class="alert-icon">${icon}</div>
        <div class="alert-content">
          <div class="title">${alert.Message}</div>
          <small class="time" data-timestamp="${alert.TimeStamp}">${timeText}</small>
        </div>
      `;
      DOM.alertsList.appendChild(div);
    });
  },

  // Method to change how far back we show alerts (can be called from settings)
  setMaxAlertAge(hours) {
    this.maxAlertAge = hours * 60 * 60 * 1000;
    console.log(`Alerts will now show from last ${hours} hours`);
  }
};

/* =========================
   SYSTEM STATUS
========================= */
const SystemStatus = {
  update() {
    fetch('/api/status')
      .then(res => res.json())
      .then(data => {
        const statusIndicator = document.querySelector('.status-indicator');
        const details = document.querySelector('.status-details');
        if (!statusIndicator || !details) return;

        statusIndicator.style.background = (data.status === "Online") ? "#10b981" : "#ef4444";
        details.innerHTML = `
          <div>Uptime: ${data.uptime}%</div>
          <div>Last sync: ${data.lastSync ? new Date(data.lastSync).toLocaleTimeString() : 'Never'}</div>
        `;
      })
      .catch(err => console.error("Status check failed", err));
  }
};

/* =========================
   SENSOR DATA - UPDATED WITH CONSISTENCY CHECKS
========================= */
const SensorData = {
  update() {
    const currentTime = Date.now();

    // Temperature
    fetch('/api/temp')
      .then(res => res.json())
      .then(data => {
        if (data && data.value !== undefined) {
          const tempCard = document.querySelector('#temp-value').closest('.metric-card');
          const tempValue = parseFloat(data.value);
          
          // Check consistency before updating display
          const consistencyCheck = ConsistencyMonitor.checkReading('temperature', tempValue, currentTime);
          
          if (consistencyCheck.valid) {
            document.getElementById('temp-value').textContent = data.value + "°C";
            
            // Use seconds ago format instead of timestamp
            if (data.timestamp) {
              const serverTime = new Date(data.timestamp);
              document.getElementById('temp-time').textContent = Utils.timeAgo(serverTime);
            } else {
              document.getElementById('temp-time').textContent = Utils.timeAgo(new Date());
            }
            
            Utils.updateBadge(tempCard, tempValue, 'Temperature');
          } else {
            // Reading was flagged as suspicious - you could choose to not update the display
            // or show a special state
            console.warn('Temperature reading flagged:', consistencyCheck.message);
          }
        }
      })
      .catch(err => console.log('Temperature fetch failed:', err));

    // Humidity  
    fetch('/api/humid')
      .then(res => res.json())
      .then(data => {
        if (data && data.value !== undefined) {
          const humidCard = document.querySelector('#humid-value').closest('.metric-card');
          const humidValue = parseFloat(data.value);
          
          const consistencyCheck = ConsistencyMonitor.checkReading('humidity', humidValue, currentTime);
          
          if (consistencyCheck.valid) {
            document.getElementById('humid-value').textContent = data.value + "%";
            
            // Use seconds ago format instead of timestamp
            if (data.timestamp) {
              const serverTime = new Date(data.timestamp);
              document.getElementById('humid-time').textContent = Utils.timeAgo(serverTime);
            } else {
              document.getElementById('humid-time').textContent = Utils.timeAgo(new Date());
            }
            
            Utils.updateBadge(humidCard, humidValue, 'Humidity');
          } else {
            console.warn('Humidity reading flagged:', consistencyCheck.message);
          }
        }
      })
      .catch(err => console.log('Humidity fetch failed:', err));

    // CO2
    fetch('/api/co2')
      .then(res => res.json())
      .then(data => {
        if (data && data.value !== undefined) {
          const co2Card = document.querySelector('#co2-value').closest('.metric-card');
          const co2Value = parseFloat(data.value);
          
          const consistencyCheck = ConsistencyMonitor.checkReading('co2', co2Value, currentTime);
          
          if (consistencyCheck.valid) {
            document.getElementById('co2-value').textContent = data.value + " ppm";
            
            // Use seconds ago format instead of timestamp
            if (data.timestamp) {
              const serverTime = new Date(data.timestamp);
              document.getElementById('co2-time').textContent = Utils.timeAgo(serverTime);
            } else {
              document.getElementById('co2-time').textContent = Utils.timeAgo(new Date());
            }
            
            Utils.updateBadge(co2Card, co2Value, 'CO2');
          } else {
            console.warn('CO2 reading flagged:', consistencyCheck.message);
          }
        }
      })
      .catch(err => console.log('CO2 fetch failed:', err));

    // Light
    fetch('/api/light')
      .then(res => res.json())
      .then(data => {
        if (data && data.value !== undefined) {
          const lightCard = document.querySelector('#light-value').closest('.metric-card');
          const lightValue = parseFloat(data.value);
          
          const consistencyCheck = ConsistencyMonitor.checkReading('light', lightValue, currentTime);
          
          if (consistencyCheck.valid) {
            document.getElementById('light-value').textContent = data.value + " lux";
            
            // Use seconds ago format instead of timestamp
            if (data.timestamp) {
              const serverTime = new Date(data.timestamp);
              document.getElementById('light-time').textContent = Utils.timeAgo(serverTime);
            } else {
              document.getElementById('light-time').textContent = Utils.timeAgo(new Date());
            }
            
            Utils.updateBadge(lightCard, lightValue, { min: 300, max: 1000 });
          } else {
            console.warn('Light reading flagged:', consistencyCheck.message);
          }
        }
      })
      .catch(err => console.log('Light sensor fetch failed:', err));
  }
};

/* =========================
   CONSISTENCY MONITORING
========================= */
const ConsistencyMonitor = {
  lastReadings: {
    temperature: { value: null, timestamp: null },
    humidity: { value: null, timestamp: null },
    co2: { value: null, timestamp: null },
    light: { value: null, timestamp: null }
  },

  rateLimits: {
    temperature: 5.0,    // °C per second
    humidity: 10.0,      // % per second
    co2: 200.0,         // ppm per second
    light: 300.0        // lux per second
  },

  init() {
    console.log('🔍 Consistency Monitor initialized');
  },

  checkReading(sensorType, currentValue, currentTimestamp) {
    const lastReading = this.lastReadings[sensorType];
    
    // If no previous reading, store and return valid
    if (!lastReading.value || !lastReading.timestamp) {
      this.lastReadings[sensorType] = {
        value: currentValue,
        timestamp: currentTimestamp
      };
      return { valid: true, rate: 0 };
    }

    const timeDiff = (currentTimestamp - lastReading.timestamp) / 1000; // Convert to seconds
    const valueDiff = Math.abs(currentValue - lastReading.value);
    
    // Avoid division by zero
    const rateOfChange = timeDiff > 0 ? valueDiff / timeDiff : 0;

    // Check if rate exceeds limit
    if (rateOfChange > this.rateLimits[sensorType]) {
      console.warn(`🚨 ${sensorType} sudden change detected: ${valueDiff} in ${timeDiff.toFixed(1)}s (rate: ${rateOfChange.toFixed(2)}/s)`);
      
      // Show visual warning on dashboard
      this.showVisualWarning(sensorType, rateOfChange);
      
      return { 
        valid: false, 
        rate: rateOfChange,
        message: `Sudden ${sensorType} change: ${rateOfChange.toFixed(2)}/sec`
      };
    }

    // Update last reading if valid
    this.lastReadings[sensorType] = {
      value: currentValue,
      timestamp: currentTimestamp
    };

    return { valid: true, rate: rateOfChange };
  },

  showVisualWarning(sensorType, rate) {
    const sensorCard = document.querySelector(`#${sensorType.toLowerCase()}-value`).closest('.metric-card');
    const badge = sensorCard.querySelector('.status-badge');
    
    if (badge) {
      // Store original state
      if (!badge.dataset.originalText) {
        badge.dataset.originalText = badge.textContent;
        badge.dataset.originalClass = badge.className;
      }
      
      // Show warning state
      badge.textContent = 'SENSOR NOISE';
      badge.className = 'status-badge status-critical';
      badge.style.animation = 'pulse 0.5s infinite alternate';
      
      // Add tooltip
      badge.title = `High rate of change: ${rate.toFixed(2)}/sec`;
      
      // Restore after 5 seconds
      setTimeout(() => {
        if (badge.dataset.originalText) {
          badge.textContent = badge.dataset.originalText;
          badge.className = badge.dataset.originalClass;
          badge.style.animation = '';
        }
      }, 5000);
    }
  },

  // Method to manually reset monitoring (useful for testing)
  reset() {
    this.lastReadings = {
      temperature: { value: null, timestamp: null },
      humidity: { value: null, timestamp: null },
      co2: { value: null, timestamp: null },
      light: { value: null, timestamp: null }
    };
    console.log('🔁 Consistency Monitor reset');
  }
};

/* =========================
   BOOTSTRAP
========================= */
document.addEventListener('DOMContentLoaded', function () {
  Navigation.init();
  Sidebar.init();
  Modal.init();
  DatePicker.init();
  DeviceControls.init();
  Charts.init();
  Notifications.init();
  ConsistencyMonitor.init(); 

  // Initialize User Manager
  userManager = new UserManager();
  

  // intervals
  setInterval(SensorData.update, 5000);
  setInterval(SystemStatus.update, 5000);
  setInterval(Notifications.refreshAlertsAndNotifications, 15000);
  setInterval(Charts.initEnvironmentChart, 60000);
  setInterval(Charts.initTempChart, 60000);
  setInterval(Charts.initHumidChart, 60000);
  setInterval(Charts.initCO2Chart, 60000);
  setInterval(Charts.initLightChart, 60000);
  setInterval(Charts.initPerformanceChart, 5000);

  // initial load
  SensorData.update();
  SystemStatus.update();
  Notifications.refreshAlertsAndNotifications();
  Charts.initEnvironmentChart();
  Charts.initTempChart();
  Charts.initHumidChart();
  Charts.initCO2Chart();
  Charts.initLightChart();
  Charts.initPerformanceChart();

  console.log('✅ ShroomTech Dashboard initialized successfully!');
});
</script>
</body>
</html>
