<?php
class VulnerabilityScanner {
    private $target;
    private $scan_type;
    private $results = [];
    private $start_time;
    
    public function __construct($target, $scan_type = 'quick') {
        $this->target = $target;
        $this->scan_type = $scan_type;
        $this->start_time = microtime(true);
    }
    
    public function scan() {
        // Determine if target is URL or local path
        if ($this->isUrl($this->target)) {
            $this->scanWebsite();
        } else {
            $this->scanFileSystem();
        }
        
        return $this->results;
    }
    
    public function getSummary() {
        $summary = [
            'total' => count($this->results),
            'high' => 0,
            'medium' => 0,
            'low' => 0,
            'info' => 0,
            'time' => round(microtime(true) - $this->start_time, 2)
        ];
        
        foreach ($this->results as $result) {
            $severity = strtolower($result['severity']);
            if (isset($summary[$severity])) {
                $summary[$severity]++;
            }
        }
        
        return $summary;
    }
    
    private function isUrl($target) {
        return filter_var($target, FILTER_VALIDATE_URL) !== false;
    }
    
    private function scanWebsite() {
        // Check if website is accessible
        $this->checkWebsiteAccessibility();
        
        // Check security headers
        $this->checkSecurityHeaders();
        
        // Check for common sensitive files
        $this->checkCommonWebFiles();
        
        // Check SSL/TLS if HTTPS
        if (strpos($this->target, 'https://') === 0) {
            $this->checkSSL();
        }
        
        // Deep scan additional checks
        if ($this->scan_type === 'deep') {
            $this->checkOpenPorts();
            $this->checkDirectoryListing();
            $this->checkXSSVulnerability();
        }
    }
    
    private function scanFileSystem() {
        // Check if path exists
        if (!file_exists($this->target)) {
            $this->addResult(
                'Path Not Found',
                'HIGH',
                'The specified path does not exist on the server',
                $this->target,
                'Verify the path is correct and accessible'
            );
            return;
        }
        
        // Check permissions
        $this->checkFilePermissions();
        
        // Check for sensitive files
        $this->checkSensitiveFiles();
        
        // Check for exposed configuration
        $this->checkConfigFiles();
        
        // Deep scan additional checks
        if ($this->scan_type === 'deep') {
            $this->checkForBackupFiles();
            $this->checkForExecutableFiles();
            $this->scanDirectoryRecursive($this->target);
        }
    }
    
    private function checkWebsiteAccessibility() {
        $headers = @get_headers($this->target);
        if (!$headers) {
            $this->addResult(
                'Website Inaccessible',
                'HIGH',
                'Unable to connect to the specified URL',
                $this->target,
                'Check if the website is online and accessible'
            );
            return;
        }
        
        $status = $headers[0];
        if (strpos($status, '200') === false) {
            $this->addResult(
                'Non-200 Response',
                'MEDIUM',
                "Website returns: $status",
                $this->target,
                'Ensure the website is properly configured'
            );
        }
    }
    
    private function checkSecurityHeaders() {
        $context = stream_context_create(['http' => ['ignore_errors' => true]]);
        $headers = @get_headers($this->target, 1, $context);
        
        if (!$headers) return;
        
        $security_headers = [
            'X-Frame-Options' => [
                'missing' => 'Missing X-Frame-Options header - vulnerable to clickjacking',
                'severity' => 'MEDIUM'
            ],
            'X-Content-Type-Options' => [
                'missing' => 'Missing X-Content-Type-Options header',
                'severity' => 'LOW'
            ],
            'Strict-Transport-Security' => [
                'missing' => 'Missing HSTS header - SSL/TLS attacks possible',
                'severity' => 'MEDIUM'
            ],
            'Content-Security-Policy' => [
                'missing' => 'Missing Content-Security-Policy header - XSS risks',
                'severity' => 'MEDIUM'
            ],
            'X-XSS-Protection' => [
                'missing' => 'Missing X-XSS-Protection header',
                'severity' => 'LOW'
            ]
        ];
        
        foreach ($security_headers as $header => $info) {
            if (!isset($headers[$header])) {
                $this->addResult(
                    "Missing Security Header: $header",
                    $info['severity'],
                    $info['missing'],
                    $this->target,
                    "Add the $header header to your server configuration"
                );
            }
        }
    }
    
