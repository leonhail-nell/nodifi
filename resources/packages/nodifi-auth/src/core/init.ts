import { AuthContextType } from "../types/auth.types";

let globalAuthInstance: AuthContextType | null = null;

export const registerAuthInstance = (instance: AuthContextType): void => {
  globalAuthInstance = instance;
};

export const getAuthInstance = (): AuthContextType | null => {
  return globalAuthInstance;
};
