# Contributing Guidelines

Thank you for interest in contributing to the Personal Finance Management System! This document provides guidelines for contributing to the project.

## Code of Conduct

- Be respectful to all contributors
- Provide constructive feedback
- Help others succeed
- Report issues professionally

## How to Contribute

### 1. Fork the Repository
```bash
# Click "Fork" button on GitHub
# Clone your fork
git clone https://github.com/YOUR_USERNAME/p1.git
cd p1
```

### 2. Create a Branch
```bash
# Create feature branch
git checkout -b feature/your-feature-name

# Or bug fix branch
git checkout -b bugfix/issue-description
```

### 3. Make Changes
- Follow the code style guidelines below
- Write clear, descriptive commit messages
- Test thoroughly before submitting

### 4. Commit & Push
```bash
# Add changes
git add .

# Commit with descriptive message
git commit -m "Add: feature description" -m "Detailed explanation if needed"

# Push to your fork
git push origin feature/your-feature-name
```

### 5. Create Pull Request
- Go to GitHub repository
- Click "New Pull Request"
- Select your branch
- Write clear description
- Submit PR

## Code Style Guidelines

### PHP Code
```php
<?php
// Use <?php and ?> tags
// Add docblocks for functions
/**
 * Function description
 * @param type $param Parameter description
 * @return type Return value description
 */
function myFunction($param) {
    // Use 4 spaces for indentation
    if ($param) {
        // Code here
    }
}

// Use meaningful variable names
$user_email = "user@example.com";  // ✓ Good
$ue = "user@example.com";          // ✗ Bad

// Spaces around operators
$result = $a + $b;  // ✓ Good
$result=$a+$b;      // ✗ Bad
?>
```

### HTML/Template
```html
<!-- Use semantic HTML5 tags -->
<section class="main-content">
    <article>
        <h2>Title</h2>
        <p>Content here</p>
    </article>
</section>

<!-- Use proper indentation -->
<!-- One tag per line for readability -->
```

### CSS
```css
/* Use lowercase for class names */
.main-container { }  /* ✓ Good */
.MainContainer { }   /* ✗ Bad */

/* Group related properties */
.card {
    /* Layout */
    display: flex;
    flex-direction: column;

    /* Spacing */
    padding: 20px;
    margin: 10px;

    /* Visual */
    background-color: #fff;
    border-radius: 5px;
}
```

## Naming Conventions

### Files
```
login.php              # Lowercase with underscores
user_dashboard.php     # Clear purpose
security-headers.php   # Hyphens for helper files
```

### Variables
```php
$user_id           // Lowercase with underscores
$isAdmin           // Boolean prefixed with "is"
$user_data         // Descriptive names
$_SESSION['key']   // Uppercase for superglobals
define('APP_NAME') // Constants in uppercase
```

### Classes (if adding)
```php
class UserManager { }     // PascalCase
class DatabaseConnection { } // PascalCase
```

## Testing Requirements

Before submitting PR, test the following:

### Security Tests
- [ ] No SQL injection vulnerabilities
- [ ] No XSS vulnerabilities
- [ ] CSRF tokens present
- [ ] Passwords hashed properly
- [ ] Session validation working

### Functionality Tests
- [ ] Feature works as described
- [ ] No console errors
- [ ] No PHP errors
- [ ] Database queries execute correctly
- [ ] File uploads work (if applicable)

### Compatibility Tests
- [ ] Works in Chrome/Firefox/Safari
- [ ] Mobile responsive (if UI change)
- [ ] PHP 8.1+ compatible
- [ ] MySQL 5.7+ compatible

### Performance Tests
- [ ] No N+1 database queries
- [ ] Page load time acceptable
- [ ] No memory leaks

## Commit Message Guidelines

### Format
```
Type: Brief description (50 chars max)

Detailed explanation (wrap at 72 chars)
- Bullet point 1
- Bullet point 2

Fixes #123
```

