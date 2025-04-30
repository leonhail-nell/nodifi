import { ReactNode } from "react";

export type AuthConfig = {
  domain: string;
  clientId: string;
  redirectUri: string;
  scope: string;
  responseType: string;
  state: string;
  codeChallengeMethod: string;
  prompt: "none" | "consent" | "login";
};

export interface AuthContextType {
  isAuthenticated: boolean;
  isLoading: boolean;
  login: () => void;
  logout: () => void;
  getAccessToken?: () => Promise<string | null | undefined>;
  user?: App.Data.UserData | null;
  error?: string | null;
}

export interface AuthProviderProps {
  token?: string;
  children: ReactNode;
}

export type TokenResponse = {
  access_token: string;
  refresh_token: string;
  expires_in: string;
  token_type: string;
};
