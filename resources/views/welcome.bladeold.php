<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>500 Internal Server Error</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      background-color: #0d0d0d;
      color: #fff;
      font-family: 'Courier New', Courier, monospace;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      height: 100vh;
      overflow: hidden;
    }

    .glitch {
      position: relative;
      color: white;
      font-size: 5rem;
      letter-spacing: 2px;
      animation: glitch 1s infinite;
    }

    .glitch::before,
    .glitch::after {
      content: attr(data-text);
      position: absolute;
      left: 0;
      top: 0;
      width: 100%;
      overflow: hidden;
      color: white;
      background: transparent;
    }

    .glitch::before {
      left: 2px;
      text-shadow: -2px 0 red;
      animation: glitchTop 1s infinite;
    }

    .glitch::after {
      left: -2px;
      text-shadow: -2px 0 blue;
      animation: glitchBottom 1.5s infinite;
    }

    @keyframes glitch {
      0% { transform: none; }
      20% { transform: skew(-0.5deg, -0.9deg); }
      40% { transform: skew(0.9deg, 0.4deg); }
      60% { transform: skew(-1deg, 0.5deg); }
      80% { transform: skew(0.3deg, -0.8deg); }
      100% { transform: none; }
    }

    @keyframes glitchTop {
      0% { clip-path: inset(0 0 80% 0); }
      25% { clip-path: inset(10% 0 70% 0); }
      50% { clip-path: inset(30% 0 50% 0); }
      75% { clip-path: inset(20% 0 60% 0); }
      100% { clip-path: inset(0 0 80% 0); }
    }

    @keyframes glitchBottom {
      0% { clip-path: inset(80% 0 0 0); }
      25% { clip-path: inset(70% 0 10% 0); }
      50% { clip-path: inset(50% 0 30% 0); }
      75% { clip-path: inset(60% 0 20% 0); }
      100% { clip-path: inset(80% 0 0 0); }
    }

    .message {
      margin-top: 20px;
      font-size: 1.5rem;
      color: #ccc;
      animation: glitch 1.2s infinite;
    }

    .home-link {
      margin-top: 30px;
      font-size: 1rem;
      color: #00ffff;
      text-decoration: underline;
      transition: color 0.3s ease;
    }

    .home-link:hover {
      color: #fff;
    }
  </style>
</head>
<body>
  <div class="glitch" data-text="500">500</div>
  <div class="message glitch" data-text="Internal Server Error">Internal Server Error</div>
 
</body>
</html>
