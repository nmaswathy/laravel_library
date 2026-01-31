


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
        .welcome-section {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 15px;
            padding: 35px;
            color: #1e293b;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        .stat-card-simple {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 24px;
            transition: all 0.2s ease;
            cursor: pointer;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .stat-card-simple:hover {
            border-color: #10B981;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
            transform: translateY(-2px);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        .icon-books {
            background: #ecfdf5;
            color: #10B981;
        }

        .icon-users {
            background: #eff6ff;
            color: #3B82F6;
        }

        .icon-issued {
            background: #fffbeb;
            color: #F59E0B;
        }

        .icon-pending {
            background: #fef2f2;
            color: #EF4444;
        }

        .icon-fines {
            background: #f5f3ff;
            color: #8B5CF6;
        }

        .stat-title {
            color: #64748b;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.025em;
            margin-bottom: 5px;
        }

        .stat-count {
            color: #1e293b;
            font-size: 1.75rem;
            font-weight: 700;
            margin: 0;
        }

        .datetime-chip {
            background: #f1f5f9;
            padding: 6px 16px;
            border-radius: 8px;
            font-size: 0.8rem;
            color: #64748b;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin-top: 10px;
        }
    </style>
</head>

<body>

    <?php include "../admin_header.php"; ?>

    <div class="main-wrapper">
        <div class="container-fluid px-5 pb-5">
            <!-- Welcome Header -->
            <div class="welcome-section">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <h1 class="fw-bold mb-2">Welcome  Admin!</h1>
                       
                        <div class="datetime-chip">
                            <span><i class="fa fa-calendar me-2"></i><span id="date"></span></span>
                            <span class="opacity-50">|</span>
                            <span><i class="fa fa-clock-o me-2"></i><span id="time"></span></span>
                        </div>
                    </div>

                   <div class="col-md-10 p-4">
                         @yield('dashboard')
                    </div>
                </div>
                
        
        
        
</div>    </div>
    </div>

    
   </body>

</html>