    private function checkCommonWebFiles() {
        $sensitive_files = [
            '/.env' => 'Environment configuration file exposed',
            '/config.php' => 'Configuration file exposed',
            '/wp-config.php' => 'WordPress configuration exposed',
            '/.git/config' => 'Git repository exposed',
            '/.htaccess' => 'Apache configuration exposed',
            '/phpinfo.php' => 'PHP information page exposed',
            '/admin/' => 'Admin directory exposed',
            '/backup.zip' => 'Backup file exposed',
            '/database.sql' => 'Database backup exposed'
        ];
        
        foreach ($sensitive_files as $file => $description) {
            $url = rtrim($this->target, '/') . $file;
            $headers = @get_headers($url);
            
            if ($headers && strpos($headers[0], '200') !== false) {
                $this->addResult(
                    'Sensitive File Exposed',
                    'HIGH',
                    "$description at $file",
                    $url,
                    'Remove or protect this file with authentication'
                );
            }
        }
    }
    
    private function checkSSL() {
        $host = parse_url($this->target, PHP_URL_HOST);
        $ctx = stream_context_create(['ssl' => ['capture_peer_cert' => true]]);
        $client = @stream_socket_client("ssl://$host:443", $errno, $errstr, 30, STREAM_CLIENT_CONNECT, $ctx);
        
        if (!$client) {
            $this->addResult(
                'SSL Connection Failed',
                'HIGH',
                "Unable to establish SSL connection: $errstr",
                $this->target,
                'Check SSL certificate configuration'
            );
            return;
        }
        
        $params = stream_context_get_params($client);
        $cert = openssl_x509_parse($params['options']['ssl']['peer_certificate']);
        
        // Check certificate expiration
        $validTo = $cert['validTo_time_t'];
        $daysLeft = floor(($validTo - time()) / 86400);
        
        if ($daysLeft < 30) {
            $this->addResult(
                'SSL Certificate Expiring Soon',
                'MEDIUM',
                "SSL certificate expires in $daysLeft days",
                $this->target,
                'Renew SSL certificate before expiration'
            );
        }
        
        fclose($client);
    }
    
    private function checkOpenPorts() {
        $host = parse_url($this->target, PHP_URL_HOST) ?: $this->target;
        $common_ports = [21, 22, 80, 443, 3306, 5432, 8080, 8443];
        
        foreach ($common_ports as $port) {
            $connection = @fsockopen($host, $port, $errno, $errstr, 2);
            if (is_resource($connection)) {
                $service = $this->getPortService($port);
                $this->addResult(
                    'Open Port Detected',
                    'MEDIUM',
                    "Port $port ($service) is open",
                    "$host:$port",
                    'Close unnecessary ports or restrict access with firewall'
                );
                fclose($connection);
            }
        }
    }
    
    private function getPortService($port) {
        $services = [
            21 => 'FTP',
            22 => 'SSH',
            80 => 'HTTP',
            443 => 'HTTPS',
            3306 => 'MySQL',
            5432 => 'PostgreSQL',
            8080 => 'HTTP-Alt',
            8443 => 'HTTPS-Alt'
        ];
        
        return $services[$port] ?? 'Unknown';
    }
    
    private function checkDirectoryListing() {
        $test_dir = rtrim($this->target, '/') . '/random_nonexistent_directory_12345/';
        $headers = @get_headers($test_dir);
        
        if ($headers && strpos($headers[0], '403') === false && strpos($headers[0], '404') === false) {
            $this->addResult(
                'Directory Listing Possible',
                'MEDIUM',
                'Server may allow directory listing',
                $this->target,
                'Disable directory listing in server configuration'
            );
        }
    }
    
    private function checkXSSVulnerability() {
        $test_param = "?test=<script>alert('XSS')</script>";
        $url = $this->target . $test_param;
        
        $context = stream_context_create(['http' => ['ignore_errors' => true]]);
        $content = @file_get_contents($url, false, $context);
        
        if ($content && strpos($content, '<script>alert') !== false) {
            $this->addResult(
                'Potential XSS Vulnerability',
                'HIGH',
                'Input appears to be reflected without sanitization',
                $url,
                'Implement proper input validation and output encoding'
            );
        }
    }
    
