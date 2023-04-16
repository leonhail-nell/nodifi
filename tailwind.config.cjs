import { Spacing } from '@positivegroup/nodifi-component-library';

/** @type {import('tailwindcss').Config} */
module.exports = {
  prefix: 'nod-', // Avoids conflicts with component library.
  content: [
    './storage/framework/views/*.php',
    './resources/views/**/*.blade.php',
    './resources/js/**/*.vue',
  ],
  theme: {
    Spacing
  },
};
