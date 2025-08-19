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
      features?: {
        primaryScenario: Record<string, boolean>;
      };
    };
  }
}

export * from "./enums";
export * from "./theme";
export * from "./navigation";
