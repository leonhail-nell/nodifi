import '@/css/fonts';
import '@/css/styles.css';
import { MainRoutesProvider } from '@/routes/main.routes';
import { LocalizationProvider } from '@mui/x-date-pickers';
import { AdapterDateFns } from '@mui/x-date-pickers/AdapterDateFnsV3';
import { AuthProvider } from '@nodifi/auth';
import { Datadog } from '@nodifi/datadog';
import i18next, { I18nextProvider } from '@nodifi/i18n';
import { EnumsPlatform } from '@nodifi/types';
import {
  BrandThemeProvider,
  LayoutProvider,
  NavigationProvider,
  NotificationsProvider,
  PlatformProvider,
} from '@nodifi/ui';
import { MutationCache, QueryClient, QueryClientProvider } from '@tanstack/react-query';
import { ReactQueryDevtools } from '@tanstack/react-query-devtools';
import { useState } from 'react';

export const App = () => {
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
        mutationCache: new MutationCache({
          onSuccess: (_data, _variables, _context, mutation) => {
            if (mutation.meta?.skipGlobalInvalidation) return;

            queryClient.invalidateQueries();
          },
        }),
      })
  );

  return (
    <LocalizationProvider dateAdapter={AdapterDateFns}>
      <Datadog />

      <QueryClientProvider client={queryClient}>
        <ReactQueryDevtools buttonPosition={'bottom-right'} />
        <AuthProvider>
          <I18nextProvider i18n={i18next}>
            <BrandThemeProvider>
              <PlatformProvider platform={EnumsPlatform.CustomerPortal}>
                <NotificationsProvider>
                  <NavigationProvider>
                    <LayoutProvider>
                      <MainRoutesProvider queryClient={queryClient} />
                    </LayoutProvider>
                  </NavigationProvider>
                </NotificationsProvider>
              </PlatformProvider>
            </BrandThemeProvider>
          </I18nextProvider>
        </AuthProvider>
      </QueryClientProvider>
    </LocalizationProvider>
  );
};
