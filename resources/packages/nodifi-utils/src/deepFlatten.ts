/**
 * Recursively flattens a nested structure (arrays and objects) into a single-level array.
 */
export const deepFlatten = <T>(data: T) => {
  const result = [] as T[] & T;

  const flatten = (item: T) => {
    if (Array.isArray(item)) {
      item.forEach(flatten);
    } else if (item && typeof item === 'object') {
      result.push(item);
      Object.values(item).forEach(flatten);
    }
  };

  flatten(data);

  return result;
};
