import { AuthConfig } from "../types/auth.types";

export const getAuthConfig = (): AuthConfig => {
  return {
    domain: window.appConfig.oauthDomain,
    clientId: window.appConfig.oauthClientId,
    redirectUri:
      typeof window !== "undefined" ? `${window.location.origin}/callback` : "",
    scope: "",
    responseType: "code",
    state: Math.random().toString(36).substring(2, 15),
    codeChallengeMethod: "S256",
    prompt: "consent",
  };
};
