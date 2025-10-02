import { merge } from 'lodash';
import config from './tailwind.config.cjs';

/** @type {import('tailwindcss').Config} */
module.exports = merge(
  {
    prefix: 'nd-',
    theme: {
      fontFamily: {
        sans: ['Poppins', 'sans-serif'],
      },
    },
    important: true,
  },
  config
);
