import typescript from '@typescript-eslint/eslint-plugin';
import typescriptParser from '@typescript-eslint/parser';
import eslintConfigPrettier from 'eslint-config-prettier';
import prettier from 'eslint-plugin-prettier';
import unusedImports from 'eslint-plugin-unused-imports';
import eslintPluginVue from 'eslint-plugin-vue';
import globals from 'globals';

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
    ignores: ['build', 'src/Types/*.d.ts', 'src/Types/**/*.ts', '*.cjs'],
  },
  {
    plugins: {
      vue: eslintPluginVue,
      prettier: prettier,
      '@typescript-eslint': typescript,
      'unused-imports': unusedImports,
    },
  },
  {
    rules: {
      'prettier/prettier': 'error',
      'no-var': 'error',
      '@typescript-eslint/no-require-imports': 'off',
      'no-console': ['error'],
      eqeqeq: ['error', 'always'],
      'vue/eqeqeq': ['error', 'always'],
      'vue/no-required-prop-with-default': ['error'],
      'vue/multi-word-component-names': 'off',
      'vue/no-multiple-template-root': 'off',
      'no-unused-vars': 'off',
      '@typescript-eslint/no-unused-vars': 'error',
      'unused-imports/no-unused-imports': 'error',
      'unused-imports/no-unused-vars': [
        'warn',
        {
          vars: 'all',
          varsIgnorePattern: '^_',
          args: 'after-used',
          argsIgnorePattern: '^_',
        },
      ],
      ...typescript.configs.recommended.rules,
      ...eslintPluginVue.configs.recommended.rules,
    },
  },
  eslintConfigPrettier,
];
