const defaultTheme = require('tailwindcss/defaultTheme');

const spacing = {
  0: '0px',
  1: '2px',
  2: '4px',
  3: '8px',
  4: '12px',
  5: '16px',
  6: '24px',
  7: '32px',
  8: '40px',
  9: '48px',
  10: '64px',
  11: '80px',
  12: '96px',
  13: '160px',
  14: '224px',
  15: '288px',
  16: '352px',
  17: '416px',
  18: '480px',
  19: '544px',
  20: '608px',
};

/** @type {import('tailwindcss').Config} */
module.exports = {
    prefix: 'nod-', // Avoids conflicts with component library.
    content: [
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],
    theme: {
            spacing
    },
};
