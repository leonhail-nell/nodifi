import { ReactElement, ReactNode, createContext, useContext } from 'react';
import { HttpClientInterface } from '../utils/Services/api.types';

interface HttpClientProviderProps {
  children: ReactNode;
  client: HttpClientInterface;
}

interface HttpClientContextProps {
  client: HttpClientInterface;
}

export const HttpClientContext = createContext<HttpClientContextProps | null>(null);

export const useHttpClientContext = () => {
  const client = useContext(HttpClientContext);

  if (!client?.client) {
    throw new Error('No HTTP client has been provided!');
  }

  return client;
};

export const HttpClientProvider = ({ children, client }: HttpClientProviderProps): ReactElement => {
  return <HttpClientContext.Provider value={{ client }}>{children}</HttpClientContext.Provider>;
};
