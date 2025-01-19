import typescript from '@typescript-eslint/eslint-plugin';
import typescriptParser from '@typescript-eslint/parser';
import eslintConfigPrettier from 'eslint-config-prettier';
import prettier from 'eslint-plugin-prettier';
import reactHooks from 'eslint-plugin-react-hooks';
import reactRefresh from 'eslint-plugin-react-refresh';
import globals from 'globals';
import unusedImports from 'eslint-plugin-unused-imports';

export default [
  {
    files: ['**/*.{ts,tsx}'],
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
      'build',
      'modules',
      'cypress',
      'storybook-static',
      'src/types/*.d.ts',
      'src/types/enums.ts',
      'dist',
      '.eslintrc.cjs',
      'mockServiceWorker.js'
    ],
  },
  {
    plugins: {
      'react-refresh': reactRefresh,
      'react-hooks': reactHooks,
      prettier: prettier,
      '@typescript-eslint': typescript,
      'unused-imports': unusedImports,
    },
  },
  {
    rules: {
      'no-unused-vars': 'off', // Turn off base rule
      '@typescript-eslint/no-unused-vars': 'error',
      'unused-imports/no-unused-imports': 'error',
      'unused-imports/no-unused-vars': [
        'warn',
        {
          vars: 'all',
          varsIgnorePattern: '^_',
          args: 'after-used',
          argsIgnorePattern: '^_'
        }
      ],
      ...typescript.configs.recommended.rules,
      ...reactHooks.configs.recommended.rules,
    },
  },
  eslintConfigPrettier,
];
