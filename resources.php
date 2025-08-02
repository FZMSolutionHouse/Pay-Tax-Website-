<!DOCTYPE html>
<html lang="en">
<head>
   
    <meta charset="UTF-8">
    <title>Resources</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link rel="stylesheet" href="assests/css/footer.css">
   <style>
   
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background-color: #f5f5f5;
}

/* Responsive PDF Resources Heading */
h1 {
    text-align: center;
    color: #2d5a27;
    font-size: 3rem;
    font-weight: bold;
    margin-top: 80px;
    margin-bottom: 2rem;
    padding: 1rem;
    line-height: 1.2;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 1rem;
}

/* PDF Section */
.pdf-section {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 1rem;
}

.pdf-container {
    background: #ffffff;
    padding: 15px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.pdf-container:hover {
    transform: translateY(-5px);
}

.pdf-title {
    font-weight: bold;
    color: #2d5a27;
    margin-bottom: 10px;
    font-size: 16px;
}

iframe {
    width: 100%;
    height: 250px;
    border: 1px solid #ccc;
    border-radius: 6px;
}

a.download-link {
    display: inline-block;
    margin-top: 10px;
    color: white;
    background-color: #2d5a27;
    padding: 8px 14px;
    border-radius: 20px;
    text-decoration: none;
    font-size: 14px;
    transition: background 0.3s ease;
}

a.download-link:hover {
    background-color: #4a7c59;
}

/* RESPONSIVE BREAKPOINTS */

/* Tablet (768px and below) */
@media screen and (max-width: 768px) {
    h1 {
        font-size: 2.5rem;
        margin-top: 4rem;
        margin-bottom: 1.5rem;
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .pdf-section {
        grid-template-columns: 1fr;
        gap: 1.5rem;
        padding: 0 1rem;
    }
    
    .pdf-container {
        padding: 12px;
    }
    
    iframe {
        height: 200px;
    }
}

/* Mobile (480px and below) */
@media screen and (max-width: 480px) {
    h1 {
        font-size: 2rem;
        margin-top: 3rem;
        margin-bottom: 1rem;
        padding: 0.5rem;
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .pdf-section {
        padding: 0 0.5rem;
        gap: 1rem;
    }
    
    .pdf-container {
        padding: 10px;
    }
    
    .pdf-title {
        font-size: 14px;
        line-height: 1.3;
    }
    
    iframe {
        height: 180px;
    }
    
    a.download-link {
        font-size: 12px;
        padding: 6px 12px;
    }
}

/* Extra Small Mobile (320px and below) */
@media screen and (max-width: 320px) {
    h1 {
        font-size: 1.5rem;
        margin-top: 2rem;
        word-break: break-word;
    }
    
    .pdf-section {
        padding: 0 0.25rem;
    }
    
    .pdf-container {
        padding: 8px;
    }
    
    iframe {
        height: 150px;
    }
}

/* Landscape Mobile */
@media screen and (max-height: 500px) and (orientation: landscape) {
    h1 {
        font-size: 1.8rem;
        margin-top: 1rem;
        margin-bottom: 0.5rem;
    }
}

/* For devices with very tall screens */
@media screen and (min-height: 800px) {
    h1 {
        margin-top: 8rem;
    }
}

 
    
    /* Navbar */
    
     /* NAvbar style */
         .navbar {
            background: linear-gradient(135deg, #2d5a27 0%, #4a7c59 50%, #7dd87f 100%);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            padding: 0 20px;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            height: 80px;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 80px;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .logo {
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 28px;
            font-weight: bold;
            color: white;
        }

        .logo:hover {
            transform: scale(1.05);
        }

        .nav-menu {
            display: flex;
            align-items: center;
            list-style: none;
            gap: 30px;
        }

        .nav-item {
            position: relative;
        }

        .nav-link {
            color: white;
            text-decoration: none;
            font-size: 16px;
            font-weight: 500;
            padding: 12px 20px;
            border-radius: 8px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .nav-link.active {
            background: rgba(144, 238, 144, 0.2);
            border: 1px solid rgba(144, 238, 144, 0.3);
        }

        .dropdown {
            position: relative;
        }

        .dropdown-arrow {
            font-size: 12px;
            transition: transform 0.3s ease;
        }

        .dropdown:hover .dropdown-arrow {
            transform: rotate(180deg);
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            background: white;
            min-width: 200px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .dropdown:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-item {
            display: block;
            padding: 15px 20px;
            color: #333;
            text-decoration: none;
            transition: all 0.3s ease;
            border-radius: 8px;
            margin: 5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .dropdown-item:hover {
            background: linear-gradient(135deg, #45644A, #2d5a3d);
            color: white;
            transform: translateX(5px);
        }

        .signup-btn {
            background: linear-gradient(135deg, #90EE90, #32CD32);
            color: #2d5a3d;
            padding: 12px 25px;
            border: none;
            border-radius: 25px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .signup-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(144, 238, 144, 0.4);
        }

        .icon {
            font-size: 18px;
        }

        /* Hamburger Menu Button */
        .hamburger {
            display: none;
            flex-direction: column;
            cursor: pointer;
            padding: 5px;
        }

        .hamburger span {
            width: 25px;
            height: 3px;
            background: white;
            margin: 3px 0;
            transition: 0.3s;
            border-radius: 2px;
        }

        .hamburger.active span:nth-child(1) {
            transform: rotate(-45deg) translate(-5px, 6px);
        }

        .hamburger.active span:nth-child(2) {
            opacity: 0;
        }

        .hamburger.active span:nth-child(3) {
            transform: rotate(45deg) translate(-5px, -6px);
        }

        /* Desktop Styles */
        @media (min-width: 769px) {
            .desktop-signup {
                display: flex;
            }
            
            .mobile-signup {
                display: none;
            }
        }

        /* Mobile Styles */
        @media (max-width: 768px) {
            .nav-container {
                padding: 0 15px;
            }
            
            .logo {
                font-size: 24px;
            }

            .hamburger {
                display: flex;
            }

            .desktop-signup {
                display: none;
            }

            .nav-menu {
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background: linear-gradient(135deg, #2d5a3d 0%, #45644A 100%);
                flex-direction: column;
                align-items: stretch;
                gap: 0;
                padding: 20px 0;
                transform: translateY(-100%);
                opacity: 0;
                visibility: hidden;
                transition: all 0.3s ease;
                box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            }

            .nav-menu.active {
                transform: translateY(0);
                opacity: 1;
                visibility: visible;
            }

            .nav-item {
                width: 100%;
                text-align: center;
            }

            .nav-link {
                padding: 15px 20px;
                margin: 5px 20px;
                border-radius: 8px;
                justify-content: center;
                width: auto;
            }

            .dropdown-menu {
                position: static;
                opacity: 1;
                visibility: visible;
                transform: none;
                box-shadow: none;
                background: rgba(255, 255, 255, 0.1);
                margin: 0 20px;
                border-radius: 8px;
                display: none;
            }

            .dropdown.active .dropdown-menu {
                display: block;
            }

            .dropdown-item {
                color: white;
                margin: 5px 10px;
            }

            .dropdown-item:hover {
                background: rgba(255, 255, 255, 0.1);
                transform: none;
            }

            .mobile-signup {
                display: flex;
                margin: 10px 20px;
                justify-content: center;
            }
        }


</style>
    
</head>
<?php

?>
<body>  


 <!-- Navbar -->
  
<nav class="navbar">
        <div class="nav-container">
            <a href="http://www.keytaxconsultancy.com/index.php" class="logo">
                KTC
            </a>
            
            <div class="nav-right">
                <ul class="nav-menu" id="navMenu">
                    <li class="nav-item">
                        <a href="index.php" class="nav-link active">
                            <span class="icon">🏠</span>
                            Home
                        </a>
                    </li>
                    
                    <li class="nav-item dropdown" id="taxToolDropdown">
                        <a href="#" class="nav-link" onclick="toggleDropdown(event)">
                            <span class="icon">⚙️</span>
                            Tax Tool
                            <span class="dropdown-arrow">▼</span>
                        </a>
                        <div class="dropdown-menu">
                            <a href="calculator.php" class="dropdown-item">
                                <span class="icon">🧮</span>
                                Calculator
                            </a>
                            <a href="NTN_page.php"class="dropdown-item">
                                <span class="icon">📋</span>
                                NTN
                            </a>
                            <a href="blog.php" class="dropdown-item">
                                <span class="icon">📝</span>
                                Blogs
                            </a>
                            <a href="faq.php" class="dropdown-item">
                                <span class="icon">❓</span>
                                FAQ
                            </a>
                        </div>
                    </li>
                    
                    <li class="nav-item">
                        <a href="resources.php" class="nav-link">
                            <span class="icon">📚</span>
                            Resource
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a href="BS.php" class="nav-link">
                            <span class="icon">💼</span>
                            Business Service
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a href="contactus.php" class="nav-link">
                            <span class="icon">📞</span>
                            Contact Us
                        </a>
                    </li>

                    <li class="nav-item mobile-signup">
                        <a href="sigupup.php" class="signup-btn">
                            <span class="icon">👤</span>
                            Sign Up
                        </a>
                    </li>
                </ul>
                
                <a href="sigupup.php" class="signup-btn desktop-signup">
                    <span class="icon">👤</span>
                    Sign Up
                </a>
                
                <div class="hamburger" onclick="toggleMenu()">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </div>
    </nav>
 <!-- END  -->
 
 
    <h1>📚 PDF Resources</h1>

    <div class="pdf-section">
        <div class="pdf-container">
            <div class="pdf-title">Appellate Tribunal Inland Revenue Rules 2010 SRO</div>
            <iframe src="pdfs/file1.pdf#toolbar=0"></iframe>
            <a class="download-link" href="pdfs/file1.pdf" target="_blank">Open Full PDF</a>
        </div>

        <div class="pdf-container">
            <div class="pdf-title">Customs Act 1969 - June 2023</div>
            <iframe src="pdfs/file2.pdf#toolbar=0"></iframe>
            <a class="download-link" href="pdfs/file2.pdf" target="_blank">Open Full PDF</a>
        </div>

                <div class="pdf-container">
            <div class="pdf-title">Customs Rules, 2001</div>
            <iframe src="pdfs/file3.pdf#toolbar=0"></iframe>
            <a class="download-link" href="pdfs/file3.pdf" target="_blank">Open Full PDF</a>
        </div>

                <div class="pdf-container">
            <div class="pdf-title">ICT Ordinance - June 2023</div>
            <iframe src="pdfs/file4.pdf#toolbar=0"></iframe>
            <a class="download-link" href="pdfs/file4.pdf" target="_blank">Open Full PDF</a>
        </div>

                <div class="pdf-container">
            <div class="pdf-title">FED Act - June 2023</div>
            <iframe src="pdfs/file5.pdf#toolbar=0"></iframe>
            <a class="download-link" href="pdfs/file5.pdf" target="_blank">Open Full PDF</a>
        </div>

                <div class="pdf-container">
            <div class="pdf-title">Federal Excise Rules, 2005 - Oct 2023</div>
            <iframe src="pdfs/file6.pdf#toolbar=0"></iframe>
            <a class="download-link" href="pdfs/file6.pdf" target="_blank">Open Full PDF</a>
        </div>

                <div class="pdf-container">
            <div class="pdf-title">ITO 2001 - June 2023</div>
            <iframe src="pdfs/file7.pdf#toolbar=0"></iframe>
            <a class="download-link" href="pdfs/file7.pdf" target="_blank">Open Full PDF</a>
        </div>

                <div class="pdf-container">
            <div class="pdf-title">ITO 2001 - June 2024</div>
            <iframe src="pdfs/file8.pdf#toolbar=0"></iframe>
            <a class="download-link" href="pdfs/file8.pdf" target="_blank">Open Full PDF</a>
        </div>

                <div class="pdf-container">
            <div class="pdf-title">SRB withholding rules 2011</div>
            <iframe src="pdfs/file9.pdf#toolbar=0"></iframe>
            <a class="download-link" href="pdfs/file9.pdf" target="_blank">Open Full PDF</a>
        </div>

         <div class="pdf-container">
            <div class="pdf-title">STA 1990 - June 2023</div>
            <iframe src="pdfs/file10.pdf#toolbar=0"></iframe>
            <a class="download-link" href="pdfs/file10.pdf" target="_blank">Open Full PDF</a>
        </div>

         <div class="pdf-container">
            <div class="pdf-title">Income Tax Rules, 2002 - Nov 2023</div>
            <iframe src="pdfs/file12.pdf#toolbar=0"></iframe>
            <a class="download-link" href="pdfs/file12.pdf" target="_blank">Open Full PDF</a>
        </div>


                 <div class="pdf-container">
            <div class="pdf-title">Sales Tax Rules, 2006 - Oct 2023</div>
            <iframe src="pdfs/file12.pdf#toolbar=0"></iframe>
            <a class="download-link" href="pdfs/file13.pdf" target="_blank">Open Full PDF</a>
        </div>

                 <div class="pdf-container">
            <div class="pdf-title">Sindh-Sales-Tax-on-Services-Act-2011-updated-upto-1st-July-2024-EOE-6</div>
            <iframe src="pdfs/file13.pdf#toolbar=0"></iframe>
            <a class="download-link" href="pdfs/file14.pdf" target="_blank">Open Full PDF</a>
        </div>
        
                 <div class="pdf-container">
            <div class="pdf-title">Sindh-Sales-Tax-Special-Procedure-Withholding-Rules-2014-Updated-upto-1st-July-2024-EOE-4</div>
            <iframe src="pdfs/file14.pdf#toolbar=0"></iframe>
            <a class="download-link" href="pdfs/file14.pdf" target="_blank">Open Full PDF</a>
        </div>


    </div>

 <!-- Footer -->
    <footer class="footer" id="contact">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Contact Information</h3>
                    <!--  <p><i class="fas fa-phone"></i> (555) 123-4567</p> -->
                    <p><i class="fas fa-envelope"></i>keytaxconsultancyofficial@gmail.com</p>
                    <div class="social-links">
                        <a href="https://www.facebook.com/"><i class="fab fa-facebook"></i></a>
                        <a href="https://www.instagram.com/keytaxconsultancy?igsh=MTluZzI5OGR2d3RyNA=="><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <p><a href="index.php">Home</a></p>
                    <p><a href="BS.php">Services</a></p>
                    <p><a href="contactus.php">Contact Us</a></p>
                </div>
                <div class="footer-section">
                    <h3>Services</h3>
                    <p><a href="BS.php">Individual Tax Return</a></p>
                    <p><a href="BS.php">Business Tax Filing</a></p>
                    <p><a href="BS.php">Tax Planning</a></p>
                    <p><a href="BS.php">Audit Protection</a></p>
                </div>
                <div class="footer-section">
                    <h3>Business Hours</h3>
                    <p>Monday - Friday: 9:00 AM - 6:00 PM</p>
                    <p>Saturday: 9:00 AM - 4:00 PM</p>
                    <p>Sunday: Closed</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Key Tax Consultancy. All rights reserved. | Privacy Policy | Terms of Service</p>
            </div>
        </div>
    </footer>

</body>
<script>
    
    
     
  //Navbar Session 
  
  
  
  function toggleMenu() {
            const navMenu = document.getElementById('navMenu');
            const hamburger = document.querySelector('.hamburger');
            
            navMenu.classList.toggle('active');
            hamburger.classList.toggle('active');
        }

        function toggleDropdown(event) {
            event.preventDefault();
            if (window.innerWidth <= 768) {
                const dropdown = document.getElementById('taxToolDropdown');
                dropdown.classList.toggle('active');
            }
        }

        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            const navMenu = document.getElementById('navMenu');
            const hamburger = document.querySelector('.hamburger');
            const navbar = document.querySelector('.navbar');
            
            if (!navbar.contains(event.target)) {
                navMenu.classList.remove('active');
                hamburger.classList.remove('active');
                
                // Close dropdown on mobile
                const dropdown = document.getElementById('taxToolDropdown');
                dropdown.classList.remove('active');
            }
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                const navMenu = document.getElementById('navMenu');
                const hamburger = document.querySelector('.hamburger');
                const dropdown = document.getElementById('taxToolDropdown');
                
                navMenu.classList.remove('active');
                hamburger.classList.remove('active');
                dropdown.classList.remove('active');
            }
        });

        // Handle navigation clicks
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', function(e) {
                if (this.getAttribute('href').startsWith('#') && !this.classList.contains('dropdown')) {
                    // Remove active class from all links
                    document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
                    // Add active class to clicked link
                    this.classList.add('active');
                    
                    // Close mobile menu
                    if (window.innerWidth <= 768) {
                        const navMenu = document.getElementById('navMenu');
                        const hamburger = document.querySelector('.hamburger');
                        navMenu.classList.remove('active');
                        hamburger.classList.remove('active');
                    }
                }
            });
        });
  
  
</script>
</html>
