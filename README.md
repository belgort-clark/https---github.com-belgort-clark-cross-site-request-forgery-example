# CSRF Protected Contact Form

A demonstration project showcasing Cross-Site Request Forgery (CSRF) protection implementation in PHP with a modern Bootstrap 5.3 interface.

## Overview

This project implements a secure contact form with CSRF token validation, form validation, sticky form fields, and a clean, accessible user interface. It serves as an educational example for understanding CSRF attacks and how to prevent them.

## Features

### Security
- **CSRF Token Protection**: Cryptographically secure token generation using `random_bytes()` and `bin2hex()`
- **Timing Attack Prevention**: Uses `hash_equals()` for secure token comparison
- **Input Sanitization**: All user inputs sanitized with `htmlspecialchars()`
- **Session Management**: Secure session handling for token storage

### User Interface
- **Bootstrap 5.3**: Modern, responsive design with native dark mode support
- **Light/Dark Theme Toggle**: Persistent theme preference using localStorage
- **Collapsible CSRF Explanation**: Accordion component with beginner-friendly explanation
- **Form Validation**: Client-side and server-side validation with error reporting
- **Sticky Form Fields**: Form values persist after submission errors
- **Success Feedback**: Detailed display of submitted information in list format

### Accessibility
- **WAVE Compliant**: Passes Web Accessibility Evaluation Tool tests
- **Semantic HTML**: Proper use of `<fieldset>`, `<legend>`, and form labels
- **ARIA Labels**: Screen reader friendly navigation
- **Keyboard Navigation**: Full keyboard accessibility support

## File Structure

```
csrf/
├── page.php                 # Main application file
├── style.css                # Custom CSS styles
├── README.md                # This file
├── includes/
│   ├── config.php          # Session management and CSRF logic
│   ├── header.php          # HTML head and header section
│   └── footer.php          # Footer and script includes
└── js/
    └── script.js           # Theme toggle and radio button functionality
```

## Technologies Used

- **PHP 8.x**: Server-side scripting
- **Bootstrap 5.3.2**: CSS framework with native dark mode
- **JavaScript ES6+**: Client-side interactivity
- **HTML5**: Semantic markup
- **CSS3**: Custom styling enhancements

## How It Works

### CSRF Protection Flow

1. **Token Generation**: When a user loads the page, a unique CSRF token is generated and stored in their session
2. **Token Embedding**: The token is embedded as a hidden field in the form
3. **Token Validation**: On form submission, the server compares the submitted token with the session token
4. **Request Processing**: Only requests with valid tokens are processed

### Form Validation

1. All fields are checked for presence
2. Empty fields trigger error messages
3. Form values are retained (sticky) on validation failure
4. Successful submission displays all entered data

### Theme Toggle

- JavaScript function toggles between light and dark modes
- Preference saved to localStorage for persistence
- Bootstrap's `data-bs-theme` attribute controls theming

## Key Concepts Explained

### What is CSRF?

Cross-Site Request Forgery is an attack where a malicious website tricks a user's browser into making unwanted requests to a site where the user is authenticated. 

**Example Attack**: While logged into your bank, you visit a malicious site that secretly submits a form to transfer money from your account.

**Defense (CSRF Tokens)**: A unique, unpredictable token that must accompany each request. Attackers can't obtain this token, so they can't forge valid requests.

### Security Functions

- `bin2hex(random_bytes(32))`: Generates 64-character cryptographically secure token
- `hash_equals()`: Prevents timing attacks by comparing strings in constant time
- `htmlspecialchars()`: Escapes special characters to prevent XSS attacks
- `trim()`: Removes whitespace from user input

## Code Highlights

### CSRF Token Generation
```php
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
```

### Token Validation
```php
if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    die("Invalid CSRF token.");
}
```

### Theme Toggle (JavaScript)
```javascript
function toggleTheme() {
    const currentTheme = htmlElement.getAttribute('data-bs-theme');
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    htmlElement.setAttribute('data-bs-theme', newTheme);
    localStorage.setItem('theme', newTheme);
    updateThemeIcon();
}
```

## Form Fields

- **Full Name**: Text input
- **Email Address**: Email input with validation
- **Phone Number**: Telephone input
- **Subject**: Dropdown selection (General, Support, Feedback, Other)
- **Message**: Textarea for longer content
- **Newsletter Subscription**: Radio buttons (Yes/No) with clear functionality

## Learning Objectives

This project demonstrates:

1. How CSRF attacks work and why they're dangerous
2. Proper implementation of CSRF token protection
3. PHP session management and security best practices
4. Form validation with error handling
5. Bootstrap 5.3 integration and theming
6. Accessible form design with WCAG compliance
7. JavaScript for progressive enhancement
8. Modular PHP code organization with includes

## Educational Context

Created for **CTEC 127 PHP with SQL 1** at Clark College as a practical demonstration of PHP security concepts, session management, and modern web development practices.

## Browser Compatibility

- Chrome/Edge 90+
- Firefox 88+
- Safari 14+
- Opera 76+

## License

Educational use. Feel free to adapt for learning purposes.

## Resources

- [OWASP CSRF Prevention Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html)
- [Bootstrap 5.3 Documentation](https://getbootstrap.com/docs/5.3/)
- [PHP Security Best Practices](https://www.php.net/manual/en/security.php)
- [WAVE Web Accessibility Tool](https://wave.webaim.org/)