    private function checkFilePermissions() {
        if (!is_dir($this->target) && !is_file($this->target)) return;
        
        $perms = fileperms($this->target);
        if ($perms !== false) {
            $perms_string = substr(sprintf('%o', $perms), -4);
            
            if (substr($perms_string, -1) == '7' || substr($perms_string, -1) == '6') {
                $this->addResult(
                    'Dangerous File Permissions',
                    'HIGH',
                    "Path has permissions $perms_string - world writable",
                    $this->target,
                    'Set permissions to 755 for directories, 644 for files'
                );
            }
        }
    }
    
    private function checkSensitiveFiles() {
        if (!is_dir($this->target)) return;
        
        $sensitive_patterns = [
            '/password.*\.txt$/i',
            '/\.env$/',
            '/config\.php$/',
            '/database\.sql$/',
            '/backup.*\.zip$/',
            '/\.htaccess$/',
            '/wp-config\.php$/'
        ];
        
        $files = scandir($this->target);
        foreach ($files as $file) {
            if ($file == '.' || $file == '..') continue;
            
            $full_path = $this->target . '/' . $file;
            if (is_file($full_path)) {
                foreach ($sensitive_patterns as $pattern) {
                    if (preg_match($pattern, $file)) {
                        $this->addResult(
                            'Sensitive File Found',
                            'HIGH',
                            "Sensitive file detected: $file",
                            $full_path,
                            'Remove or secure this file'
                        );
                        break;
                    }
                }
            }
        }
    }
    
    private function checkConfigFiles() {
        if (!is_dir($this->target)) return;
        
        $config_files = glob($this->target . '/*.{ini,conf,cfg,config}', GLOB_BRACE);
        foreach ($config_files as $file) {
            if (is_readable($file)) {
                $this->addResult(
                    'Configuration File Exposed',
                    'MEDIUM',
                    "Configuration file is readable: " . basename($file),
                    $file,
                    'Restrict access to configuration files'
                );
            }
        }
    }
    
    private function checkForBackupFiles() {
        if (!is_dir($this->target)) return;
        
        $backup_patterns = ['*.bak', '*.backup', '*.old', '*.swp', '*~'];
        foreach ($backup_patterns as $pattern) {
            $backups = glob($this->target . '/' . $pattern);
            foreach ($backups as $backup) {
                $this->addResult(
                    'Backup File Found',
                    'MEDIUM',
                    "Backup file may expose sensitive data: " . basename($backup),
                    $backup,
                    'Remove backup files from production'
                );
            }
        }
    }
    
    private function checkForExecutableFiles() {
        if (!is_dir($this->target)) return;
        
        $files = scandir($this->target);
        foreach ($files as $file) {
            if ($file == '.' || $file == '..') continue;
            
            $full_path = $this->target . '/' . $file;
            if (is_file($full_path) && is_executable($full_path)) {
                $ext = pathinfo($file, PATHINFO_EXTENSION);
                if (!in_array($ext, ['php', 'html', 'js', 'css'])) {
                    $this->addResult(
                        'Executable File Found',
                        'LOW',
                        "Executable file detected: $file",
                        $full_path,
                        'Ensure executable files are necessary and secure'
                    );
                }
            }
        }
    }
    
    private function scanDirectoryRecursive($dir, $depth = 0) {
        if ($depth > 3) return; // Limit recursion depth
        
        if (!is_dir($dir)) return;
        
        $items = scandir($dir);
        foreach ($items as $item) {
            if ($item == '.' || $item == '..') continue;
            
            $path = $dir . '/' . $item;
            if (is_dir($path)) {
                // Check for world-writable directories
                if (is_writable($path)) {
                    $this->addResult(
                        'Writable Directory',
                        'MEDIUM',
                        "Directory is writable: $item",
                        $path,
                        'Restrict write permissions on directories'
                    );
                }
                
                $this->scanDirectoryRecursive($path, $depth + 1);
            }
        }
    }
    
    private function addResult($name, $severity, $description, $path = null, $recommendation = null) {
        $this->results[] = [
            'name' => $name,
            'severity' => $severity,
            'description' => $description,
            'path' => $path ?: $this->target,
            'recommendation' => $recommendation,
            'timestamp' => date('Y-m-d H:i:s')
        ];
    }
}
?>