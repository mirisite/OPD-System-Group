
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Notifications</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            margin: 0;
            padding: 0;
        }

        /* MAIN LAYOUT */
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            min-width: 0;
            margin-left: 280px;
        }

        .container {
            width: 100%;
            max-width: 100%;
            margin: auto;
            padding: 30px;
        }

        /* HEADER */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            background: white;
            padding: 22px 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .header h2 {
            color: #333;
            font-size: 23px;
            margin: 0;
        }

        .back-btn {
            text-decoration: none;
            color: white;
            background: linear-gradient(135deg, #667eea, #764ba2);
            padding: 11px 18px;
            border-radius: 8px;
            font-size: 13px;
            transition: 0.3s;
        }

        .back-btn:hover {
            opacity: 0.85;
            color: white;
        }

        /* UNREAD COUNT */
        .unread-count {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            color: #555;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        }

        .unread-count strong {
            color: #667eea;
            font-size: 18px;
        }

        /* NOTIFICATIONS */
        .notification {
            background: white;
            padding: 22px;
            border-radius: 12px;
            margin-bottom: 16px;
            border-left: 5px solid #667eea;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
            transition: 0.2s;
        }

        .notification.unread {
            background: #eef2ff;
        }

        .notification h3 {
            margin-top: 0;
            color: #333;
            font-size: 17px;
        }

        .notification p {
            color: #666;
            line-height: 1.6;
        }

        .date {
            color: #777;
            font-size: 13px;
        }

        .notification-status {
            color: #667eea;
            font-size: 13px;
        }

        /* EMPTY STATE */
        .empty {
            background: white;
            padding: 50px 30px;
            text-align: center;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .empty i {
            font-size: 45px;
            color: #a5a9c5;
            margin-bottom: 15px;
        }

        .empty h3 {
            color: #444;
        }

        .empty p {
            color: #888;
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
            }

            .container {
                padding: 18px;
            }

            .header {
                padding: 18px;
                flex-wrap: wrap;
                gap: 15px;
            }
        }
    </style>
</head>

<body>

<div class="dashboard-container">

    @include('doctor.sidebar-doctor')

    <div class="main-content">

        <div class="container">

            <div class="header">
                <h2><i class="fas fa-bell"></i> Doctor Notifications</h2>

                <a href="{{ route('doctor.dashboard-doctor') }}" class="back-btn">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>

            <div class="unread-count">
                Unread Notifications:
                <strong>{{ $unreadNotificationsCount }}</strong>
            </div>

            @forelse($notifications as $notification)

                <div class="notification {{ $notification->is_read == 0 ? 'unread' : '' }}">

                    <h3>{{ $notification->title }}</h3>

                    <p>{{ $notification->message }}</p>

                    <small class="date">
                        {{ $notification->created_at }}
                    </small>

                    <p class="notification-status">
                        <strong>
                            {{ $notification->is_read == 1 ? 'Read' : 'Unread' }}
                        </strong>
                    </p>

                </div>

            @empty

                <div class="empty">
                    <i class="fas fa-bell-slash"></i>
                    <h3>No notifications yet</h3>
                    <p>You will see appointment updates here.</p>
                </div>

            @endforelse

        </div>
    </div>
</div>

</body>
</html>
