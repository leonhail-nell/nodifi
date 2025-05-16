import "./generated.d.ts";

declare global {
  interface Window {
    inertiaToken: string;
    appConfig: {
      authUrl: string;
      apiUrl: string;
      appName: string;
    };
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

export * from "./enums";
