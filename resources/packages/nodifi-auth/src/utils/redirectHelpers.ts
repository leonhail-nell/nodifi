const REDIRECT_STORAGE_KEY = "redirectAfterLogin";

export const storeRedirectPath = (): void => {
  if (typeof window !== "undefined") {
    const currentPath = window.location.pathname + window.location.search;
    const isAuthPage =
      currentPath.startsWith("/login") ||
      currentPath.startsWith("/forgot-password") ||
      currentPath.startsWith("/two-factor") ||
      currentPath.startsWith("/account-setup") ||
      currentPath.startsWith("/two-factor-confirm-recovery-codes") ||
      currentPath.startsWith("/reset-password");

    if (!isAuthPage) {
      sessionStorage.setItem(REDIRECT_STORAGE_KEY, currentPath);
    }
  }
};

export const getAndClearRedirectPath = (): string | null => {
  if (typeof window !== "undefined") {
    const redirectPath = sessionStorage.getItem(REDIRECT_STORAGE_KEY);
    if (redirectPath) {
      sessionStorage.removeItem(REDIRECT_STORAGE_KEY);
      return redirectPath;
    }
  }
  return null;
};

export const navigateToRedirectOrFallback = (
  navigate: (path: string) => void,
  fallbackPath: string,
): void => {
  const redirectPath = getAndClearRedirectPath();
  navigate(redirectPath || fallbackPath);
};
