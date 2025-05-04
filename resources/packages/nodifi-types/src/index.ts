import "./generated.d.ts";

declare global {
  interface Window {
    inertiaToken: string;
    appConfig: {
      oauthDomain: string;
      oauthClientId: string;
      apiUrl: string;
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
