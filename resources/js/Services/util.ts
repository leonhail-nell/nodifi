import type { InjectionKey } from 'vue';
import { inject } from 'vue';

export function unwrap<T>(data: T | T[], defaultData: T): T {
  if (Array.isArray(data)) {
    return data[0] ?? defaultData;
  }

  return data;
}

export function injectStrict<T>(key: InjectionKey<T> | string, fallback?: T) {
  const resolved = inject(key, fallback);
  if (!resolved) {
    throw new Error(`Could not resolve ${key.toString()}`);
  }

  return resolved;
}
