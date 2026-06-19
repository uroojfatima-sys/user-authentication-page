<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Urooj's User Authentication</title>
  <link rel="stylesheet" href="style.css" />
  
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
</head>
<body>
 
 
<div class="bg-doodle" aria-hidden="true">
  <svg viewBox="0 0 1440 900" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
    
    <g opacity="0.18" fill="none" stroke="#1a2744" stroke-width="1.2">
      <circle cx="80" cy="80" r="55"/>
      <circle cx="80" cy="80" r="38"/>
      <circle cx="80" cy="80" r="22"/>
      <line x1="25" y1="80" x2="135" y2="80"/><line x1="80" y1="25" x2="80" y2="135"/>
      <line x1="40" y1="40" x2="120" y2="120"/><line x1="120" y1="40" x2="40" y2="120"/>
      <polygon points="80,30 95,65 132,65 103,85 114,122 80,100 46,122 57,85 28,65 65,65" fill="none"/>
    </g>
    
    <g opacity="0.18" fill="none" stroke="#1a2744" stroke-width="1.2">
      <circle cx="1360" cy="80" r="55"/>
      <circle cx="1360" cy="80" r="38"/>
      <circle cx="1360" cy="80" r="22"/>
      <line x1="1305" y1="80" x2="1415" y2="80"/><line x1="1360" y1="25" x2="1360" y2="135"/>
      <line x1="1320" y1="40" x2="1400" y2="120"/><line x1="1400" y1="40" x2="1320" y2="120"/>
      <polygon points="1360,30 1375,65 1412,65 1383,85 1394,122 1360,100 1326,122 1337,85 1308,65 1345,65" fill="none"/>
    </g>
    
    <g opacity="0.18" fill="none" stroke="#1a2744" stroke-width="1.2">
      <circle cx="80" cy="820" r="55"/>
      <circle cx="80" cy="820" r="38"/>
      <circle cx="80" cy="820" r="22"/>
      <line x1="25" y1="820" x2="135" y2="820"/><line x1="80" y1="765" x2="80" y2="875"/>
      <line x1="40" y1="780" x2="120" y2="860"/><line x1="120" y1="780" x2="40" y2="860"/>
    </g>
    
    <g opacity="0.18" fill="none" stroke="#1a2744" stroke-width="1.2">
      <circle cx="1360" cy="820" r="55"/>
      <circle cx="1360" cy="820" r="38"/>
      <circle cx="1360" cy="820" r="22"/>
      <line x1="1305" y1="820" x2="1415" y2="820"/><line x1="1360" y1="765" x2="1360" y2="875"/>
      <line x1="1320" y1="780" x2="1400" y2="860"/><line x1="1400" y1="780" x2="1320" y2="860"/>
    </g>
 
     
    <g opacity="0.35" fill="#1a2744">
     
      <path d="M200,60 l3,-10 3,10 10,3 -10,3 -3,10 -3,-10 -10,-3z"/>
      <path d="M1240,55 l3,-10 3,10 10,3 -10,3 -3,10 -3,-10 -10,-3z"/>
      <path d="M350,120 l2,-7 2,7 7,2 -7,2 -2,7 -2,-7 -7,-2z"/>
      <path d="M1100,120 l2,-7 2,7 7,2 -7,2 -2,7 -2,-7 -7,-2z"/>
      <path d="M150,200 l2,-7 2,7 7,2 -7,2 -2,7 -2,-7 -7,-2z"/>
      <path d="M1290,200 l2,-7 2,7 7,2 -7,2 -2,7 -2,-7 -7,-2z"/>
      <path d="M50,350 l2,-7 2,7 7,2 -7,2 -2,7 -2,-7 -7,-2z"/>
      <path d="M1390,350 l2,-7 2,7 7,2 -7,2 -2,7 -2,-7 -7,-2z"/>
      <path d="M100,500 l2,-7 2,7 7,2 -7,2 -2,7 -2,-7 -7,-2z"/>
      <path d="M1340,480 l2,-7 2,7 7,2 -7,2 -2,7 -2,-7 -7,-2z"/>
       
      <path d="M270,90 l4,0 0,4 -4,0z" transform="rotate(45,270,90)"/>
      <path d="M1170,90 l4,0 0,4 -4,0z" transform="rotate(45,1170,90)"/>
      <path d="M180,160 l3,0 0,3 -3,0z" transform="rotate(45,180,160)"/>
      <path d="M1260,160 l3,0 0,3 -3,0z" transform="rotate(45,1260,160)"/>
      <path d="M90,270 l3,0 0,3 -3,0z" transform="rotate(45,90,270)"/>
      <path d="M1350,270 l3,0 0,3 -3,0z" transform="rotate(45,1350,270)"/>
    
      <circle cx="320" cy="160" r="2.5"/>
      <circle cx="330" cy="150" r="1.5"/>
      <circle cx="1110" cy="160" r="2.5"/>
      <circle cx="1120" cy="150" r="1.5"/>
      <circle cx="160" cy="420" r="2.5"/>
      <circle cx="1280" cy="420" r="2.5"/>
    </g>
 
     
    <g opacity="0.14" fill="none" stroke="#1a2744" stroke-width="1.4">
     
      <path d="M120,310 q-15,-20 5,-30 q5,-25 30,-20 q10,-20 28,-10 q20,-5 18,12 q15,2 12,18 q5,10 -10,12 z"/>
       
      <path d="M1320,310 q-15,-20 5,-30 q5,-25 30,-20 q10,-20 28,-10 q20,-5 18,12 q15,2 12,18 q5,10 -10,12 z"/>
       
      <path d="M80,660 q-15,-20 5,-30 q5,-25 30,-20 q10,-20 28,-10 q20,-5 18,12 q15,2 12,18 q5,10 -10,12 z"/>
       
      <path d="M1290,680 q-15,-20 5,-30 q5,-25 30,-20 q10,-20 28,-10 q20,-5 18,12 q15,2 12,18 q5,10 -10,12 z"/>
    </g>
 
     
    <g opacity="0.22" fill="none" stroke="#1a2744" stroke-width="1.5">
      <path d="M680,30 A28,28 0 1,0 680,86 A18,18 0 1,1 680,30"/>
    </g>
 
    
    <g opacity="0.16" fill="none" stroke="#1a2744" stroke-width="1.3" stroke-linecap="round">
   
      <path d="M30,450 Q70,400 90,350"/>
      <path d="M55,425 Q40,400 50,380" /><path d="M55,425 Q70,415 75,395"/>
      <path d="M75,395 Q60,375 65,360"/><path d="M75,395 Q90,385 88,370"/>
      <path d="M50,380 Q35,360 40,345"/><path d="M50,380 Q65,370 66,355"/>
      
      <path d="M20,600 Q55,555 75,510"/>
      <path d="M42,578 Q30,558 38,542"/><path d="M42,578 Q58,568 60,552"/>
      <path d="M60,545 Q46,528 50,514"/><path d="M60,545 Q73,536 74,522"/>
     
      <path d="M1410,450 Q1370,400 1350,350"/>
      <path d="M1385,425 Q1400,400 1390,380"/><path d="M1385,425 Q1370,415 1365,395"/>
      <path d="M1365,395 Q1380,375 1375,360"/><path d="M1365,395 Q1350,385 1352,370"/>
      <path d="M1390,380 Q1405,360 1400,345"/><path d="M1390,380 Q1375,370 1374,355"/>
       
      <path d="M1420,600 Q1385,555 1365,510"/>
      <path d="M1398,578 Q1410,558 1402,542"/><path d="M1398,578 Q1382,568 1380,552"/>
      <path d="M1380,545 Q1394,528 1390,514"/><path d="M1380,545 Q1367,536 1366,522"/>
    </g>
 
     
    <g opacity="0.12" fill="none" stroke="#1a2744" stroke-width="1">
      <rect x="15" y="540" width="18" height="18" transform="rotate(15,24,549)"/>
      <rect x="1405" y="540" width="18" height="18" transform="rotate(-15,1414,549)"/>
      <circle cx="45" cy="680" r="8"/>
      <circle cx="1395" cy="680" r="8"/>
      <rect x="25" y="720" width="10" height="10" transform="rotate(45,30,725)"/>
      <rect x="1400" y="720" width="10" height="10" transform="rotate(45,1405,725)"/>
    </g>
 
     
    <g opacity="0.25" stroke="#1a2744" stroke-width="1.4" stroke-linecap="round">
      <line x1="460" y1="40" x2="460" y2="52"/><line x1="454" y1="46" x2="466" y2="46"/>
      <line x1="980" y1="40" x2="980" y2="52"/><line x1="974" y1="46" x2="986" y2="46"/>
      <line x1="240" y1="230" x2="240" y2="240"/><line x1="235" y1="235" x2="245" y2="235"/>
      <line x1="1200" y1="230" x2="1200" y2="240"/><line x1="1195" y1="235" x2="1205" y2="235"/>
    </g>
  </svg>
