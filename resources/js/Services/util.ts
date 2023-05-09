export function unwrap<T>(data: T | T[], defaultData: T): T {
  if (Array.isArray(data)) {
    return data[0] ?? defaultData;
  }

  return data;
}
