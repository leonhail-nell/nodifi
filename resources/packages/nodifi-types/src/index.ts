import "./generated.d.ts";
import "./react-query.d.ts";

declare global {
  interface Window {
    inertiaToken: string;
    appConfig: {
      authUrl: string;
      apiUrl: string;
      appName: string;
      datadogEnv?: "production" | "staging" | "dev";
      datadogService?: string;
      datadogVersion?: string;
      datadogApplicationId?: string;
      datadogClientToken?: string;
      datadogProxyUrl?: string;
      features?: {
        primaryScenario: Record<string, boolean>;
      };
    };
  }
}

export * from "./abn";
export * from "./buttons";
export * from "./common";
export * from "./enums";
export * from "./navigation";
export * from "./tables";
export * from "./theme";