### Types
- `Add:` New feature
- `Fix:` Bug fix
- `Docs:` Documentation update
- `Style:` Code style changes
- `Refactor:` Code restructuring
- `Security:` Security improvement
- `Performance:` Performance improvement
- `Test:` Test addition/modification

### Examples
```
Add: CSRF token validation for form submission

Implements token generation and validation on all POST requests
to prevent cross-site request forgery attacks. Tokens stored
in session and validated before processing forms.

Fixes #45
```

## Documentation Standards

### Code Comments
```php
// Use single-line comments for brief explanations
$user_id = $_SESSION['user_id']; // Current logged-in user

/**
 * Multi-line comments for complex logic
 * 
 * Explanation of what this does
 * and why it's necessary
 */
if ($is_admin) {
    // Admin-specific code
}
```

### Function Documentation
```php
/**
 * Validates user email format
 * 
 * @param string $email Email address to validate
 * @return bool True if email is valid, false otherwise
 * @example validateEmail('user@example.com') returns true
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}
```

## Creating Issues

### Before Creating Issue
- [ ] Check existing issues for duplicates
- [ ] Verify you're using latest version
- [ ] Test with different browser/environment

### Issue Template
```
## Description
Clear description of the issue

## Steps to Reproduce
1. Step one
2. Step two
3. Step three

## Expected Behavior
What should happen

## Actual Behavior
What actually happens

## Environment
- Browser: Chrome 120
- OS: Windows 11
- PHP Version: 8.2
- Database: MySQL 5.7
```

## Pull Request Process

### Before Submitting
1. Update documentation if needed
2. Add tests for new functionality
3. Verify all tests pass
4. Check for code style issues
5. Update CHANGELOG if applicable

### PR Description Template
```
## Description
What changes does this PR make?

## Related Issue
Fixes #123

## Type of Change
- [ ] New feature
- [ ] Bug fix
- [ ] Breaking change
- [ ] Documentation update

## Testing Done
- Tested login flow
- Verified password hashing
- Checked database queries

## Checklist
- [ ] Code follows style guidelines
- [ ] Self-reviewed changes
- [ ] Comments added for clarity
- [ ] No new warnings generated
- [ ] Tests added/updated
- [ ] Documentation updated
```

## Reporting Security Issues

**Do NOT create public issues for security vulnerabilities**

Instead:
1. Email security details to project maintainer
2. Include description and reproduction steps
3. Allow time for patch before disclosure
4. Reference CVE if applicable

## Areas for Contribution

### Easy (Good for Beginners)
- [ ] Improve documentation
- [ ] Fix typos
- [ ] Add comments to code
- [ ] Improve error messages

### Medium (Intermediate)
- [ ] Add new validation rules
- [ ] Create utility functions
- [ ] Improve UI/UX
- [ ] Write tests

### Advanced (Expert Level)
- [ ] Add two-factor authentication
- [ ] Implement caching system
- [ ] Optimize database queries
- [ ] Add API endpoints
- [ ] Implement audit logging

## Development Setup

### Local Setup
```bash
# Clone repository
git clone https://github.com/YOUR_USERNAME/p1.git
cd p1

# Create local environment
cp config.example.php config.php

# Update database credentials
# Import database schema
mysql < database-schema.sql

# Start development server
php -S localhost:8000
```

### Running Tests
```bash
# If tests exist
phpunit tests/

# Manual testing
# Visit http://localhost:8000/test_connection.php
```

## Getting Help

- **Documentation**: See README.md and SECURITY.md
- **Issues**: Check existing GitHub issues
- **Discussions**: Use GitHub Discussions for general questions
- **Email**: Contact maintainers

## Recognition

Contributors will be recognized in:
- CONTRIBUTORS.md file
- GitHub contributors page
- Release notes

## License

By contributing, you agree that your contributions will be licensed under the same license as the project (MIT License).

## Questions?

Create an issue with the `question` label or contact the maintainers.

---

Thank you for contributing! 🎉
