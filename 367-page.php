 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>367 Banking Hub</title>
    <link rel="stylesheet" href="css/style.css">


<head>


    <style>

    /* Main Page Navbar Only */

    .site-header{
        position: sticky;
        top: 0;
        z-index: 1000;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 18px 70px;
        background: rgba(10,10,15,0.95);
        backdrop-filter: blur(12px);
        border-bottom: 1px solid rgba(255,255,255,0.08);
    }

    .public-nav{
        display:flex;
        gap:30px;
    }

    .public-nav a{
        color:white;
        text-decoration:none;
        transition:.3s;
    }

    .public-nav a:hover{
        color:#3b82f6;
    }

    .menu-btn{
    display:none;
    background:none;
    border:none;
    color:white;
    font-size:28px;
    cursor:pointer;
}

@media(max-width:768px){

    .site-header{
        padding:15px;
        flex-wrap:wrap;
    }

    .menu-btn{
        display:block;
    }

    .public-nav{
        display:none;
        width:100%;
        flex-direction:column;
        gap:15px;
        margin-top:15px;
    }

    .public-nav.active{
        display:flex;
    }

    .auth-actions{
        display:none;
        width:100%;
        flex-direction:column;
        margin-top:15px;
    }

    .auth-actions.active{
        display:flex;
    }
}

    </style>









</head>
<body>
<!-- OPENING SCREEN -->

<div id="intro-screen">

    <div class="intro-content">

        <svg class="intro-logo" viewBox="0 0 100 100">
            <rect width="100" height="100" rx="20" fill="#09090b"/>
            <path d="M30 70 V30 H45 Q55 30 55 40 Q55 50 45 50 H30 
            M45 50 H30 H45 Q60 50 60 60 Q60 70 45 70 H30"
            stroke="#3b82f6"
            stroke-width="8"
            stroke-linecap="round"
            stroke-linejoin="round"
            fill="none"/>

            <path d="M70 30 L55 50 L70 70"
            stroke="#ffffff"
            stroke-width="8"
            stroke-linecap="round"
            stroke-linejoin="round"
            fill="none"/>
        </svg>

        <h1>367 BANKING</h1>

        <p>Secure Financial Infrastructure</p>

    </div>

</div>
    <header class="site-header">
        <div class="brand-wrapper">
            <div class="brand-logo" onclick="navigateTo('landing')">
                <svg class="bank-logo-icon" viewBox="0 0 100 100">
                    <rect width="100" height="100" rx="20" fill="#09090b"/>
                    <path d="M30 70 V30 H45 Q55 30 55 40 Q55 50 45 50 H30 M45 50 H30 H45 Q60 50 60 60 Q60 70 45 70 H30" stroke="#3b82f6" stroke-width="8" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                    <path d="M70 30 L55 50 L70 70" stroke="#ffffff98" stroke-width="8" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                </svg>
                <span>367/BANKING</span>
            </div>
            <nav class="public-nav" id="public-nav-links">
                <a onclick="navigateTo('landing')" class="nav-item">Home</a>
                <a onclick="scrollToSection('story-section')" class="nav-item">Our Story</a>
                <a onclick="scrollToSection('ratings-section')" class="nav-item">Ratings</a>
            </nav>
        </div>
        <button class="menu-btn" onclick="toggleMenu()">
☰
</button>
        <div class="auth-actions" id="auth-header-actions">
          <a href="367-login.php">  <button class="btn-text" >Sign In</button></a>
           <a href="367-register.php"> <button class="btn-primary" >Open Account</button></a>
            <div class="country-selector-container">
                <div class="country-circle-trigger" onclick="toggleCountryDropdown()">
                    <span id="selected-flag-display">🇺🇸</span>
                </div>
                <div class="country-dropdown-menu hidden" id="country-dropdown">
                    <div class="country-option" onclick="changeCountry('🇺🇸', 'US')">🇺🇸 United States</div>
                    <div class="country-option" onclick="changeCountry('🇬🇧', 'UK')">🇬🇧 United Kingdom</div>
                    <div class="country-option" onclick="changeCountry('NG', 'NG')"> Nigeria</div>
                    <div class="country-option" onclick="changeCountry('🇪🇺', 'EU')">🇪🇺 Eurozone</div>
                    <div class="country-option" onclick="changeCountry('🇨🇦', 'CA')">🇨🇦 Canada</div>
                </div>
            </div>
               <button class="dark-toggle-btn" onclick="toggleDarkMode()">
    🌙