</div>
 
 
<div class="page-wrapper">
 
  
  <div class="hero">
    
    <div class="hero-figure" role="img" aria-label="Illustrated woman in hijab">
      <svg viewBox="0 0 160 200" xmlns="http://www.w3.org/2000/svg" fill="none">
        
        <path d="M20,200 Q18,155 30,130 Q50,115 80,112 Q110,115 130,130 Q142,155 140,200Z"
              fill="#1a2744" stroke="#1a2744" stroke-width="1"/>
       
        <path d="M30,105 Q28,60 80,52 Q132,60 130,105 Q115,125 80,130 Q45,125 30,105Z"
              fill="#1a2744" stroke="#0d1b3e" stroke-width="1.5"/>
         
        <path d="M48,108 Q46,75 80,68 Q114,75 112,108 Q100,122 80,125 Q60,122 48,108Z"
              fill="#243055" stroke="none"/>
         
        <path d="M48,100 Q46,112 80,118 Q114,112 112,100 Q100,93 80,92 Q60,93 48,100Z"
              fill="#1a2744" stroke="none"/>
        
        <ellipse cx="80" cy="84" rx="20" ry="18" fill="#f5e6d3"/>
       
        <ellipse cx="72" cy="82" rx="5" ry="3.5" fill="#1a2744"/>
        <ellipse cx="88" cy="82" rx="5" ry="3.5" fill="#1a2744"/>
        
        <ellipse cx="73.5" cy="81" rx="2" ry="1.5" fill="white"/>
        <ellipse cx="89.5" cy="81" rx="2" ry="1.5" fill="white"/>
         
        <path d="M67,76 Q72,73 77,76" stroke="#1a2744" stroke-width="1.5" stroke-linecap="round"/>
        <path d="M83,76 Q88,73 93,76" stroke="#1a2744" stroke-width="1.5" stroke-linecap="round"/>
         
        <path d="M36,100 Q38,135 42,150" stroke="#2e3d6e" stroke-width="1" opacity="0.5"/>
        <path d="M124,100 Q122,135 118,150" stroke="#2e3d6e" stroke-width="1" opacity="0.5"/>
        <path d="M30,105 Q25,130 28,170" stroke="#2e3d6e" stroke-width="1" opacity="0.4"/>
        <path d="M130,105 Q135,130 132,170" stroke="#2e3d6e" stroke-width="1" opacity="0.4"/>
        
        <g fill="#1a2744" opacity="0.6">
          <path d="M15,55 l2,-6 2,6 6,2 -6,2 -2,6 -2,-6 -6,-2z"/>
          <path d="M140,45 l1.5,-5 1.5,5 5,1.5 -5,1.5 -1.5,5 -1.5,-5 -5,-1.5z"/>
          <path d="M10,90 l1.2,-4 1.2,4 4,1.2 -4,1.2 -1.2,4 -1.2,-4 -4,-1.2z"/>
        </g>
       
        <g stroke="#1a2744" stroke-width="1" fill="none" opacity="0.3">
          <path d="M128,72 q-5,-8 3,-10 q2,-9 10,-7 q3,-7 9,-3 q7,-2 7,4 q5,1 4,6 q2,3 -3,4 z"/>
          <path d="M8,68 q-5,-8 3,-10 q2,-9 10,-7 q3,-7 9,-3 q7,-2 7,4 q5,1 4,6 q2,3 -3,4 z"/>
        </g>
        
        <g stroke="#1a2744" stroke-width="1.2" fill="none" opacity="0.5">
          <path d="M73,18 A12,12 0 1,0 73,42 A8,8 0 1,1 73,18"/>
        </g>
       
        <g stroke="#1a2744" stroke-width="1" fill="none" stroke-linecap="round" opacity="0.35">
          <path d="M4,145 Q14,130 18,115"/>
          <path d="M10,135 Q5,125 8,118"/><path d="M10,135 Q17,128 18,120"/>
          <path d="M148,145 Q138,130 134,115"/>
          <path d="M142,135 Q147,125 144,118"/><path d="M142,135 Q135,128 134,120"/>
        </g>
      </svg>
    </div>
 
    <h1>Welcome to Urooj's User Authentication</h1>
    <p>Securely access your account or create a new one to continue your journey.</p>
  </div>
 
  
  <div class="auth-card" role="main">
 
     
    <div class="tabs" role="tablist" aria-label="Authentication options">
      <button class="tab-btn active" data-tab="login"  role="tab" aria-selected="true"  aria-controls="panel-login">Login</button>
      <button class="tab-btn"        data-tab="signup" role="tab" aria-selected="false" aria-controls="panel-signup">Sign Up</button>
    </div>
 
    
    <div class="form-panel active" id="panel-login" role="tabpanel" aria-labelledby="tab-login">
 
      <div class="alert" id="login-alert" role="alert" aria-live="polite"></div>
 
      <form id="login-form" novalidate autocomplete="on">
 
       
        <div class="field">
          <label for="login-email">Email Address</label>
          <div class="input-wrap">
            <svg class="icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            <input type="email" id="login-email" name="email" placeholder="Enter your email" autocomplete="email" aria-required="true" aria-describedby="login-email-err" />
          </div>
          <span class="field-error" id="login-email-err" role="alert"></span>
        </div>
 
       
        <div class="field">
          <label for="login-password">Password</label>
          <div class="input-wrap">
            <svg class="icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
            <input type="password" id="login-password" name="password" placeholder="Enter your password" autocomplete="current-password" aria-required="true" aria-describedby="login-pw-err" />
            <button type="button" class="toggle-pw" aria-label="Show password">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
            </button>
          </div>
          <span class="field-error" id="login-pw-err" role="alert"></span>
        </div>
 
         
        <div class="row-options">
          <label class="remember-wrap">
            <input type="checkbox" name="remember" checked />
            <span class="custom-check">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
              </svg>
            </span>
            <span>Remember Me</span>
          </label>
          <a href="#" class="forgot-link" id="forgot-link">Forgot Password?</a>
        </div>
 
       
        <button type="submit" class="btn-primary" id="btn-login">
          <span class="btn-text">Login</span>
          <svg class="arrow-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
          </svg>
          <span class="spinner" aria-hidden="true"></span>
        </button>
 
      </form>
 
      
      <div class="divider">or continue with</div>
      <div class="social-row">
        <button class="btn-social" type="button" aria-label="Continue with Google">
           
          <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
          </svg>
          Google
        </button>
        <button class="btn-social" type="button" aria-label="Continue with Apple">
           
          <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" fill="currentColor">
            <path d="M17.05 20.28c-.98.95-2.05.8-3.08.35-1.09-.46-2.09-.48-3.24 0-1.44.62-2.2.44-3.06-.35C2.79 15.25 3.51 7.7 9.05 7.4c1.27.07 2.16.74 2.9.8.96-.17 1.87-.84 3.05-.9 1.44.08 2.5.69 3.18 1.77-2.7 1.74-2.26 5.52.52 6.89-.65 1.6-1.5 3.2-1.65 4.32zM12.03 7.25c-.15-2.23 1.66-4.07 3.74-4.25.29 2.58-2.34 4.5-3.74 4.25z"/>
          </svg>
          Apple
        </button>
      </div>
 
      <p class="terms">
        By logging in, you agree to our<br>
        <a href="#">Terms of Service</a> &nbsp;and&nbsp; <a href="#">Privacy Policy</a>
      </p>
 
    </div> 
  
    <div class="form-panel" id="panel-signup" role="tabpanel" aria-labelledby="tab-signup">
 
      <div class="alert" id="signup-alert" role="alert" aria-live="polite"></div>
 
      <form id="signup-form" novalidate autocomplete="off">
 
       
        <div class="field">
          <label for="signup-name">Full Name</label>
          <div class="input-wrap">
            <svg class="icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            <input type="text" id="signup-name" name="full_name" placeholder="Enter your full name" autocomplete="name" aria-required="true" aria-describedby="signup-name-err" />
          </div>
          <span class="field-error" id="signup-name-err" role="alert"></span>
        </div>
        
 
       
        <div class="field">
          <label for="signup-email">Email Address</label>
          <div class="input-wrap">
            <svg class="icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            <input type="email" id="signup-email" name="email" placeholder="Enter your email" autocomplete="email" aria-required="true" aria-describedby="signup-email-err" />
          </div>
          <span class="field-error" id="signup-email-err" role="alert"></span>
        </div>
 
        
        <div class="field">
          <label for="signup-password">Password</label>
          <div class="input-wrap">
            <svg class="icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
            <input type="password" id="signup-password" name="password" placeholder="Create a password" autocomplete="new-password" aria-required="true" aria-describedby="signup-pw-err" />
            <button type="button" class="toggle-pw" aria-label="Show password">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
            </button>
          </div>
          <span class="field-error" id="signup-pw-err" role="alert"></span>
         
          <div class="pw-strength" id="pw-strength" aria-live="polite">
            <div class="pw-bars">
              <div class="pw-bar"></div>
              <div class="pw-bar"></div>
              <div class="pw-bar"></div>
              <div class="pw-bar"></div>
              <div class="pw-bar"></div>
            </div>
            <span class="pw-label" id="pw-label"></span>
          </div>
        </div>
 
         
        <div class="field">
          <label for="signup-confirm">Confirm Password</label>
          <div class="input-wrap">
            <svg class="icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
            <input type="password" id="signup-confirm" name="confirm_password" placeholder="Re-enter your password" autocomplete="new-password" aria-required="true" aria-describedby="signup-confirm-err" />
            <button type="button" class="toggle-pw" aria-label="Show password">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
            </button>
          </div>
          <span class="field-error" id="signup-confirm-err" role="alert"></span>
        </div>
 
      
        <button type="submit" class="btn-primary" id="btn-signup">
          <span class="btn-text">Create Account</span>
          <svg class="arrow-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
          </svg>
          <span class="spinner" aria-hidden="true"></span>
        </button>
 
      </form>
 
       
      <div class="divider">or sign up with</div>
      <div class="social-row">
        <button class="btn-social" type="button" aria-label="Sign up with Google">
          <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
          </svg>
          Google
        </button>
        <button class="btn-social" type="button" aria-label="Sign up with Apple">
          <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" fill="currentColor">
            <path d="M17.05 20.28c-.98.95-2.05.8-3.08.35-1.09-.46-2.09-.48-3.24 0-1.44.62-2.2.44-3.06-.35C2.79 15.25 3.51 7.7 9.05 7.4c1.27.07 2.16.74 2.9.8.96-.17 1.87-.84 3.05-.9 1.44.08 2.5.69 3.18 1.77-2.7 1.74-2.26 5.52.52 6.89-.65 1.6-1.5 3.2-1.65 4.32zM12.03 7.25c-.15-2.23 1.66-4.07 3.74-4.25.29 2.58-2.34 4.5-3.74 4.25z"/>
          </svg>
          Apple
        </button>
      </div>
 
      <p class="terms">
        By signing up, you agree to our<br>
        <a href="#">Terms of Service</a> &nbsp;and&nbsp; <a href="#">Privacy Policy</a>
      </p>
 
    </div> 
 
  </div> 
 
</div>
 
 
<div class="modal-overlay" id="forgot-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title">
  <div class="modal">
    <button class="modal-close" id="modal-close" aria-label="Close modal">&times;</button>
    <h2 id="modal-title">Reset Password</h2>
    <p>Enter the email linked to your account. We'll send you a link to reset your password.</p>
 
    <div class="alert" id="forgot-alert" role="alert" aria-live="polite"></div>
 
    <form id="forgot-form" novalidate>
      <div class="field">
        <label for="forgot-email">Email Address</label>
        <div class="input-wrap">
          <svg class="icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
          </svg>
          <input type="email" id="forgot-email" name="email" placeholder="Enter your email" autocomplete="email" />
        </div>
      </div>
      <button type="submit" class="btn-primary">
        <span class="btn-text">Send Reset Link</span>
        <svg class="arrow-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
        </svg>
        <span class="spinner" aria-hidden="true"></span>
      </button>
    </form>
  </div>
</div>

<div class="toast-container" id="toast-container" aria-live="polite"></div>
 
<script src="script.js"></script>
</body>
</html>