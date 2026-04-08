<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>IEBC System - USSD Simulator</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        .phone-screen {
            background: #222;
            width: 300px;
            height: 500px;
            margin: 20px auto;
            border-radius: 30px;
            border: 8px solid #444;
            padding: 20px;
            color: #0f0;
            font-family: 'Courier New', Courier, monospace;
            position: relative;
        }
        .ussd-content { margin-top: 50px; line-height: 1.6; }
        .ussd-input { 
            background: none; border: none; border-bottom: 2px solid #0f0; 
            color: #0f0; width: 100%; font-size: 18px; outline: none;
        }
    </style>
</head>
<body>
    <div class="container" style="max-width: 400px; text-align: center;">
        <h2>USSD Simulator</h2>
        <p>Test your mobile voting flow below.</p>

        <div class="phone-screen">
            <div class="ussd-content">
                <?php
                // Simulation Logic
                $phone = $_POST['phoneNumber'] ?? "+254700000000";
                $text = $_POST['text'] ?? "";
                
                // Manually calling your ussd.php logic
                $_POST['phoneNumber'] = $phone;
                $_POST['text'] = $text;
                
                ob_start();
                include 'ussd.php';
                $response = ob_get_clean();
                
                // Format response for display
                echo nl2br(str_replace(['CON ', 'END '], '', $response));
                ?>
            </div>

            <?php if (strpos($response, 'CON') !== false): ?>
                <form method="POST" style="position: absolute; bottom: 40px; width: 85%;">
                    <input type="hidden" name="phoneNumber" value="<?php echo $phone; ?>">
                    <input type="hidden" name="text" value="<?php echo $text; ?><?php echo $text ? '*' : ''; ?>">
                    <input type="text" name="append_text" class="ussd-input" autofocus placeholder="Enter choice...">
                    <button type="submit" style="display:none;">Send</button>
                </form>
            <?php else: ?>
                <div style="margin-top: 20px;"><a href="ussd_test.php" style="color: #ffc107;">[Restart Session]</a></div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

<?php
// Small logic to handle concatenated strings for the simulator
if (isset($_POST['append_text'])) {
    $_POST['text'] .= $_POST['append_text'];
}
?>
