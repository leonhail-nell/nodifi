export type PropertyPath<T> = T extends object
  ? {
      [K in keyof T]: `${Exclude<K, symbol>}${PropertyPath<T[K]> extends never ? '' : `.${PropertyPath<T[K]>}`}`;
    }[keyof T]
  : never;
