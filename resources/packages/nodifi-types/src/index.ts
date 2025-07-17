import "./generated.d.ts";

declare global {
  interface Window {
    inertiaToken: string;
    appConfig: {
      authUrl: string;
      apiUrl: string;
      appName: string;
      datadogEnv?: "prod" | "staging" | "dev";
      datadogService?: string;
      datadogApplicationId?: string;
      datadogClientToken?: string;
      datadogProxyUrl?: string;
      feature?: {
        enableWindowToken?: boolean;
      };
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