</button>

        </div>
    </header>

    <div id="view-landing" class="page-view">
        <section class="hero-section">
            <p class="hero-text">
                <strong>367 Banking</strong> is the precision financial stack for individuals and institutions. 
                Instant settlements, automated compliance, and a dashboard that respects your time.
            </p>
            <div class="hero-buttons">
               <a href="367-register.php"> <button class="btn-primary" >Open an account &rarr;</button></a>
              <a href="367-login.php">   <button class="btn-secondary" onclick="navigateTo('login')">Sign in</button></a>
            </div>
        </section>

        <section class="picture-gallery">
            <div class="image-placeholder-card">
                <img src="images/96d7b1be-43da-441d-9975-e253e111c3c5.jfif" alt="">
                <span class="image-tag">Institutional Vaults</span>
            </div>
            <div class="image-placeholder-card secondary-img">
                <img src="images/561c917a-c256-49c4-9ea9-d91394d8f5a9.jfif" alt="">
                <span class="image-tag">High Velocity Terminal UI</span>
            </div>
        </section>

        <section id="story-section" class="story-container">
            <div class="story-badge">Our Legacy</div>
            <h2>Engineered for High-Frequency Asset Management</h2>
            <p class="story-paragraph">
                Founded in 2026, 367 Banking was built on a simple thesis: standard modern ledger systems are too slow for fast-moving digital environments. We scrapped traditional architectural designs to construct an optimized ledger framework that handles secure transfers instantly.
            </p>
        </section>

        <section id="ratings-section" class="ratings-container">
            <div class="story-badge">Validation</div>
            <h2>Trusted Across the Ecosystem</h2>
            <div class="ratings-grid">
                <div class="rating-card">
                    <div class="stars">★★★★★</div>
                    <p class="quote">"The 367 UI handles high-volume transactions effortlessly. The platform speed is unmatched."</p>
                    <div class="author">— Marcus V., Chief Operations Officer</div>
                </div>
            </div>
        </section>

        <footer class="platform-footer">
            <div class="footer-bottom">
               
            </div>
        </footer>
        <footer class="premium-footer">

    <div class="footer-grid">

        <div>
            <h3>367 Banking</h3>
            <p>
                Modern infrastructure for secure digital banking,
                asset management and institutional finance.
            </p>
        </div>

        <div>
            <h4>Company</h4>
            <ul>
                <li>About</li>
                <li>Careers</li>
                <li>Security</li>
            </ul>
        </div>

        <div>
            <h4>Resources</h4>
            <ul>
                <li>Documentation</li>
                <li>API</li>
                <li>Support</li>
            </ul>
        </div>

        <div>
            <h4>Connect</h4>
            <ul>
                <li>Twitter</li>
                <li>LinkedIn</li>
                <li>Instagram</li>
            </ul>
        </div>

    </div>

    <div class="footer-bottom-line">
         &copy; 2026 367 Banking Corporation. All international ledger processing rights reserved.
    </div>

</footer>
    </div>

   

   

   

    <!-- AI ASSISTANT -->

<div class="ai-assistant-button" onclick="toggleAIChat()">
    🤖
</div>

<div class="ai-chat-box hidden" id="ai-chat-box">

    <div class="ai-chat-header">
        367 AI Assistant
    </div>

    <div class="ai-chat-messages" id="ai-chat-messages">

        <div class="ai-message">
            Hello 👋<br>
            How can I help with your finances today?
        </div>

        <div class="ai-input-area">
    
            <input
                type="text"
                id="ai-input"
                placeholder="Ask anything..."
            >
    
            <button onclick="sendAIMessage()">Send</button>
    
        </div>
    
    </div>
    </div>
<script>
function toggleMenu(){

    document
    .querySelector('.public-nav')
    .classList.toggle('active');

    document
    .querySelector('.auth-actions')
    .classList.toggle('active');

}
</script>

    <script src="js/app.js"></script>
</body>
</html> 