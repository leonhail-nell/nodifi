import { ReactNode } from "react";
import { AxiosInstance } from "axios";

export type AuthConfig = {
  authUrl: string;
  csrfCookieRoute: string;
  signInRoute: string;
  signOutRoute: string;
  userObjectRoute: string;
  twoFactorChallengeRoute?: string;
  twoFactorQrCodeRoute?: string;
  twoFactorConfirmRoute?: string;
  forgotPasswordRoute: string;
  axiosInstance: AxiosInstance;
  usernameKey?: string;
};

export interface AuthContextType {
  user?: App.Data.UserData;
  authenticated?: boolean;
  login: (
    username: string,
    password: string,
    remember?: boolean,
  ) => Promise<{
    twoFactor: boolean;
    signedIn: boolean;
    twoFactorSetup: boolean;
    user?: false | App.Data.UserData;
  }>;
  logout: () => Promise<void>;
  twoFactorChallenge: ({
    code,
    recoveryCode,
  }: {
    code?: string;
    recoveryCode?: string;
  }) => Promise<false | App.Data.UserData>;
  twoFactorGenerateQrCode: () => Promise<App.Actions.Fortify.Data.Responses.SetupTwoFactorAuthenticationData>;
  twoFactorVerifyCode: (code: string) => Promise<void>;
  checkAuthentication: () => Promise<boolean>;
  forgotPassword: (email: string) => Promise<void>;
  isLoading: boolean;
  getAccessToken?: () => Promise<string | null | undefined>;
}

export type ConfigProps = {
  apiUrl: string;
  csrfCookieRoute: string;
  signInRoute: string;
  signOutRoute: string;
  userObjectRoute: string;
  twoFactorChallengeRoute?: string;
  axiosInstance?: AxiosInstance;
  usernameKey?: string;
};

export type AuthProviderProps = {
  checkOnInit?: boolean;
  children: ReactNode;
  token?: string;
};
