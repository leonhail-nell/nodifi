import eslint from "@nodifi/eslint/package.config.js";

export default [
  ...eslint,
  {
    ignores: ["src/generated.d.ts"],
  },
];
