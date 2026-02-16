import React from 'react';

const setLocalStorageItem = <T>(key: string, value: T): void => {
  const stringifiedValue = JSON.stringify(value);

  window.localStorage.setItem(key, stringifiedValue);
};

const removeLocalStorageItem = (key: string): void => {
  window.localStorage.removeItem(key);
};

const getLocalStorageItem = (key: string): string | null => {
  return window.localStorage.getItem(key);
};

const getStoredValue = <T>(key: string, initialValue: T): T => {
  const item = getLocalStorageItem(key);

  if (item === null) {
    return initialValue;
  }

  return JSON.parse(item) as T;
};

export function useLocalStorage<T>(key: string, initialValue: T) {
  const [storedValue, setStoredValue] = React.useState<T>(() => getStoredValue(key, initialValue));

  const setState = React.useCallback(
    (nextState: T | null | undefined) => {
      if (nextState === undefined || nextState === null) {
        setStoredValue(initialValue);
        removeLocalStorageItem(key);
      } else {
        setStoredValue(nextState);
        setLocalStorageItem(key, nextState);
      }
    },
    [key, initialValue]
  );

  return [storedValue, setState] as const;
}
