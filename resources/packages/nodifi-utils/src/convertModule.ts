/**
 * Creates a module converter function for React Router DOM lazy loading.
 *
 * This utility transforms ES6 module imports to be compatible with React Router's
 * lazy route loading by converting the default export to a named 'Component' property
 * while preserving any other named exports from the module.
 *
 * @returns {Function} A converter function that accepts a module object and returns
 *   a transformed module with the default export renamed to 'Component'
 *
 * @example
 * ```typescript
 * // In route configuration
 * {
 *   path: '/settings',
 *   lazy: async () => await import('@/pages/AccountSettings.page').then(convertModule()),
 * }
 * ```
 *
 * @example
 * ```typescript
 * // What the converter does internally:
 * // Input module: { default: MyComponent, loader: myLoader }
 * // Output: { Component: MyComponent, loader: myLoader }
 * ```
 *
 * @see {@link https://reactrouter.com/en/main/route/lazy} React Router lazy loading documentation
 */
// eslint-disable-next-line @typescript-eslint/no-explicit-any
export const convertModule = () => (m: any) => {
  const { default: Component, ...rest } = m;
  return {
    ...rest,
    Component,
  };
};
