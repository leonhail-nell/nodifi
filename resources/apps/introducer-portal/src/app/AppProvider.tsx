import { LocalizationProvider } from '@mui/x-date-pickers';
import { AdapterDateFns } from '@mui/x-date-pickers/AdapterDateFnsV3';
import { AuthProvider } from '@nodifi/auth';
import { Datadog } from '@nodifi/datadog';
import i18next, { I18nextProvider } from '@nodifi/i18n';
import { BrandThemeProvider, LayoutProvider, NotificationsProvider } from '@nodifi/ui';
import { QueryClient, QueryClientProvider } from '@tanstack/react-query';
import { ReactQueryDevtools } from '@tanstack/react-query-devtools';
import { ReactNode, useState } from 'react';

type AppProviderProps = {
  children: ReactNode;
};

export const AppProvider = ({ children }: AppProviderProps) => {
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
      <Datadog />

      <QueryClientProvider client={queryClient}>
        <ReactQueryDevtools position={'bottom-right'} />
        <AuthProvider>
          <I18nextProvider i18n={i18next}>
            <BrandThemeProvider resolveFromPortal>
              <NotificationsProvider>
                <LayoutProvider>{children}</LayoutProvider>
              </NotificationsProvider>
            </BrandThemeProvider>
          </I18nextProvider>
        </AuthProvider>
      </QueryClientProvider>
    </LocalizationProvider>
  );
};
