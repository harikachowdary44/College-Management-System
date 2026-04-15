<?php 
session_start(); 
// Security: Redirect back to login if they aren't logged in
if(!isset($_SESSION["un"])) {
    header("Location: SignIN.htm");
    exit();
}
$loggedInUser = $_SESSION["un"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Achievements | Comrade Coders</title>
    <style>
        :root {
            --primary: #0f172a;
            --accent: #3b82f6; /* Modern Blue */
            --gold: #f59e0b;
            --glass: rgba(255, 255, 255, 0.95);
        }

        body { 
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; 
            background: radial-gradient(circle at top left, #1e293b, #0f172a); 
            color: #f8fafc; 
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .container { 
            max-width: 650px; 
            margin: auto; 
            padding: 40px; 
            background: var(--glass);
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            color: var(--primary);
            backdrop-filter: blur(10px);
        }

        .header-section {
            text-align: center;
            margin-bottom: 40px;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 20px;
        }

        .page-title { 
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -0.025em;
            margin: 0;
            color: var(--primary);
        }

        .user-badge {
            display: inline-block;
            margin-top: 10px;
            padding: 4px 12px;
            background: #f1f5f9;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--accent);
        }

        /* Modern Card Styling */
        .card { 
            background: #ffffff; 
            padding: 30px; 
            border-radius: 16px;
            border-left: 6px solid var(--gold);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            position: relative;
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .badge { 
            background: var(--gold); 
            color: white; 
            padding: 5px 12px; 
            font-size: 0.7rem; 
            font-weight: 800;
            text-transform: uppercase;
            border-radius: 6px;
            position: absolute;
            top: 20px; 
            right: 20px; 
        }

        .event-title { 
            color: #64748b;
            font-weight: 700; 
            text-transform: uppercase; 
            font-size: 0.85rem;
            letter-spacing: 0.05em;
            margin-bottom: 8px;
            display: block;
        }

        .description { 
            font-size: 1.15rem; 
            line-height: 1.6; 
            color: #1e293b; 
            margin: 15px 0 0 0;
            font-weight: 500;
        }

        .no-record { 
            text-align: center; 
            padding: 40px; 
            background: #fff; 
            border: 2px dashed #cbd5e1;
            border-radius: 16px;
            color: #64748b;
        }

        .nav-link {
            display: inline-block;
            margin-top: 30px;
            padding: 10px 24px;
            background: var(--primary);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .nav-link:hover {
            background: var(--accent);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header-section">
        <h2 class="page-title">Honors & Awards</h2>
        <div class="user-badge">
            Verified User: <?php echo $loggedInUser; ?>
        </div>
    </div>

    <div class="achievement-grid">
        <?php
        $achievements = [
            ["name" => "Nani", "event" => "Hackathon 2026", "badge" => "Winner", "desc" => "First Place: Development of a secure QR-based institutional verification system."],
            ["name" => "Priya Darshini", "event" => "Smart India Hackathon", "badge" => "Winner", "desc" => "Exceptional innovation in Machine Learning and predictive system modeling."],
            ["name" => "Rahul Sharma", "event" => "National Megafest", "badge" => "Honors", "desc" => "Premier technical paper on high-efficiency VLSI Subsystem Architectures."]
        ];

        $found = false;

        foreach ($achievements as $row) {
            if (strcasecmp(trim($row['name']), trim($loggedInUser)) == 0) {
                $found = true;
                echo "
                <div class='card'>
                    <span class='badge'>{$row['badge']}</span>
                    <span class='event-title'>{$row['event']}</span>
                    <p class='description'>{$row['desc']}</p>
                </div>";
            }
        }

        if (!$found) {
            echo "<div class='no-record'>
                    <h3>Entry Not Found</h3>
                    <p>No individual honors are currently registered for this profile.</p>
                  </div>";
        }
        ?>
    </div>
    
    <div style="text-align: center;">
        <a href="homepage.htm" class="nav-link">Return Home</a>
    </div>
</div>

</body>
</html>