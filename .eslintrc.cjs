module.exports = {
  root: true,
  parser: 'vue-eslint-parser',
  parserOptions: {
    parser: '@typescript-eslint/parser',
    project: './tsconfig.json',
    tsconfigRootDir: __dirname,
  },
  env: {
    'vue/setup-compiler-macros': true,
    node: true,
  },
  globals: {
    defineProps: 'readonly',
    defineEmits: 'readonly',
    defineOptions: 'readonly',
  },
  extends: ['plugin:vue/vue3-strongly-recommended', 'eslint:recommended', '@vue/typescript/recommended', 'prettier'],
  plugins: ['@typescript-eslint', 'functional', 'prettier'],
  rules: {
    '@typescript-eslint/await-thenable': 'error',
    'prettier/prettier': 'error',
    '@typescript-eslint/no-unused-vars': 'error',
    '@typescript-eslint/consistent-type-imports': ['error', { fixStyle: 'inline-type-imports' }],
    'functional/no-let': 'error',
    'no-var': 'error',
    '@typescript-eslint/no-explicit-any': 'error',
    'no-console': ['error'],
    eqeqeq: ['error', 'always'],
    'vue/eqeqeq': ['error', 'always'],
    'vue/no-required-prop-with-default': ['error'],
    'vue/multi-word-component-names': 'off', // Low risk and prevents short component names
    'vue/no-multiple-template-root': 'off', // Not compatible with Inertia.
    'no-undef': 'off', // Not needed as typechecks pick this up.
    'padded-blocks': ['error', 'never'],
    'brace-style': ['error', '1tbs']
  },
};
