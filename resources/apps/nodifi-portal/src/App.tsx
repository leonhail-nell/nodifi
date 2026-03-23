import '@/css/fonts';
import '@/css/styles.css';
import { LocalizationProvider } from '@mui/x-date-pickers';
import { AdapterDateFns } from '@mui/x-date-pickers/AdapterDateFnsV3';
import { AuthProvider } from '@nodifi/auth';
import { Datadog } from '@nodifi/datadog';
import i18next, { I18nextProvider } from '@nodifi/i18n';
import { EnumsPlatform } from '@nodifi/types';
import { LayoutProvider, NodifiThemeProvider, NotificationsProvider, PlatformProvider } from '@nodifi/ui';
import { MutationCache, QueryClient, QueryClientProvider } from '@tanstack/react-query';
import { ReactQueryDevtools } from '@tanstack/react-query-devtools';
import { NuqsAdapter } from 'nuqs/adapters/react-router/v7';
import { useState } from 'react';
import { MainRoutesProvider } from './routes/main.routes';

const App = () => {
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
    <NuqsAdapter>
      <LocalizationProvider dateAdapter={AdapterDateFns}>
        <Datadog />

        <QueryClientProvider client={queryClient}>
          <ReactQueryDevtools buttonPosition={'bottom-right'} />
          <AuthProvider>
            <I18nextProvider i18n={i18next}>
              <NodifiThemeProvider>
                <PlatformProvider platform={EnumsPlatform.Nodifi}>
                  <NotificationsProvider>
                    <LayoutProvider>
                      <MainRoutesProvider queryClient={queryClient} />
                    </LayoutProvider>
                  </NotificationsProvider>
                </PlatformProvider>
              </NodifiThemeProvider>
            </I18nextProvider>
          </AuthProvider>
        </QueryClientProvider>
      </LocalizationProvider>
    </NuqsAdapter>
  );
};

export default App;
