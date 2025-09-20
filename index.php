<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Color Prediction Game</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #e94560;
            --secondary: #0f3460;
            --dark: #1a1a2e;
            --darker: #16213e;
            --light: #fdfdff;
            --accent: #ff7a8a;
            --success: #00b09b;
            --violet: #7F00FF;
            --red: #ff416c;
            --active-color: var(--primary);
            --gradient: linear-gradient(135deg, #fa5959, #fa7070);
            --dark-gradient: linear-gradient(90deg, #0f3460, #1a1a2e);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, var(--darker), var(--dark));
            color: var(--light);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            padding-bottom: 80px;
        }

        .container {
            max-width: 1000px;
            width: 100%;
            background: rgba(10, 15, 30, 0.8);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            position: relative;
        }

        .header {
            background: var(--dark-gradient);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid var(--primary);
        }

        .game-title {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .game-title i {
            font-size: 28px;
            color: var(--primary);
        }

        .game-title h1 {
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(45deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .balance-box {
            background: rgba(0, 0, 0, 0.3);
            padding: 8px 20px;
            border-radius: 50px;
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid rgba(233, 69, 96, 0.3);
        }

        .balance-box i {
            color: var(--primary);
            font-size: 18px;
        }

        .balance-amount {
            font-weight: 600;
            font-size: 18px;
        }

        .user-profile {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(45deg, var(--primary), var(--accent));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 18px;
            cursor: pointer;
        }

        .game-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1px;
            background: rgba(255, 255, 255, 0.1);
            margin: 20px;
            border-radius: 12px;
            overflow: hidden;
        }

        .stat-card {
            background: rgba(15, 23, 42, 0.9);
            padding: 15px;
            text-align: center;
        }

        .stat-label {
            font-size: 14px;
            color: #a0aec0;
            margin-bottom: 5px;
        }

        .stat-value {
            font-size: 20px;
            font-weight: 700;
            color: var(--primary);
        }

        .timer-section {
            background: rgba(0, 0, 0, 0.3);
            margin: 0 20px 20px;
            border-radius: 15px;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid rgba(233, 69, 96, 0.2);
        }

        .period-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .period-label {
            font-size: 16px;
            color: #a0aec0;
        }

        .period-value {
            font-size: 20px;
            font-weight: 700;
            color: var(--primary);
        }

        .timer-container {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .timer-label {
            font-size: 16px;
            color: #a0aec0;
        }

        .timer {
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(45deg, #ff416c, #ff4b2b);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            padding: 5px 15px;
            border-radius: 8px;
            background-color: rgba(0, 0, 0, 0.3);
        }

        .numbers-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin: 20px;
        }

        .number-card {
            background: rgba(15, 23, 42, 0.9);
            border-radius: 10px;
            padding: 20px 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 24px;
            font-weight: 700;
            position: relative;
            overflow: hidden;
            border: 2px solid transparent;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .number-card:hover {
            transform: translateY(-5px);
        }

        .number-card.selected {
            border: 2px solid white;
            transform: translateY(-5px);
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.5);
        }

        .history-section {
            margin: 20px;
            background: rgba(15, 23, 42, 0.9);
            border-radius: 15px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .section-header {
            padding: 15px 20px;
            background: rgba(233, 69, 96, 0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .section-title {
            font-size: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: var(--primary);
        }

        .history-controls {
            display: flex;
            gap: 10px;
        }

        .history-control-btn {
            padding: 8px 15px;
            border: none;
            border-radius: 8px;
            background: rgba(0, 0, 0, 0.3);
            color: white;
            cursor: pointer;
            font-weight: 600;
        }

        .history-control-btn.active {
            background: var(--primary);
        }

        .history-table {
            width: 100%;
            border-collapse: collapse;
        }

        .history-table th {
            padding: 15px;
            text-align: center;
            background: rgba(10, 15, 30, 0.9);
            color: var(--primary);
            font-weight: 600;
        }

        .history-table td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .history-table tr:nth-child(even) {
            background: rgba(255, 255, 255, 0.03);
        }

        .result-dot {
            display: inline-block;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: var(--primary);
        }

        .result-dot.win {
            background: var(--success);
        }

        .footer-controls {
            display: flex;
            justify-content: space-between;
            padding: 15px 20px;
            background: rgba(15, 23, 42, 0.9);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .footer-btn {
            padding: 10px 25px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .footer-btn.max {
            background: linear-gradient(45deg, #00b09b, #96c93d);
            color: white;
        }

        .footer-btn.search {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .footer-btn.win {
            background: linear-gradient(45deg, #ff416c, #ff4b2b);
            color: white;
        }

        .footer-btn.close {
            background: rgba(255, 255, 255, 0.1);
            color: var(--primary);
            border: 1px solid var(--primary);
        }

        .footer-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .bottom-card {
            position: fixed;
            bottom: -100%;
            left: 0;
            right: 0;
            background: #0f172a;
            color: white;
            padding: 20px;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
            box-shadow: 0 -5px 15px rgba(0, 0, 0, 0.5);
            transition: bottom 0.3s ease;
            z-index: 999;
        }

        .bottom-card.show {
            bottom: 0;
        }

        .bottom-card-header {
            display: flex;
            justify-content: end;
            align-items: center;
            font-size: 18px;
            margin-bottom: 15px;
        }

        .bottom-card-header button {
            background: transparent;
            border: none;
            font-size: 24px;
            color: white;
            cursor: pointer;
        }

        .quantity-selector {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .quantity-selector button {
            padding: 10px 15px;
            font-size: 20px;
            border: none;
            background: var(--active-color);
            color: white;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .quantity-selector button:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        .quantity-selector input {
            width: 60px;
            text-align: center;
            font-size: 18px;
            padding: 8px;
            border-radius: 8px;
            border: 2px solid var(--active-color);
            background: rgba(0, 0, 0, 0.3);
            color: white;
            font-weight: bold;
        }

        .multiplier-options {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            max-height: 120px;
            overflow-y: auto;
        }

        .multiplier-options button {
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            background: #1e293b;
            color: white;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .multiplier-options button:hover,
        .multiplier-options button.active {
            background: var(--active-color);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .total-bet-btn {
            width: 100%;
            padding: 15px 20px;
            font-size: 18px;
            font-weight: 700;
            background: var(--active-color);
            color: white;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
            margin-top: 15px;
        }

        .total-bet-btn:hover {
            transform: translateY(-3px);
            opacity: 0.9;
        }

        .scroll-hide {
            height: 200px;
            overflow-y: auto;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .scroll-hide::-webkit-scrollbar {
            display: none;
        }

        .wallet-card {
            background-color: #1e293b;
            padding: 20px;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
            width: 100%;
            text-align: center;
            margin-top: 20px;
            border: 1px solid rgba(233, 69, 96, 0.3);
        }

        .wallet-card h2 {
            margin: 0;
            font-size: 24px;
            font-weight: bold;
            color: var(--light);
        }

        .wallet-icon {
            font-size: 28px;
            color: var(--primary);
            margin-right: 5px;
            vertical-align: middle;
        }

        .wallet-label {
            font-size: 16px;
            color: #a0aec0;
            margin-top: 5px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 5px;
        }

        .action-buttons {
            margin-top: 20px;
            display: flex;
            justify-content: space-around;
            gap: 10px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 30px;
            font-size: 16px;
            color: white;
            cursor: pointer;
            font-weight: bold;
            flex: 1;
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .btn-withdraw {
            background: linear-gradient(45deg, #ff416c, #ff4b2b);
        }

        .btn-deposit {
            background: linear-gradient(45deg, #00b09b, #96c93d);
        }

        .refresh-icon {
            font-size: 16px;
            color: var(--primary);
            margin-left: 8px;
            cursor: pointer;
        }

        /* Bottom Navigation */
        .bottom-nav-container {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            display: flex;
            justify-content: center;
            z-index: 1000;
        }

        .bottom-nav {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(10px);
            display: flex;
            justify-content: space-around;
            padding: 12px 0;
            border-top: 1px solid rgba(233, 69, 96, 0.3);
            max-width: 1000px;
            width: 100%;
            border-radius: 20px 20px 0 0;
        }

        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #a0aec0;
            font-size: 12px;
            text-decoration: none;
            transition: all 0.3s ease;
            width: 20%;
            position: relative;
        }

        .nav-item i {
            font-size: 22px;
            margin-bottom: 5px;
            transition: all 0.3s ease;
        }

        .nav-item.active,
        .nav-item:hover {
            color: var(--primary);
        }

        .nav-item.active i,
        .nav-item:hover i {
            color: var(--primary);
            transform: translateY(-5px);
        }

        .promo-icon {
            color: var(--primary) !important;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: 10px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Color-specific styles */
        .color-red {
            background-color: var(--red) !important;
        }

        .color-green {
            background-color: var(--success) !important;
        }

        .color-violet {
            background-color: var(--violet) !important;
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 15px;
            }

            .game-stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .footer-controls {
                flex-wrap: wrap;
                gap: 10px;
            }

            .footer-btn {
                flex: 1;
                min-width: 100px;
            }

            .numbers-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 480px) {
            .history-table {
                font-size: 14px;
            }

            .timer-section {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="game-title">
                <i class="fas fa-dice"></i>
                <h1>Color Prediction Game</h1>
            </div>
            <div class="user-info">
                <div class="balance-box">
                    <i class="fas fa-coins"></i>
                    <div class="balance-amount">₹8,420</div>
                </div>
                <div class="user-profile">AK</div>
            </div>
        </div>

        <div class="history-section">
            <div class="section-header">
                <div class="section-title">
                    <i class="fas fa-wallet"></i> Wallet
                </div>
            </div>
            <div class="wallet-card">
                <h2>
                    <span class="refresh-icon">₹3.19</span>
                </h2>
                <div class="wallet-label">
                    Wallet balance
                </div>
                <div class="action-buttons">
                    <button class="btn btn-withdraw">Withdraw</button>
                    <button class="btn btn-deposit">Deposit</button>
                </div>
            </div>
        </div>

        <div class="timer-section" style="margin-top: 20px;">
            <div class="period-info">
                <div class="period-label">Period:</div>
                <div class="period-value">829</div>
            </div>
            <div class="timer-container">
                <div class="timer-label">Count Down:</div>
                <div class="timer" id="timer">02:52</div>
            </div>
        </div>

        <div class="numbers-grid" id="numbersGrid">
            <div class="number-card color-red" data-number="1" data-color="red">1</div>
            <div class="number-card color-green" data-number="2" data-color="green">2</div>
            <div class="number-card color-violet" data-number="3" data-color="violet">3</div>
            <div class="number-card color-red" data-number="4" data-color="red">4</div>
        </div>

        <div class="scroll-hide" style="height:400px;">
            <div class="history-section">
                <div class="section-header">
                    <div class="section-title">
                        <i class="fas fa-history"></i> Game Record
                    </div>
                    <div class="history-controls">
                        <button class="history-control-btn active">Recent</button>
                    </div>
                </div>
                <table class="history-table">
                    <thead>
                        <tr>
                            <th>Period</th>
                            <th>Price</th>
                            <th>Number</th>
                            <th>Result</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>828</td>
                            <td>31261</td>
                            <td>1</td>
                            <td><span class="result-dot win"></span></td>
                        </tr>
                        <tr>
                            <td>827</td>
                            <td>31481</td>
                            <td>1</td>
                            <td><span class="result-dot win"></span></td>
                        </tr>
                        <tr>
                            <td>826</td>
                            <td>31281</td>
                            <td>1</td>
                            <td><span class="result-dot win"></span></td>
                        </tr>
                        <tr>
                            <td>825</td>
                            <td>31152</td>
                            <td>2</td>
                            <td><span class="result-dot win"></span></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="history-section">
                <div class="section-header">
                    <div class="section-title">
                        <i class="fas fa-info-circle"></i> Information
                    </div>
                </div>
                <table class="history-table">
                    <tbody>
                        <tr>
                            <td>12PM</td>
                            <td>10 गुना रिटर्न</td>
                        </tr>
                        <tr>
                            <td>4pm</td>
                            <td>10 गुना रिटर्न</td>
                        </tr>
                        <tr>
                            <td>8pm</td>
                            <td>10 गुना रिटर्न</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="footer-controls">
            <button class="footer-btn max">MAX</button>
            <button class="footer-btn search">Search</button>
            <button class="footer-btn win">Win</button>
            <button class="footer-btn close">CLOSE</button>
        </div>

        <!-- Bottom Card -->
        <div class="bottom-card" id="bottomCard">
            <div class="bottom-card-header">
                <button onclick="closeBottomCard()">×</button>
            </div>
            <div class="quantity-selector">
                <span>Balance</span>
                <div>
                    <button class="balance-btn">1</button>
                    <button class="balance-btn">10</button>
                    <button class="balance-btn">50</button>
                    <button class="balance-btn">100</button>
                </div>
            </div>

            <div class="quantity-selector">
                <span>Quantity</span>
                <div>
                    <button class="qty-btn" onclick="adjustQuantity(-1)">−</button>
                    <input type="number" id="quantityInput" value="1" min="1">
                    <button class="qty-btn" onclick="adjustQuantity(1)">+</button>
                </div>
            </div>
            <div class="multiplier-options" id="multiplierOptions"></div>

            <button class="total-bet-btn">Total Bet</button>
        </div>
    </div>

    <!-- Bottom Navigation -->
    <div class="bottom-nav-container">
        <div class="bottom-nav">
            <a href="#" class="nav-item active">
                <i class="fas fa-home"></i>
                <span>Home</span>
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-clock"></i>
                <span>Activity</span>
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-caret-up promo-icon"></i>
                <span>Promotion</span>
                <span class="notification-badge">3</span>
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-wallet"></i>
                <span>Wallet</span>
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-user-circle"></i>
                <span>Account</span>
            </a>
        </div>
    </div>

    <script>
        // Game state
        let selectedNumber = null;
        let selectedColor = null;
        let timeLeft = 172;
        let timerInterval;

        // DOM elements
        const timerEl = document.getElementById('timer');
        const numbersGrid = document.getElementById('numbersGrid');
        const bottomCard = document.getElementById('bottomCard');
        const quantityInput = document.getElementById('quantityInput');
        const multiplierOptions = document.getElementById('multiplierOptions');
        const qtyButtons = document.querySelectorAll('.qty-btn');
        const balanceButtons = document.querySelectorAll('.balance-btn');
        const totalBetBtn = document.querySelector('.total-bet-btn');

        // Initialize game
        function initGame() {
            updateTimerDisplay();
            startTimer();
            setupEventListeners();
            generateMultipliers();
        }

        // Start countdown timer
        function startTimer() {
            clearInterval(timerInterval);
            timerInterval = setInterval(() => {
                timeLeft--;
                updateTimerDisplay();

                if (timeLeft <= 0) {
                    clearInterval(timerInterval);
                    endRound();
                }
            }, 1000);
        }

        // Update timer display
        function updateTimerDisplay() {
            const minutes = Math.floor(timeLeft / 60).toString().padStart(2, '0');
            const seconds = (timeLeft % 60).toString().padStart(2, '0');
            timerEl.textContent = `${minutes}:${seconds}`;

            if (timeLeft < 60) {
                timerEl.style.background = 'linear-gradient(45deg, #ff416c, #ff4b2b)';
                timerEl.style.webkitTextFillColor = 'white';
                timerEl.style.backgroundClip = 'border-box';
            }
        }

        // Setup event listeners
        function setupEventListeners() {
            // Number selection
            numbersGrid.querySelectorAll('.number-card').forEach(card => {
                card.addEventListener('click', () => {
                    // Remove selection from other cards
                    document.querySelectorAll('.number-card').forEach(c => {
                        c.classList.remove('selected');
                    });

                    // Set new selection
                    selectedNumber = card.dataset.number;
                    selectedColor = card.dataset.color;
                    card.classList.add('selected');

                    // Update active color variable
                    updateActiveColor(selectedColor);

                    // Apply the color theme to the betting panel
                    applyColorTheme(selectedColor);

                    // Show the betting panel
                    showBottomCard();
                });
            });

            // Footer buttons
            document.querySelectorAll('.footer-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    alert(`${this.textContent.trim()} button clicked!`);
                });
            });

            // Balance buttons
            balanceButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    quantityInput.value = this.textContent;
                });
            });
        }

        // Update active color CSS variable
        function updateActiveColor(color) {
            let colorValue;
            switch (color) {
                case 'red':
                    colorValue = 'var(--red)';
                    break;
                case 'green':
                    colorValue = 'var(--success)';
                    break;
                case 'violet':
                    colorValue = 'var(--violet)';
                    break;
                default:
                    colorValue = 'var(--primary)';
            }
            document.documentElement.style.setProperty('--active-color', colorValue);
        }

        // Apply color theme to betting panel
        function applyColorTheme(color) {
            // Update button colors
            qtyButtons.forEach(btn => {
                btn.style.backgroundColor = `var(--active-color)`;
            });

            // Update input border color
            quantityInput.style.borderColor = `var(--active-color)`;

            // Update total bet button
            totalBetBtn.style.backgroundColor = `var(--active-color)`;

            // Update multiplier buttons when active
            document.querySelectorAll('.multiplier-options button').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.querySelectorAll('.multiplier-options button').forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    this.style.backgroundColor = `var(--active-color)`;
                });
            });
        }

        // End of round
        function endRound() {
            document.querySelectorAll('.number-card').forEach(card => {
                card.style.pointerEvents = 'none';
            });

            setTimeout(() => {
                const winningNumber = Math.floor(Math.random() * 4) + 1;
                alert(`Round ended! Winning number is ${winningNumber}`);

                timeLeft = 172;
                updateTimerDisplay();
                startTimer();
                document.querySelectorAll('.number-card').forEach(card => {
                    card.style.pointerEvents = 'auto';
                    card.classList.remove('selected');
                });
                selectedNumber = null;
            }, 2000);
        }

        // Show Card
        function showBottomCard() {
            bottomCard.classList.add('show');
        }

        // Hide Card
        function closeBottomCard() {
            bottomCard.classList.remove('show');
        }

        // Adjust Quantity
        function adjustQuantity(change) {
            let value = parseInt(quantityInput.value) || 1;
            value = Math.max(1, value + change);
            quantityInput.value = value;
        }

        function generateMultipliers() {
            const values = [1, 10, 20, 50, 100];
            multiplierOptions.innerHTML = '';
            values.forEach(i => {
                const btn = document.createElement('button');
                btn.textContent = `${i}x`;
                btn.addEventListener('click', function() {
                    document.querySelectorAll('.multiplier-options button').forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    this.style.backgroundColor = `var(--active-color)`;
                });
                multiplierOptions.appendChild(btn);
            });
        }

        // Initialize the game when page loads
        window.onload = initGame;
    </script>
</body>

</html>