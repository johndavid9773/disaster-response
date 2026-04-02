<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium M-Pesa Payment</title>
    <!-- Google Fonts for modern typography -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <div class="payment-container">
        <div class="glass-panel">
            <div class="header">
                <div class="logo">
                    <!-- Simple M-Pesa style logo using CSS -->
                    <div class="logo-icon">M</div>
                </div>
                <h1>KINDLY DONATE</h1>
                <p>(Support Our Service By Donating)</p>
                <p>M-Pesa Express (STK Push)</p>
            </div>
            
            <form id="mpesaForm" autocomplete="off">
                <div class="input-group">
                    <label for="phone">Phone Number</label>
                    <div class="input-wrapper">
                        <span class="prefix">+254</span>
                        <input type="text" id="phone" name="phone" placeholder="712345678" required pattern="(7|1)[0-9]{8}" title="Enter valid Kenyan number starting with 7 or 1 (e.g., 712345678)">
                    </div>
                </div>
                
                <div class="input-group">
                    <label for="amount">Amount (KES)</label>
                    <div class="input-wrapper">
                        <span class="prefix">KSh</span>
                        <input type="number" id="amount" name="amount" placeholder="100" min="1" required>
                    </div>
                </div>

                <div class="status-message" id="statusMessage"></div>
                
                <button type="submit" id="payButton" class="pay-btn">
                    <span class="btn-text">Pay Now</span>
                    <span class="loader" id="btnLoader"></span>
                </button>
            </form>
            
            <div class="footer">
                <svg viewBox="0 0 24 24" fill="none" class="lock-icon" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
                Secure Daraja API Integration,<a href = "index.php">Back Home?</a>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('mpesaForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const phone = document.getElementById('phone').value.trim();
            const amount = document.getElementById('amount').value.trim();
            const payButton = document.getElementById('payButton');
            const statusMessage = document.getElementById('statusMessage');
            
            // Basic validation
            if (!phpPatternMatch(phone)) {
                showStatus('Please enter a valid phone number (e.g., 712345678)', 'error');
                return;
            }

            if (amount <= 0) {
                showStatus('Amount must be greater than 0', 'error');
                return;
            }
            
            // Format phone to 254...
            const formattedPhone = '254' + phone;

            // Loading state
            payButton.classList.add('loading');
            payButton.disabled = true;
            statusMessage.style.display = 'none';

            // Send STK push request
            fetch('stk_push.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ phone: formattedPhone, amount: amount })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showStatus('STK Push sent successfully! Check your phone.', 'success');
                } else {
                    showStatus(data.message || 'Payment initiation failed.', 'error');
                }
            })
            .catch(error => {
                showStatus('Network error. Please try again.', 'error');
            })
            .finally(() => {
                payButton.classList.remove('loading');
                payButton.disabled = false;
            });
        });

        function phpPatternMatch(phone) {
            return /^(7|1)[0-9]{8}$/.test(phone);
        }

        function showStatus(message, type) {
            const statusMessage = document.getElementById('statusMessage');
            statusMessage.textContent = message;
            statusMessage.className = `status-message ${type}`;
            statusMessage.style.display = 'block';
        }
    </script>
</body>
</html>
