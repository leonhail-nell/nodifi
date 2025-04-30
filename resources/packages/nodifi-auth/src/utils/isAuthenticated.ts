import { getAuthInstance } from "../core/init";

export const isAuthenticated = (): boolean => {
  const instance = getAuthInstance();
  return !!instance?.isAuthenticated;
};
