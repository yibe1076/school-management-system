<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome | School Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body, html { height: 100%; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

        /* ሙሉ ስክሪን የጀርባ ምስል */
        .hero-section {
            height: 100vh;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), 
                        url('https://images.unsplash.com/photo-1523050853064-dbad350c7469?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80'); /* እዚህ ጋር የትምህርት ቤቱን ፎቶ መቀየር ትችላለህ */
            background-size: cover;
            background-position: center;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
        }

        .welcome-content {
            background: rgba(28, 212, 22, 0.1);
            padding: 50px;
            border-radius: 20px;
            backdrop-filter: blur(10px); /* የመስታወት አይነት መልክ (Glassmorphism) */
            border: 1px solid #c0651033;
            max-width: 600px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
        }

        .school-logo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 5px solid white;
            margin-bottom: 20px;
            background: white;
            object-fit: contain;
        }

        h1 {
            font-size: 3rem;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            font-weight: 300;
        }

        /* ሎግኢን በተን */
        .btn-login {
            display: inline-block;
            padding: 15px 50px;
            background: hsl(120, 69%, 59%);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-size: 1.2rem;
            font-weight: bold;
            transition: all 0.4s ease;
            box-shadow: 0 8px 15px rgba(223, 112, 78, 0.3);
            border: 2px solid transparent;
        }

        .btn-login:hover {
            background: transparent;
            border-color: white;
            transform: translateY(-5px);
            box-shadow: 0 15px 20px hsla(135, 88%, 56%, 0.40);
        }

        .btn-login i {
            margin-right: 10px;
        }
        body {
    background-image: url("OIP (9).webp");
    background-size: cover;        /* Makes image cover entire screen */
    background-repeat: no-repeat;  /* Prevents repeating */
    background-position: center;   /* Centers the image */
}
    </style>
</head>
<body>

    <div class="hero-section">
        <div class="welcome-content">
            <img src="Captue.PNG" alt="School Logo" class="school-logo" onerror="this.src='https://cdn-icons-png.flaticon.com/512/167/167707.png'">
            
            <h1>የእኛ ትምህርት ቤት</h1>
            <p>ወደ ዘመናዊ የትምህርት ቤት መቆጣጠሪያ ሲስተም በደህና መጡ!</p>
            
            <a href="login.php" class="btn-login">
                <i class="fas fa-sign-in-alt"></i> ይግቡ (LOGIN)
            </a>
        </div>
    </div>

</body>
</html>