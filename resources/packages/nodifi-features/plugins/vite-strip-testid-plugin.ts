/// <reference types="vite/client" />
import type { Plugin } from 'vite';

interface StripTestIdOptions {
  attributes?: string[];
}

export default function stripTestIdPlugin(options: StripTestIdOptions = {}): Plugin {
  const attributes = options.attributes || ['data-testid'];

  return {
    name: 'vite-strip-testid-plugin',
    apply: 'build',
    enforce: 'pre',
    transform(code: string, id: string) {
      if (!id.includes('/src/') || !id.match(/\.[jt]sx$/)) return null;

      const attrPattern = attributes
        .map((attr) => `\\s+${attr}=(["'][a-zA-Z0-9-]*["']|{[^{}]*}|{[^{}]*\\$\\{[^{}]*\\}[^{}]*})`) // ChatGibity did this regex for me
        .join('|');
      const regex = new RegExp(attrPattern, 'g');

      return {
        code: code.replace(regex, ''),
        map: null,
      };
    },
  };
}

export type { StripTestIdOptions };
