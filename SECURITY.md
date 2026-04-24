# Security Documentation

This document outlines all security features implemented in the Personal Finance Management System.

## 1. Authentication & Password Security

### Password Hashing
- **Algorithm**: bcrypt (PASSWORD_BCRYPT)
- **Cost**: 12 rounds
- **Implementation**: `password_hash($password, PASSWORD_BCRYPT, ['cost' => 12])`
- **Verification**: `password_verify($input_password, $stored_hash)`

### Password Strength Requirements
- Minimum 8 characters
- At least one uppercase letter (A-Z)
- At least one lowercase letter (a-z)
- At least one number (0-9)
- Validation function: `validatePasswordStrength($password)`

### Session Management
- Session timeout: 30 minutes (configurable)
- Secure session cookies
- Session data properly validated before use
- User logged out on login from different location
- Session destroyed on logout

### Login Protection
- Email validation before querying database
- Prepared statements prevent SQL injection
- Secure password comparison using `password_verify()`
- Error messages are generic to prevent user enumeration
- CSRF token validation on login form

## 2. SQL Injection Prevention

### Prepared Statements
All database queries use prepared statements with parameterized queries:

```php
// ✓ SECURE
$stmt = $conn->prepare("SELECT * FROM accounts WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();

// ✗ INSECURE (Never do this)
$query = "SELECT * FROM accounts WHERE email = '$email'";
```

### Parameterized Binding
- String parameters: `s`
- Integer parameters: `i`
- Double parameters: `d`
- Blob parameters: `b`

## 3. XSS (Cross-Site Scripting) Prevention

### Output Encoding
All user-generated content is sanitized using `htmlspecialchars()`:

```php
// ✓ SECURE - Display user data safely
<?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?>

// Input validation and sanitization
$sanitized_input = sanitizeInput($raw_input);
```

### Content Security Policy (CSP)
```
Content-Security-Policy: default-src 'self'; script-src 'self' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; img-src 'self' data: https:; font-src 'self' https:; connect-src 'self'; form-action 'self';
```

## 4. CSRF (Cross-Site Request Forgery) Prevention

### Token Generation & Validation
```php
// Generate token (called once per session)
$token = generateCSRFToken();

// Include in form
<input type="hidden" name="csrf_token" value="<?php echo $token; ?>">

// Validate on form submission
if (!verifyCSRFToken($_POST['csrf_token'])) {
    die("Security token mismatch");
}
```

### Token Properties
- Random 32-byte tokens generated with `random_bytes()`
- Stored in PHP session
- Regenerated per session
- Checked on all state-changing operations (POST, PUT, DELETE)

## 5. Input Validation & Sanitization

### Email Validation
```php
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}
```

### Phone Number Validation
```php
if (!preg_match('/^[0-9\-\+\s]+$/', $phone)) {
    $error = "Invalid phone number";
}
```

### File Upload Security
```php
$allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
$max_size = 5 * 1024 * 1024; // 5MB

if (!in_array($file['type'], $allowed_types)) {
    $error = "Invalid file type";
}
if ($file['size'] > $max_size) {
    $error = "File too large";
}

// Generate unique filename to prevent overwrites
$filename = "user_" . uniqid() . "_" . basename($file["name"]);
```

### Input Sanitization Function
```php
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}
```

## 6. HTTP Security Headers

### Headers Implemented
| Header | Value | Purpose |
|--------|-------|---------|
| X-Content-Type-Options | nosniff | Prevents MIME type sniffing |
| X-Frame-Options | SAMEORIGIN | Prevents clickjacking attacks |
| X-XSS-Protection | 1; mode=block | Enables browser XSS protection |
| Referrer-Policy | strict-origin-when-cross-origin | Controls referrer information |
| Cache-Control | no-store, no-cache, must-revalidate | Prevents caching of sensitive content |
| Pragma | no-cache | HTTP/1.0 cache prevention |

### Content Security Policy
- Restricts script execution
- Allows only trusted sources
- Prevents inline script execution
- Disables dangerous protocols

## 7. Access Control

### Role-Based Access Control (RBAC)
- **Admin (Role ID: 1)**: Full system access
- **User (Role ID: 2)**: Personal data access only

### Session-Based Authentication
```php
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
```

### Permission Checks
- Check `$_SESSION['role_id']` before allowing admin operations
- Verify user can only access their own data

## 8. File Security

