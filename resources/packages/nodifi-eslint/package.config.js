import typescript from "@typescript-eslint/eslint-plugin";
import typescriptParser from "@typescript-eslint/parser";
import prettier from "eslint-plugin-prettier";
import reactHooks from "eslint-plugin-react-hooks";
import unusedImports from "eslint-plugin-unused-imports";
import globals from "globals";
import { nodifiLintPlugin } from './plugins/nodifiEslint.js';

const config = [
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
      prettier: prettier,
      "@typescript-eslint": typescript,
      "unused-imports": unusedImports,
      "nodifi-eslint": nodifiLintPlugin,
    },
  },
  {
    rules: {
      "prettier/prettier": ["error", {}],
      "no-unused-vars": "off", // Turn off base rule
      "@typescript-eslint/no-unused-vars": "error",
      "unused-imports/no-unused-imports": "error",
      "unused-imports/no-unused-vars": [
        "warn",
        {
          vars: "all",
          varsIgnorePattern: "^_",
          args: "after-used",
          argsIgnorePattern: "^_",
        },
      ],
      "nodifi-eslint/no-self-import": "error",
      "nodifi-eslint/no-mui-icons-barrel-import": "error",
      ...typescript.configs.recommended.rules,
      ...reactHooks.configs.recommended.rules,
    },
  },
];

export default config;
