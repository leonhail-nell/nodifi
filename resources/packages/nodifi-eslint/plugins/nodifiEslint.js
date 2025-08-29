import path from "path";
import fs from "fs";

export const nodifiLintPlugin = {
  rules: {
    'no-self-import': {
      meta: {
        type: 'error',
        docs: {
          description: 'Prevent importing from the same package via its package name',
          category: 'Best Practices',
          recommended: true,
        },
        schema: [],
        messages: {
          noSelfImport: 'Do not import from "{{packageName}}" within the same package. Use relative imports instead.',
        },
      },
      create(context) {
        const filename = context.getFilename();
        let packageName = null;

        try {
          let currentDir = path.dirname(filename);
          while (currentDir !== path.dirname(currentDir)) {
            const packageJsonPath = path.join(currentDir, 'package.json');
            if (fs.existsSync(packageJsonPath)) {
              const pkg = JSON.parse(fs.readFileSync(packageJsonPath, 'utf8'));
              if (pkg.name) {
                packageName = pkg.name;
                break;
              }
            }
            currentDir = path.dirname(currentDir);
          }
        } catch (error) { }

        if (!packageName) return {};

        return {
          ImportDeclaration(node) {
            if (node.source && node.source.value === packageName) {
              context.report({
                node: node.source,
                messageId: 'noSelfImport',
                data: {
                  packageName,
                },
              });
            }
          },
        };
      },
    },
    'no-mui-icons-barrel-import': {
      meta: {
        type: 'error',
        docs: {
          description: 'Prevent importing MUI icons from barrel export, require direct imports',
          category: 'Best Practices',
          recommended: true,
        },
        schema: [],
        messages: {
          noBarrelImport: 'Do not import MUI icons from "@mui/icons-material". Use direct imports like "import AddIcon from \'@mui/icons-material/Add\';" for better tree-shaking.',
        },
      },
      create(context) {
        return {
          ImportDeclaration(node) {
            if (node.source && node.source.value === '@mui/icons-material') {
              context.report({
                node: node.source,
                messageId: 'noBarrelImport',
              });
            }
          },
        };
      },
    },
  },
};
