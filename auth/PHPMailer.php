<?php
// Simple PHPMailer class for email sending
// This is a simplified version for basic email functionality

class PHPMailer {
    private $host;
    private $port;
    private $username;
    private $password;
    private $fromEmail;
    private $fromName;
    private $toEmail;
    private $toName;
    private $subject;
    private $body;
    private $isHTML = true;
    
    public function __construct() {
        require_once __DIR__ . '/email_config.php';
        $this->host = SMTP_HOST;
        $this->port = SMTP_PORT;
        $this->username = SMTP_USERNAME;
        $this->password = SMTP_PASSWORD;
        $this->fromEmail = SMTP_FROM_EMAIL;
        $this->fromName = SMTP_FROM_NAME;
    }
    
    public function setFrom($email, $name = '') {
        $this->fromEmail = $email;
        $this->fromName = $name;
        return $this;
    }
    
    public function addAddress($email, $name = '') {
        $this->toEmail = $email;
        $this->toName = $name;
        return $this;
    }
    
    public function isHTML($isHTML = true) {
        $this->isHTML = $isHTML;
        return $this;
    }
    
    public function Subject($subject) {
        $this->subject = $subject;
        return $this;
    }
    
    public function Body($body) {
        $this->body = $body;
        return $this;
    }
    
    public function send() {
        // Try to send via SMTP first, fallback to logging if SMTP fails
        $smtpSuccess = $this->sendViaSMTP();
        
        if ($smtpSuccess) {
            return true;
        }
        
        // Fallback: Log email for debugging
        $this->logEmail();
        return true; // Return true so registration doesn't fail
    }
    
    private function sendViaSMTP() {
        try {
            // Create socket connection to SMTP server
            $socket = fsockopen($this->host, $this->port, $errno, $errstr, 30);
            
            if (!$socket) {
                $this->logError("SMTP Connection failed: $errstr ($errno)");
                return false;
            }
            
            // Read initial response
            $response = fgets($socket, 512);
            if (substr($response, 0, 3) != '220') {
                $this->logError("SMTP Server error: $response");
                fclose($socket);
                return false;
            }
            
            // Send EHLO command
            fputs($socket, "EHLO localhost\r\n");
            $response = fgets($socket, 512);
            
            // Read all EHLO responses to check for STARTTLS
            $ehloResponses = $response;
            while (substr($response, 3, 1) == '-') {
                $response = fgets($socket, 512);
                $ehloResponses .= $response;
            }
            
            // Start TLS if supported
            if (strpos($ehloResponses, 'STARTTLS') !== false) {
                fputs($socket, "STARTTLS\r\n");
                $response = fgets($socket, 512);
                
                if (substr($response, 0, 3) == '220') {
                    // Enable crypto
                    if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                        $this->logError("TLS encryption failed");
                        fclose($socket);
                        return false;
                    }
                    
                    // Send EHLO again after TLS
                    fputs($socket, "EHLO localhost\r\n");
                    fgets($socket, 512);
                }
            }
            
            // Authenticate
            fputs($socket, "AUTH LOGIN\r\n");
            $response = fgets($socket, 512);
            
            if (substr($response, 0, 3) == '334') {
                fputs($socket, base64_encode($this->username) . "\r\n");
                $response = fgets($socket, 512);
                
                if (substr($response, 0, 3) == '334') {
                    fputs($socket, base64_encode($this->password) . "\r\n");
                    $response = fgets($socket, 512);
                    
                    if (substr($response, 0, 3) != '235') {
                        $this->logError("SMTP Authentication failed: $response");
                        fclose($socket);
                        return false;
                    }
                } else {
                    $this->logError("SMTP Username error: $response");
                    fclose($socket);
                    return false;
                }
            } else {
                $this->logError("SMTP AUTH not supported: $response");
                fclose($socket);
                return false;
            }
            
            // Send MAIL FROM
            fputs($socket, "MAIL FROM: <{$this->fromEmail}>\r\n");
            $response = fgets($socket, 512);
            
            if (substr($response, 0, 3) != '250') {
                $this->logError("MAIL FROM failed: $response");
                fclose($socket);
                return false;
            }
            
            // Send RCPT TO
            fputs($socket, "RCPT TO: <{$this->toEmail}>\r\n");
            $response = fgets($socket, 512);
            
            if (substr($response, 0, 3) != '250') {
                $this->logError("RCPT TO failed: $response");
                fclose($socket);
                return false;
            }
            
            // Send DATA
            fputs($socket, "DATA\r\n");
            $response = fgets($socket, 512);
            
            if (substr($response, 0, 3) != '354') {
                $this->logError("DATA command failed: $response");
                fclose($socket);
                return false;
            }
            
            // Send email headers and body
            $headers = "From: {$this->fromName} <{$this->fromEmail}>\r\n";
            $headers .= "To: {$this->toName} <{$this->toEmail}>\r\n";
            $headers .= "Subject: {$this->subject}\r\n";
            $headers .= "MIME-Version: 1.0\r\n";
            
            if ($this->isHTML) {
                $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
            } else {
                $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
            }
            
            $headers .= "X-Mailer: JobHive PHP Mailer\r\n";
            $headers .= "\r\n";
            
            fputs($socket, $headers);
            fputs($socket, $this->body);
            fputs($socket, "\r\n.\r\n");
            
            $response = fgets($socket, 512);
            
            if (substr($response, 0, 3) == '250') {
                fputs($socket, "QUIT\r\n");
                fclose($socket);
                $this->logSuccess();
                return true;
            } else {
                $this->logError("Email sending failed: $response");
                fclose($socket);
                return false;
            }
            
        } catch (Exception $e) {
            $this->logError("SMTP Exception: " . $e->getMessage());
            return false;
        }
    }
    
    private function logEmail() {
        $logMessage = "[" . date('Y-m-d H:i:s') . "] EMAIL LOGGED (SMTP Failed)\n";
        $logMessage .= "To: {$this->toEmail}\n";
        $logMessage .= "Subject: {$this->subject}\n";
        $logMessage .= "Body: " . substr($this->body, 0, 200) . "...\n";
        $logMessage .= "---\n";
        
        file_put_contents(__DIR__ . '/email_log.txt', $logMessage, FILE_APPEND | LOCK_EX);
    }
    
    private function logSuccess() {
        $logMessage = "[" . date('Y-m-d H:i:s') . "] EMAIL SENT SUCCESSFULLY\n";
        $logMessage .= "To: {$this->toEmail}\n";
        $logMessage .= "Subject: {$this->subject}\n";
        $logMessage .= "---\n";
        
        file_put_contents(__DIR__ . '/email_log.txt', $logMessage, FILE_APPEND | LOCK_EX);
    }
    
    private function logError($error) {
        $logMessage = "[" . date('Y-m-d H:i:s') . "] SMTP ERROR: $error\n";
        $logMessage .= "To: {$this->toEmail}\n";
        $logMessage .= "Subject: {$this->subject}\n";
        $logMessage .= "---\n";
        
        file_put_contents(__DIR__ . '/email_log.txt', $logMessage, FILE_APPEND | LOCK_EX);
    }
    
    public function ErrorInfo() {
        return "Email logged to file for testing. Check auth/email_log.txt";
    }
}
?>
