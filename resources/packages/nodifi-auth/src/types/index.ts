/// <reference types="@nodifi/types/src/generated" />

declare global {
  interface Window {
    inertiaToken: string;
    auth: {
      authStateManager: {
        getAuthState: () => {
          accessToken: {
            accessToken: string;
          };
        };
      };
    };
  }
}

export * from "./auth.types";
