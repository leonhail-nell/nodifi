//TODO This is not being used anymore
export const removeFromStorage = (items: string[]) => {
  items.forEach((item) => localStorage.removeItem(item));
};

export const getFromStorage = (item: string) => {
  return localStorage.getItem(item);
};

export const setStorage = (key: string, value: string) => {
  localStorage.setItem(key, value);
};
