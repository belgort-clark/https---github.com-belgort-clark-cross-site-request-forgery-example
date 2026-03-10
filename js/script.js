/**
 * script.js
 * JavaScript functionality for CSRF Protection Example page
 * Handles theme switching (light/dark mode) and radio button operations
 */

// ============================================================
// THEME TOGGLE FUNCTIONALITY
// ============================================================

// Get reference to the HTML root element for theme manipulation
const htmlElement = document.documentElement;

// Retrieve saved theme preference from localStorage, default to 'light' if none exists
const currentTheme = localStorage.getItem('theme') || 'light';

// Apply the saved theme preference when the page loads
if (currentTheme === 'dark') {
    htmlElement.setAttribute('data-bs-theme', 'dark');
    updateThemeIcon();
}

/**
 * Toggles between light and dark theme modes
 * Switches the Bootstrap theme attribute and saves the preference to localStorage
 * Also updates the theme toggle button icon to reflect the current state
 */
function toggleTheme() {
    // Get the current theme setting
    const currentTheme = htmlElement.getAttribute('data-bs-theme');

    // Determine the new theme (opposite of current)
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

    // Apply the new theme to the document
    htmlElement.setAttribute('data-bs-theme', newTheme);

    // Save the user's preference to localStorage for persistence across page loads
    localStorage.setItem('theme', newTheme);

    // Update the button icon to match the new theme
    updateThemeIcon();
}

/**
 * Updates the theme toggle button icon based on current theme
 * Shows Light text in dark mode and Dark text in light mode
 */
function updateThemeIcon() {
    // Find the icon element inside the theme toggle button
    const icon = document.querySelector('.theme-icon');

    // Get the current theme setting
    const theme = htmlElement.getAttribute('data-bs-theme');

    // Set appropriate text: Light for dark mode, Dark for light mode
    if (theme === 'dark') {
        icon.textContent = 'Light';
    } else {
        icon.textContent = 'Dark';
    }
}

// ============================================================
// RADIO BUTTON FUNCTIONALITY
// ============================================================

/**
 * Clears all radio button selections in the newsletter subscription group
 * This is a refactoring of what we did in class on Monday
 * Uses forEach to efficiently uncheck all radio buttons with the name "newsletter"
 */
function clearRadioButtons() {
    // Select all radio buttons in the newsletter group
    const radioButtons = document.querySelectorAll('input[name="newsletter"]');

    // Loop through each radio button and set checked property to false
    radioButtons.forEach(radio => {
        radio.checked = false;
    });
}
