/**
 * Base path node structure that all path definitions must follow
 */
export type PathNodeValue = {
  readonly path?: string;
  readonly href?: (...args: ReadonlyArray<string>) => string;
  readonly [key: string]: PathNodeValue | string | ((...args: ReadonlyArray<string>) => string) | undefined;
};

/**
 * Generic paths object - can be extended by specific apps
 */
export type PathsObject = Record<string, PathNodeValue>;

/**
 * Helper type to extract the type of a paths object with full type inference
 */
export type InferPaths<T extends PathsObject> = T;

/**
 * Type guard to ensure a path object conforms to PathsObject
 * Preserves the exact type while ensuring it conforms to the base structure
 */
export const createPaths = <T extends PathsObject>(paths: T): InferPaths<T> => paths;
