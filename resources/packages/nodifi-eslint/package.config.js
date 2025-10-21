import eslint from '@eslint/js';
import typescript from '@typescript-eslint/eslint-plugin';
import typescriptParser from '@typescript-eslint/parser';
import eslintConfigPrettier from 'eslint-config-prettier';
import prettier from 'eslint-plugin-prettier';
import reactHooks from 'eslint-plugin-react-hooks';
import unusedImports from 'eslint-plugin-unused-imports';
import globals from 'globals';
import { nodifiLintPlugin } from './plugins/nodifiEslint.js';
import react from 'eslint-plugin-react';

const config = [
  eslint.configs.recommended,
  {
    files: ["**/*.{ts,tsx}"],
    languageOptions: {
      globals: {
        ...globals.serviceworker,
        ...globals.browser,
      },
      parser: typescriptParser,
    },
  },
  {
    ignores: [
      "build",
      "modules",
      "cypress",
      "storybook-static",
      "src/types/*.d.ts",
      "src/types/enums.ts",
      "dist",
      ".eslintrc.cjs",
      "mockServiceWorker.js",
    ],
  },
  {
    plugins: {
      "react-hooks": reactHooks,
      "@typescript-eslint": typescript,
      react: react,
      "unused-imports": unusedImports,
      "nodifi-eslint": nodifiLintPlugin,
    },
  },
  {
    rules: {
      ...reactHooks.configs.recommended.rules,
      ...typescript.configs.recommended.rules,
      ...react.configs.recommended.rules,
      'no-undef': 'off',
      'prettier/prettier': 'error',
      'no-var': 'error',
      '@typescript-eslint/no-require-imports': 'error',
      eqeqeq: ['error', 'always'],
      'no-unused-vars': 'off',
      '@typescript-eslint/no-unused-vars': 'error',
      'unused-imports/no-unused-imports': 'error',
      'nodifi-eslint/no-self-import': 'error',
      'nodifi-eslint/no-mui-icons-barrel-import': 'error',
      'react/react-in-jsx-scope': 'off',
      'react/prop-types': 'off',
      'react/display-name': 'off',
      'react/no-unescaped-entities': 'off',
    },
    settings: {
      react: {
        version: 'detect',
      },
    },
  },
  {
    plugins: {
      prettier: prettier,
    },
    rules: {
      'prettier/prettier': 'error',
    },
  },
  eslintConfigPrettier,
];

export default config;

