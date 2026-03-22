<?php include 'check_session.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Network Security Guide | CyberGuard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800&family=Exo+2:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .user-avatar{width:40px;height:40px;border-radius:50%;background:rgba(15,20,35,0.95);display:flex;align-items:center;justify-content:center;color:#00d4ff;font-weight:700;font-size:1.2rem;font-family:'Orbitron',sans-serif;cursor:pointer;transition:all 0.3s ease;border:2px solid var(--neon-cyan);box-shadow:0 0 20px rgba(0,212,255,0.5)}.user-avatar:hover{transform:scale(1.1);box-shadow:0 0 30px rgba(0,212,255,0.8)}.user-dropdown{position:relative;display:inline-block}.dropdown-content{display:none;position:absolute;right:0;top:50px;background:rgba(15,20,35,0.98);min-width:200px;border:1px solid var(--neon-cyan);border-radius:10px;box-shadow:0 8px 20px rgba(0,0,0,0.5);z-index:1000}.dropdown-content.show{display:block;animation:slideDown 0.3s ease}@keyframes slideDown{from{opacity:0;transform:translateY(-10px)}to{opacity:1;transform:translateY(0)}}.dropdown-header{padding:15px;border-bottom:1px solid rgba(0,212,255,0.2);background:rgba(0,212,255,0.05)}.dropdown-header .user-name{color:var(--neon-cyan);font-weight:600;font-size:1rem;margin-bottom:5px}.dropdown-header .user-email{color:#a0aec0;font-size:0.85rem}.dropdown-content a{color:#fff;padding:12px 20px;text-decoration:none;display:flex;align-items:center;gap:10px;transition:all 0.2s ease}.dropdown-content a:hover{background:rgba(0,212,255,0.1);color:var(--neon-cyan);padding-left:25px}.dropdown-content a i{font-size:1rem}
    <style>
        .knowledge-content {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 15px;
            padding: 40px;
            margin: 40px 0;
            backdrop-filter: blur(10px);
            position: relative;
            overflow: hidden;
        }
        
        .knowledge-content::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--neon-cyan), var(--neon-blue));
        }
        
        .content-section {
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .content-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        
        .content-title {
            color: var(--neon-cyan);
            font-size: 1.8rem;
            margin-bottom: 20px;
            font-family: 'Orbitron', monospace;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .content-text {
            color: var(--text-secondary);
            line-height: 1.8;
            font-size: 1.1rem;
            margin-bottom: 20px;
        }
        
        .content-list {
            padding-left: 30px;
            margin: 20px 0;
        }
        
        .content-list li {
            color: var(--text-secondary);
            margin-bottom: 15px;
            line-height: 1.8;
        }
        
        /* Style for ordered lists (numbers) */
        ol.content-list {
            list-style-type: decimal;
            padding-left: 30px;
        }
        
        ol.content-list li {
            padding-left: 10px;
        }
        
        ol.content-list li::marker {
            color: var(--neon-cyan);
            font-weight: bold;
            font-size: 1.1em;
        }
        
        /* Style for unordered lists (bullets) */
        ul.content-list {
            list-style-type: none;
            padding-left: 25px;
        }
        
        ul.content-list li {
            position: relative;
        }
        
        ul.content-list li::before {
            content: '▸';
            color: var(--neon-cyan);
            position: absolute;
            left: -20px;
            font-size: 1.1em;
        }
        
        .info-note {
            background: rgba(0, 255, 255, 0.1);
            border-left: 4px solid var(--neon-cyan);
            padding: 20px;
            margin: 25px 0;
            border-radius: 0 8px 8px 0;
        }
        
        .warning-note {
            background: rgba(255, 71, 87, 0.1);
            border-left: 4px solid var(--danger);
            padding: 20px;
            margin: 25px 0;
            border-radius: 0 8px 8px 0;
        }
        
        .success-note {
            background: rgba(46, 213, 115, 0.1);
            border-left: 4px solid var(--success);
            padding: 20px;
            margin: 25px 0;
            border-radius: 0 8px 8px 0;
        }
        
        .back-home-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 15px 30px;
            background: linear-gradient(90deg, var(--neon-cyan), var(--neon-blue));
            color: var(--dark-black);
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin-top: 40px;
            transition: all 0.3s;
        }
        
        .back-home-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 255, 255, 0.3);
        }
        
        .tag-cloud {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 25px 0;
        }
        
        .content-tag {
            padding: 8px 16px;
            background: rgba(0, 255, 255, 0.1);
            border: 1px solid rgba(0, 255, 255, 0.2);
            border-radius: 20px;
            color: var(--neon-cyan);
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        /* Network-specific styles */
        .network-table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
            background: rgba(15, 25, 45, 0.5);
            border-radius: 8px;
            overflow: hidden;
        }
        
        .network-table th {
            background: linear-gradient(90deg, var(--neon-cyan), var(--neon-blue));
            color: var(--dark-black);
            font-family: 'Orbitron', sans-serif;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        
        .network-table td {
            padding: 15px;
            border-bottom: 1px solid rgba(0, 243, 255, 0.1);
            color: var(--text-secondary);
        }
        
        .network-table tr:hover {
            background: rgba(0, 243, 255, 0.05);
        }
        
        .network-table tr:last-child td {
            border-bottom: none;
        }
        
        .implementation-box {
            background: rgba(185, 103, 255, 0.1);
            border-left: 4px solid var(--neon-purple);
            padding: 20px;
            margin: 25px 0;
            border-radius: 0 8px 8px 0;
        }
        
        .tools-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        
        .tool-card {
            background: rgba(15, 25, 45, 0.5);
            border: 1px solid rgba(0, 243, 255, 0.2);
            border-radius: 10px;
            padding: 20px;
            transition: all 0.3s;
        }
        
        .tool-card:hover {
            transform: translateY(-5px);
            border-color: var(--neon-cyan);
            box-shadow: 0 10px 20px rgba(0, 243, 255, 0.1);
        }
        
        .tool-icon {
            color: var(--neon-cyan);
            font-size: 2rem;
            margin-bottom: 15px;
        }
        
        @media (max-width: 768px) {
            .knowledge-content {
                padding: 25px 20px;
            }
            
            .content-title {
                font-size: 1.5rem;
            }
            
            .content-text {
                font-size: 1rem;
            }
            
            .tools-grid {
                grid-template-columns: 1fr;
            }
            
            .network-table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <!-- Matrix Background Animation -->
    <div class="matrix-bg"></div>
    
    <!-- Navigation -->
    <div class="navbar">
        <div class="container">
            <div class="logo">
                <span class="cyber-text">CYBER</span><span class="guard-text">GUARD</span>
                <div class="pulse-dot"></div>
            </div>
            
            <div class="nav-links">
                <a href="index.php" class="nav-link"><i class="fas fa-home"></i> <span>Home</span></a>
                <?php if ($isLoggedIn): ?>
                    <?php if (!$isAdmin): ?><a href="quiz.php" class="nav-btn"><i class="fas fa-question-circle"></i> <span>Quiz</span></a><?php endif; ?>
                    <?php if ($isAdmin): ?><a href="admin_dashboard.php" class="nav-btn"><i class="fas fa-user-shield"></i> <span>Admin Panel</span></a><?php endif; ?>
                    <div class="user-dropdown"><div class="user-avatar" onclick="toggleDropdown()"><?php echo $userInitial; ?></div><div id="userDropdown" class="dropdown-content"><div class="dropdown-header"><div class="user-name"><?php echo htmlspecialchars($userName); ?></div><div class="user-email"><?php echo htmlspecialchars($_SESSION['user_email']); ?></div></div><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> My Dashboard</a><?php if ($isAdmin): ?><a href="admin_dashboard.php"><i class="fas fa-user-shield"></i> Admin Panel</a><?php endif; ?><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></div></div>
                <?php else: ?>
                    <a href="login.html" class="nav-btn"><i class="fas fa-sign-in-alt"></i> <span>Login</span></a>
                    <a href="register.html" class="nav-btn"><i class="fas fa-user-plus"></i> <span>Register</span></a>
                    <a href="quiz.php" class="nav-btn"><i class="fas fa-question-circle"></i> <span>Quiz</span></a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Hero Section -->
    <div class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h1 class="cyber-title">NETWORK SECURITY <span class="neon-cyan">GUIDE</span></h1>
                    <p class="hero-subtitle">Comprehensive protection strategies for securing your network infrastructure</p>
                                     
                    <div class="hero-stats">
                        <div class="stat">
                            <div class="stat-number">95%</div>
                            <div class="stat-label">Breaches via Network</div>
                        </div>
                        <div class="stat">
                            <div class="stat-number">287 days</div>
                            <div class="stat-label">Avg. Detection Time</div>
                        </div>
                        <div class="stat">
                            <div class="stat-number">$4.45M</div>
                            <div class="stat-label">Avg. Breach Cost</div>
                        </div>
                    </div>
                </div>
                
                <div class="hero-visual">
                    <div class="hacker-silhouette">
                        <div class="monitor">
                            <div class="screen">
                                <div class="code-line"></div>
                                <div class="code-line"></div>
                                <div class="code-line"></div>
                                <div class="code-line"></div>
                                <div class="cursor"></div>
                            </div>
                        </div>
                        <div class="head"></div>
                        <div class="body"></div>
                        <div class="arm-left"></div>
                        <div class="arm-right"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <div class="knowledge-content">
            <!-- What is Network Security -->
            <div class="content-section">
                <h2 class="content-title"><i class="fas fa-network-wired"></i> What is Network Security?</h2>
                <p class="content-text">Network security involves implementing measures to protect the integrity, confidentiality, and accessibility of computer networks and data using both hardware and software technologies. It's a critical component of organizational cybersecurity strategy.</p>
                
                <div class="info-note">
                    <p><strong><i class="fas fa-info-circle"></i> Defense in Depth:</strong> Effective network security employs multiple layers of protection across the entire network infrastructure.</p>
                </div>
            </div>
            
            <!-- Essential Components -->
            <div class="content-section">
                <h2 class="content-title"><i class="fas fa-cogs"></i> Essential Network Security Components</h2>
                
                <h3 class="content-subtitle">1. Firewalls</h3>
                <ul class="content-list">
                    <li><strong>Packet-Filtering Firewalls:</strong> Examine packet headers and block or allow based on rules</li>
                    <li><strong>Stateful Inspection Firewalls:</strong> Track connection states and make decisions based on context</li>
                    <li><strong>Next-Generation Firewalls (NGFW):</strong> Include deep packet inspection, intrusion prevention, and application awareness</li>
                    <li><strong>Web Application Firewalls (WAF):</strong> Specifically protect web applications from attacks</li>
                </ul>
                
                <h3 class="content-subtitle">2. Intrusion Detection/Prevention Systems</h3>
                <ul class="content-list">
                    <li><strong>IDS (Intrusion Detection System):</strong> Monitors network traffic and alerts on suspicious activity</li>
                    <li><strong>IPS (Intrusion Prevention System):</strong> Actively blocks detected threats in real-time</li>
                    <li><strong>Network-based vs Host-based:</strong> NIDS monitors network traffic, HIDS monitors individual systems</li>
                    <li><strong>Signature-based vs Anomaly-based:</strong> Different detection methodologies</li>
                </ul>
                
                <h3 class="content-subtitle">3. Virtual Private Networks (VPNs)</h3>
                <ul class="content-list">
                    <li><strong>Site-to-Site VPN:</strong> Connects entire networks across locations</li>
                    <li><strong>Remote Access VPN:</strong> Secures connections for remote workers</li>
                    <li><strong>SSL/TLS VPN:</strong> Provides secure web-based access to internal resources</li>
                    <li><strong>IPsec VPN:</strong> Network layer security for all IP traffic</li>
                </ul>
            </div>
            
            <!-- Best Practices -->
            <div class="content-section">
                <h2 class="content-title"><i class="fas fa-shield-alt"></i> Network Security Best Practices</h2>
                <div class="success-note">
                    <h3><i class="fas fa-check-circle"></i> Essential Security Measures:</h3>
                    <ul class="content-list">
                        <li><strong>Network Segmentation:</strong> Divide network into smaller segments to limit breach impact</li>
                        <li><strong>Zero Trust Architecture:</strong> "Never trust, always verify" approach to network access</li>
                        <li><strong>Regular Vulnerability Assessments:</strong> Identify and remediate weaknesses</li>
                        <li><strong>Network Traffic Monitoring:</strong> Continuous analysis of network patterns</li>
                        <li><strong>Strong Access Control Policies:</strong> Least privilege principle implementation</li>
                        <li><strong>Regular Security Patching:</strong> Keep all network devices updated</li>
                        <li><strong>Network Device Hardening:</strong> Secure configuration of routers, switches, and firewalls</li>
                        <li><strong>Encryption Everywhere:</strong> Encrypt data in transit and at rest</li>
                    </ul>
                </div>
            </div>
            
            <!-- Common Attacks -->
            <div class="content-section">
                <h2 class="content-title"><i class="fas fa-exclamation-triangle"></i> Common Network Attacks & Protection</h2>
                
                <table class="network-table">
                    <tr>
                        <th>Attack Type</th>
                        <th>Description</th>
                        <th>Protection Strategies</th>
                    </tr>
                    <tr>
                        <td>DDoS Attacks</td>
                        <td>Overwhelm network resources with traffic</td>
                        <td>DDoS protection services, rate limiting, traffic filtering, CDN usage</td>
                    </tr>
                    <tr>
                        <td>Man-in-the-Middle</td>
                        <td>Intercept and alter communication between parties</td>
                        <td>End-to-end encryption, certificate validation, HTTPS enforcement</td>
                    </tr>
                    <tr>
                        <td>DNS Spoofing</td>
                        <td>Redirect users to malicious sites via DNS manipulation</td>
                        <td>DNSSEC implementation, secure DNS servers, DNS monitoring</td>
                    </tr>
                    <tr>
                        <td>Port Scanning</td>
                        <td>Discover open ports and vulnerable services</td>
                        <td>Firewall rules, port security, regular port audits, honeypots</td>
                    </tr>
                    <tr>
                        <td>ARP Spoofing</td>
                        <td>Manipulate ARP tables to redirect traffic</td>
                        <td>Static ARP entries, ARP monitoring, network segmentation</td>
                    </tr>
                    <tr>
                        <td>Wireless Attacks</td>
                        <td>Compromise wireless networks through various techniques</td>
                        <td>WPA3 encryption, MAC filtering, wireless intrusion detection</td>
                    </tr>
                </table>
            </div>
            
            <!-- Implementation Strategy -->
            <div class="content-section">
                <h2 class="content-title"><i class="fas fa-project-diagram"></i> Implementation Strategy</h2>
                
                <div class="implementation-box">
                    <h3><i class="fas fa-list-ol"></i> Step 1: Assessment & Planning</h3>
                    <ul class="content-list">
                        <li><strong>Conduct Network Security Audit:</strong> Evaluate current security posture</li>
                        <li><strong>Identify Critical Assets:</strong> Map data flows and critical infrastructure</li>
                        <li><strong>Risk Assessment:</strong> Identify threats and vulnerabilities</li>
                        <li><strong>Define Security Policies:</strong> Establish rules and procedures</li>
                        <li><strong>Compliance Requirements:</strong> Ensure adherence to regulations</li>
                    </ul>
                </div>
                
                <div class="implementation-box">
                    <h3><i class="fas fa-tools"></i> Step 2: Implementation</h3>
                    <ul class="content-list">
                        <li><strong>Perimeter Security:</strong> Deploy and configure firewalls</li>
                        <li><strong>Network Segmentation:</strong> Implement VLANs and subnetting</li>
                        <li><strong>Monitoring Systems:</strong> Set up IDS/IPS and SIEM</li>
                        <li><strong>Access Controls:</strong> Configure NAC and authentication systems</li>
                        <li><strong>VPN Setup:</strong> Implement secure remote access</li>
                    </ul>
                </div>
            </div>
            
            <!-- Tools & Technologies -->
            <div class="content-section">
                <h2 class="content-title"><i class="fas fa-toolbox"></i> Tools & Technologies</h2>
                
                <div class="tools-grid">
                    <div class="tool-card">
                        <div class="tool-icon">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h3>Network Monitoring</h3>
                        <p>Wireshark, Nagios, SolarWinds, PRTG</p>
                    </div>
                    
                    <div class="tool-card">
                        <div class="tool-icon">
                            <i class="fas fa-fire"></i>
                        </div>
                        <h3>Firewalls</h3>
                        <p>Palo Alto Networks, Fortinet, Cisco ASA, Check Point</p>
                    </div>
                    
                    <div class="tool-card">
                        <div class="tool-icon">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <h3>VPN Solutions</h3>
                        <p>OpenVPN, WireGuard, Cisco AnyConnect, FortiClient</p>
                    </div>
                    
                    <div class="tool-card">
                        <div class="tool-icon">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <h3>SIEM Systems</h3>
                        <p>Splunk, IBM QRadar, ArcSight, LogRhythm</p>
                    </div>
                    
                    <div class="tool-card">
                        <div class="tool-icon">
                            <i class="fas fa-radar"></i>
                        </div>
                        <h3>IDS/IPS</h3>
                        <p>Snort, Suricata, Darktrace, Cisco Firepower</p>
                    </div>
                    
                    <div class="tool-card">
                        <div class="tool-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3>Network Scanners</h3>
                        <p>Nmap, Nessus, OpenVAS, Qualys</p>
                    </div>
                </div>
            </div>
            
            <!-- Emerging Trends -->
            <div class="content-section">
                <h2 class="content-title"><i class="fas fa-rocket"></i> Emerging Trends</h2>
                <ul class="content-list">
                    <li><strong>Software-Defined Networking (SDN):</strong> Programmable network infrastructure</li>
                    <li><strong>Zero Trust Network Access (ZTNA):</strong> Identity-centric security model</li>
                    <li><strong>Secure Access Service Edge (SASE):</strong> Cloud-delivered security services</li>
                    <li><strong>AI-Powered Threat Detection:</strong> Machine learning for anomaly detection</li>
                    <li><strong>Cloud Network Security:</strong> Protecting cloud infrastructure and services</li>
                </ul>
            </div>
            
            <a href="index.php" class="back-home-btn">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo">
                    <div class="logo">
                        <span class="cyber-text">CYBER</span><span class="guard-text">GUARD</span>
                    </div>
                    <p class="footer-tagline">Advanced Cybersecurity Awareness Platform</p>
                </div>
                
                <div class="footer-links">
                    <div class="link-group">
                        <h4>PROTECTION</h4>
                        <a href="ransomware.html">Ransomware Guide</a>
                        <a href="phishing.html">Phishing Guide</a>
                    </div>
                    <div class="link-group">
                        <h4>LEARN</h4>
                        <a href="encryption.html">Encryption Tools</a>
                        <a href="network.html">Security Guides</a>
                    </div>
                    <div class="link-group">
                        <h4>COMMUNITY</h4>
                        <a href="contact.html"> Contact Us</a>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <div class="copyright">
                    <p><i class="far fa-copyright"></i> 2024 <span class="neon-cyan">CYBERSECURITY</span> AWARENESS PLATFORM. ALL RIGHTS SECURED.</p>
                </div>
                
                <div class="security-badge">
                    <i class="fas fa-shield-check"></i>
                    <span>ENCRYPTED CONNECTION</span>
                    <div class="secure-pulse"></div>
                </div>
            </div>
        </div>
    </div>
    <script>function toggleDropdown(){document.getElementById("userDropdown").classList.toggle("show")}window.onclick=function(e){if(!e.target.matches('.user-avatar')){var d=document.getElementsByClassName("dropdown-content");for(var i=0;i<d.length;i++){var o=d[i];if(o.classList.contains('show')){o.classList.remove('show')}}}}</script>
</body>
</html>
