<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gamer Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #e94560;
            --secondary: #0f3460;
            --dark: #1a1a2e;
            --darker: #16213e;
            --light: #fdfdff;
            --accent: #ff7a8a;
            --gradient: linear-gradient(135deg, #fa5959, #fa7070);
            --dark-gradient: linear-gradient(90deg, #0f3460, #1a1a2e);
        }

        body {
            background: linear-gradient(135deg, var(--darker), var(--dark));
            font-family: 'Segoe UI', sans-serif;
            color: var(--light);
            min-height: 100vh;
            padding-bottom: 400px;
        }

        .dashboard-wrapper {
            max-width: 1000px;
            margin: 0 auto;
        }

        .dashboard-header {
            background: var(--dark-gradient);
            color: white;
            padding: 25px 20px 30px;
            border-bottom-left-radius: 15px;
            border-bottom-right-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
        }

        .dashboard-header::before {
            content: "";
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(233, 69, 96, 0.1) 0%, transparent 70%);
            transform: rotate(30deg);
        }

        .dashboard-header img {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--accent);
            box-shadow: 0 0 20px rgba(233, 69, 96, 0.5);
            z-index: 2;
            position: relative;
        }

        .vip-badge {
            background: linear-gradient(45deg, #ffd700, #ff9800);
            color: #000;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            margin-left: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.2);
        }

        .balance-card {
            margin-top: -30px;
            background: rgba(15, 23, 42, 0.9);
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            padding: 25px 20px;
            border: 1px solid rgba(233, 69, 96, 0.3);
            backdrop-filter: blur(5px);
            z-index: 10;
            position: relative;
        }

        .balance-card h5 {
            color: #a0aec0;
            font-weight: 600;
            font-size: 18px;
        }

        .balance-card h4 {
            font-size: 32px;
            font-weight: 700;
            margin: 10px 0 20px;
            background: linear-gradient(45deg, var(--accent), var(--primary));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-shadow: 0 2px 10px rgba(233, 69, 96, 0.3);
        }

        .action-icon {
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: all 0.3s ease;
        }

        .action-icon i {
            width: 50px;
            height: 50px;
            background: rgba(233, 69, 96, 0.2);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 8px;
            transition: all 0.3s ease;
            color: var(--accent);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .action-icon:hover i {
            transform: translateY(-5px);
            background: var(--primary);
            color: white;
            box-shadow: 0 8px 20px rgba(233, 69, 96, 0.4);
        }

        .quick-links .card {
            border: none;
            border-radius: 15px;
            background: rgba(15, 23, 42, 0.8);
            padding: 25px 15px;
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .quick-links .card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--primary), transparent);
        }

        .quick-links .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            background: rgba(15, 23, 42, 0.95);
            border-color: rgba(233, 69, 96, 0.3);
        }

        .quick-links .card i {
            font-size: 32px;
            margin-bottom: 15px;
            color: var(--accent);
            transition: all 0.3s ease;
        }

        .quick-links .card:hover i {
            transform: scale(1.2);
            color: var(--primary);
        }

        .notification-badge {
            font-size: 10px;
            padding: 4px 8px;
            background: linear-gradient(45deg, var(--primary), #ff416c);
            color: white;
            border-radius: 20px;
            position: absolute;
            top: 15px;
            right: 15px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.2);
        }

        .bottom-nav {
            background: rgba(15, 23, 42, 0.95);
            border-top: 1px solid rgba(233, 69, 96, 0.2);
            padding: 15px 0;
            position: fixed;
            bottom: 0;
            width: 100%;
            max-width: 1000px;
            margin: 0 auto;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 20px 20px 0 0;
            box-shadow: 0 -5px 20px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            z-index: 1000;
        }

        .nav-link {
            text-align: center;
            font-size: 12px;
            color: #a0aec0;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link i {
            font-size: 22px;
            margin-bottom: 5px;
            display: block;
            transition: all 0.3s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--primary);
        }

        .nav-link:hover i,
        .nav-link.active i {
            color: var(--primary);
            transform: translateY(-5px);
        }

        .nav-link.active::after {
            content: "";
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 6px;
            height: 6px;
            background: var(--primary);
            border-radius: 50%;
        }

        .promo-icon {
            color: var(--primary) !important;
        }

        .stats-card {
            background: rgba(15, 23, 42, 0.8);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid rgba(233, 69, 96, 0.2);
        }

        .stats-title {
            font-size: 18px;
            margin-bottom: 15px;
            color: var(--accent);
            font-weight: 600;
        }

        .progress {
            height: 10px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }

        .progress-bar {
            background: linear-gradient(90deg, var(--primary), #ff7a8a);
        }

        .stat-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .stat-label {
            color: #a0aec0;
        }

        .stat-value {
            font-weight: 600;
            color: var(--primary);
        }

        .gamer-id {
            background: rgba(233, 69, 96, 0.2);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="dashboard-wrapper">
        <div class="dashboard-header d-flex align-items-center justify-content-between px-3">
            <div class="d-flex align-items-center">
                <img src="https://i.ibb.co/tK7Nd07/avatar.jpg" alt="User">
                <div class="ms-3">
                    <div class="fw-bold fs-5">MEMBERNNGEE60U <span class="vip-badge">VIP 3</span></div>
                    <div class="mt-2">UID: <span class="gamer-id">12974415</span></div>
                    <div class="small mt-1 text-light">Last login: 2025-06-27 16:37:31</div>
                </div>
            </div>
            <div>
                <button class="btn btn-sm" style="background: rgba(233, 69, 96, 0.2); color: var(--accent);">
                    <i class="bi bi-gear"></i>
                </button>
            </div>
        </div>

        <div class="container mt-3">
            <div class="balance-card text-center">
                <h5>Total Balance</h5>
                <h4>₹3.19</h4>
                <div class="d-flex justify-content-around mt-3">
                    <div class="action-icon">
                        <i class="bi bi-wallet2"></i>
                        <span>ARWallet</span>
                    </div>
                    <div class="action-icon">
                        <i class="bi bi-download"></i>
                        <span>Deposit</span>
                    </div>
                    <div class="action-icon">
                        <i class="bi bi-upload"></i>
                        <span>Withdraw</span>
                    </div>
                    <div class="action-icon">
                        <i class="bi bi-award"></i>
                        <span>VIP</span>
                    </div>
                </div>
            </div>

            <div class="stats-card mt-4">
                <div class="stats-title">VIP Progress</div>
                <div class="progress">
                    <div class="progress-bar" style="width: 65%"></div>
                </div>
                <div class="stat-item">
                    <span class="stat-label">VIP Level</span>
                    <span class="stat-value">3/5</span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Progress</span>
                    <span class="stat-value">65%</span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Next Level Bonus</span>
                    <span class="stat-value">₹500</span>
                </div>
            </div>

            <div class="row text-center mt-4 g-4">
                <div class="col-6 col-md-4">
                    <div class="quick-links card">
                        <i class="bi bi-controller"></i>
                        <div>Game History</div>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="quick-links card">
                        <i class="bi bi-clock-history"></i>
                        <div>Transaction</div>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="quick-links card">
                        <i class="bi bi-download"></i>
                        <div>Deposit</div>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="quick-links card">
                        <i class="bi bi-upload"></i>
                        <div>Withdraw</div>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="quick-links card position-relative">
                        <i class="bi bi-bell"></i>
                        <div>Notification</div>
                        <span class="notification-badge">21</span>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="quick-links card">
                        <i class="bi bi-gift"></i>
                        <div>Gifts</div>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="quick-links card">
                        <i class="bi bi-bar-chart"></i>
                        <div>Statistics</div>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="quick-links card">
                        <i class="bi bi-translate"></i>
                        <div>Language</div>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="quick-links card">
                        <i class="bi bi-shield-lock"></i>
                        <div>Security</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bottom-nav d-flex justify-content-around">
        <a href="#" class="nav-link active">
            <i class="bi bi-house"></i>
            <span>Home</span>
        </a>
        <a href="#" class="nav-link">
            <i class="bi bi-clock"></i>
            <span>Activity</span>
        </a>
        <a href="#" class="nav-link">
            <i class="bi bi-caret-up-square-fill promo-icon"></i>
            <span>Promotion</span>
        </a>
        <a href="#" class="nav-link">
            <i class="bi bi-wallet2"></i>
            <span>Wallet</span>
        </a>
        <a href="#" class="nav-link">
            <i class="bi bi-person-circle"></i>
            <span>Account</span>
        </a>
    </div>

    <script>
        // Add animation effects
        document.addEventListener('DOMContentLoaded', function() {
            // Add hover effects to cards
            const cards = document.querySelectorAll('.quick-links .card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', () => {
                    card.style.transform = 'translateY(-8px)';
                });

                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'translateY(0)';
                });
            });

            // Add animation to balance amount
            const balance = document.querySelector('.balance-card h4');
            setInterval(() => {
                balance.style.textShadow = '0 0 15px rgba(233, 69, 96, 0.8)';
                setTimeout(() => {
                    balance.style.textShadow = '0 2px 10px rgba(233, 69, 96, 0.3)';
                }, 500);
            }, 3000);
        });
    </script>
</body>

</html>