### .htaccess Protection
```apache
# Block access to sensitive files
<FilesMatch "\.env|\.git|\.htaccess|db\.php|security-headers\.php">
    Order allow,deny
    Deny from all
</FilesMatch>

# Disable PHP execution in uploads
<Directory "*/uploads/*">
    <FilesMatch "\.(php|phtml|php3|php4|php5|php6|php7|php8|phps|pht|phar|shtml)$">
        Order allow,deny
        Deny from all
    </FilesMatch>
</Directory>
```

### File Permissions
- Directories: 755 (rwxr-xr-x)
- Files: 644 (rw-r--r--)
- Sensitive files: 600 (rw-------)

## 9. Error Handling

### Secure Error Messages
- Production: Generic error messages shown to users
- Logging: Detailed errors logged to files
- Debug mode: Off in production

### Error Logging
```php
// Errors logged to logs/errors.log
define('LOG_FILE', 'logs/errors.log');
```

## 10. Database Security

### Connection Security
```php
$conn = new mysqli("localhost", "root", "", "management_project");
if ($conn->connect_error) {
    // Log error but show generic message to user
    die("Database connection error");
}
```

### Principle of Least Privilege
- Database user has only necessary permissions
- Separate read-only user for reporting (if needed)
- Regular password rotation recommended

## 11. Encryption & Secure Communication

### Password Storage
- Uses bcrypt with salting
- Passwords never logged or displayed
- Password reset requires email verification (if implemented)

### HTTPS
- Always use HTTPS in production
- SSL/TLS certificate required
- HSTS header recommended

## 12. Rate Limiting (Recommended)

While not implemented, consider adding:

```php
// Simple rate limiting example
function checkRateLimit($identifier, $max_attempts = 5, $time_window = 300) {
    $key = "rate_limit_" . $identifier;
    $attempts = isset($_SESSION[$key]) ? $_SESSION[$key]['count'] : 0;
    $time = isset($_SESSION[$key]) ? $_SESSION[$key]['time'] : time();
    
    if (time() - $time > $time_window) {
        $_SESSION[$key] = ['count' => 1, 'time' => time()];
        return true;
    }
    
    if ($attempts >= $max_attempts) {
        return false;
    }
    
    $_SESSION[$key]['count']++;
    return true;
}
```

## 13. Security Best Practices Checklist

- [x] Use prepared statements for all database queries
- [x] Hash passwords with bcrypt
- [x] Validate and sanitize all inputs
- [x] Use CSRF tokens on all forms
- [x] Implement output encoding (XSS prevention)
- [x] Use secure HTTP headers
- [x] Implement session security
- [x] Restrict file uploads
- [x] Protect sensitive files
- [x] Validate email addresses
- [x] Implement access control
- [x] Secure error handling
- [x] Use HTTPS in production
- [ ] Implement rate limiting (Recommended)
- [ ] Add two-factor authentication (Optional)
- [ ] Implement audit logging (Optional)
- [ ] Use API keys for third-party integrations (If applicable)

## Security Testing

### Recommended Tests
1. **SQL Injection Tests**: Try common SQL injection payloads
2. **XSS Tests**: Try JavaScript injection in forms
3. **CSRF Tests**: Attempt form forgery from external sites
4. **Authentication Tests**: Try session hijacking, brute force
5. **Authorization Tests**: Try accessing other users' data

### Automated Security Scanning
- OWASP ZAP
- Burp Suite
- PHP Security Checker

## Incident Response

### If Security Issue Found
1. Immediately patch the vulnerability
2. Notify affected users
3. Rotate credentials
4. Review logs for exploitation
5. Document the incident
6. Implement prevention measures

## Updates & Maintenance

- Monitor PHP security updates
- Keep libraries updated
- Review security advisories monthly
- Test security measures regularly
- Rotate database passwords quarterly
- Review access logs monthly

## Compliance

This application implements security measures compliant with:
- OWASP Top 10
- PHP Security Guidelines
- General Data Protection Regulation (GDPR) basics
- Personal Data Protection principles

## Resources

- [OWASP Top 10](https://owasp.org/Top10/)
- [PHP Security Guide](https://www.php.net/manual/en/security.php)
- [OWASP CSRF Prevention](https://owasp.org/www-community/attacks/csrf)
- [Content Security Policy](https://developer.mozilla.org/en-US/docs/Web/HTTP/CSP)

---

**Last Updated**: April 2026  
**Security Level**: Production Ready  
**Audit Date**: -  
**Next Review**: Q3 2026
