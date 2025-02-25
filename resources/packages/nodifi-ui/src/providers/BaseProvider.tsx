import { HttpClientProvider, LayoutProvider, NotificationsProvider } from '@/providers';
import { ThemeProvider } from '@/themes';
import { NodifiClient } from '@/utils';
import '@fontsource/inter/100.css?url';
import '@fontsource/inter/200.css?url';
import '@fontsource/inter/300.css?url';
import '@fontsource/inter/400.css?url';
import '@fontsource/inter/500.css?url';
import '@fontsource/inter/600.css?url';
import '@fontsource/inter/700.css?url';
import '@fontsource/inter/800.css?url';
import '@fontsource/inter/900.css?url';
import { LocalizationProvider } from '@mui/x-date-pickers';
import { AdapterDateFns } from '@mui/x-date-pickers/AdapterDateFnsV3';
import { QueryClient, QueryClientProvider } from '@tanstack/react-query';
// import { ReactQueryDevtools } from '@tanstack/react-query-devtools';
import { ReactNode, createContext, useState } from 'react';
import { I18nextProvider } from 'react-i18next';
import i18next from '../i18n';
import { AuthTokenProvider } from './AuthTokenProvider';

interface BaseProvidersInterface {
  apiUrl: string;
  token?: string;
  children?: ReactNode;
  afx?: boolean;
}

export const BaseProvidersContext = createContext<BaseProvidersInterface | null>(null);

export const BaseProvider = ({ apiUrl, token, children, afx }: BaseProvidersInterface) => {
  const authToken = token || window.auth?.authStateManager.getAuthState().accessToken.accessToken;

  const [nodifiClient] = useState(() => new NodifiClient({ apiUrl, token: authToken }));
  const [queryClient] = useState(
    () =>
      new QueryClient({
        defaultOptions: {
          queries: {
            staleTime: 1000 * 60,
            refetchOnWindowFocus: false,
            retry: false,
            networkMode: 'always',
          },
          mutations: {
            networkMode: 'always',
          },
        },
      })
  );

  return (
    <LocalizationProvider dateAdapter={AdapterDateFns}>
      <HttpClientProvider client={nodifiClient}>
        <QueryClientProvider client={queryClient}>
          {/* <ReactQueryDevtools /> */}
          <ThemeProvider afx={afx}>
            <I18nextProvider i18n={i18next}>
              <NotificationsProvider>
                <LayoutProvider>
                  <AuthTokenProvider authToken={authToken}>{children}</AuthTokenProvider>
                </LayoutProvider>
              </NotificationsProvider>
            </I18nextProvider>
          </ThemeProvider>
        </QueryClientProvider>
      </HttpClientProvider>
    </LocalizationProvider>
  );
};
