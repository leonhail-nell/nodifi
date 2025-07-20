import "./generated.d.ts";

declare global {
  interface Window {
    inertiaToken: string;
    appConfig: {
      authUrl: string;
      apiUrl: string;
      appName: string;
      datadogEnv?: "production" | "staging" | "dev";
      datadogService?: string;
      datadogApplicationId?: string;
      datadogClientToken?: string;
      datadogProxyUrl?: string;
    };
  }
}

export * from "./enums";
