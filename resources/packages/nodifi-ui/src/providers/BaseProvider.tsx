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
import { AuthProvider } from '@nodifi/auth';
import i18next, { I18nextProvider } from '@nodifi/i18n';
import { QueryClient, QueryClientProvider } from '@tanstack/react-query';
import { ReactNode, createContext, useState } from 'react';
import { ThemeProvider } from '../themes';
import { LayoutProvider } from './LayoutProvider';
import { NotificationsProvider } from './NotificationsProvider';

interface BaseProvidersInterface {
  token?: string;
  children?: ReactNode;
  afx?: boolean;
}

export const BaseProvidersContext = createContext<BaseProvidersInterface | null>(null);

export const BaseProvider = ({ token, children }: BaseProvidersInterface) => {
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
      <QueryClientProvider client={queryClient}>
        <AuthProvider token={token}>
          <I18nextProvider i18n={i18next}>
            <ThemeProvider>
              <NotificationsProvider>
                <LayoutProvider>{children}</LayoutProvider>
              </NotificationsProvider>
            </ThemeProvider>
          </I18nextProvider>
        </AuthProvider>
      </QueryClientProvider>
    </LocalizationProvider>
  );
};
