import { AuthContextType } from "../types/auth.types";

let globalAuthInstance: AuthContextType | null = null;

export const registerAuthInstance = (instance: AuthContextType): void => {
  globalAuthInstance = instance;
};

export const getAuthInstance = (): AuthContextType | null => {
  return globalAuthInstance;
};

export const waitForAuthInstance = async (
  maxWaitMs = 5000,
  initialDelayMs = 10,
): Promise<AuthContextType | null> => {
  return new Promise((resolve) => {
    const startTime = Date.now();
    let delay = initialDelayMs;

    const checkAuth = () => {
      const authInstance = getAuthInstance();

      if (authInstance && !authInstance.isLoading) {
        resolve(authInstance);
        return;
      }

      if (Date.now() - startTime >= maxWaitMs) {
        resolve(null);
        return;
      }

      delay = Math.min(delay * 1.5, 200);
      setTimeout(checkAuth, delay);
    };

    checkAuth();
  });
};
