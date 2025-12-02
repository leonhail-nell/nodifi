import { ReactNode } from "react";
import { AxiosInstance } from "axios";
import { useAuthClient } from "../hooks/useAuthClient";

export type AuthConfig = {
  authUrl: string;
  csrfCookieRoute: string;
  signInRoute: string;
  signOutRoute: string;
  userObjectRoute: string;
  twoFactorChallengeRoute?: string;
  twoFactorQrCodeRoute?: string;
  twoFactorConfirmRoute?: string;
  twoFactorResendRoute: string;
  forgotPasswordRoute: string;
  resetPasswordRoute: string;
  accountSetupRoute: string;
  axiosInstance: AxiosInstance;
  usernameKey?: string;
};

export type AuthContextType = ReturnType<typeof useAuthClient>;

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
