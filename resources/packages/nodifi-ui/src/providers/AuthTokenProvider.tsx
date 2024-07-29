import { createContext, ReactNode, useContext, useMemo } from 'react';

export interface AuthTokenProviderProps {
  authToken?: string;
  children: ReactNode;
}

export type AuthTokenContext = {
  authToken?: string;
};

export const AuthTokenContext = createContext<AuthTokenContext | null>(null);

export const useAuthTokenContext = () => {
  const context = useContext(AuthTokenContext) as AuthTokenContext | null;

  if (!context) {
    throw new Error('useAuthTokenContext must be used within a AuthTokenProvider');
  }

  return context;
};

export const AuthTokenProvider = ({ authToken, children }: AuthTokenProviderProps) => {
  const token = useMemo(() => authToken, [authToken]);

  return <AuthTokenContext.Provider value={{ authToken: token }}>{children}</AuthTokenContext.Provider>;
};
