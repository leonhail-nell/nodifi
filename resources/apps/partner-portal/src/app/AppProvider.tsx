import { AuthProvider } from '@nodifi/auth';
import i18next, { I18nextProvider } from '@nodifi/i18n';
import { LayoutProvider, NotificationsProvider } from '@nodifi/ui';
import { ThemeProvider } from '@nodifi/ui/src/themes';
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
    <QueryClientProvider client={queryClient}>
      <ReactQueryDevtools />
      <AuthProvider>
        <I18nextProvider i18n={i18next}>
          <ThemeProvider afx={true}>
            <NotificationsProvider>
              <LayoutProvider>{children}</LayoutProvider>
            </NotificationsProvider>
          </ThemeProvider>
        </I18nextProvider>
      </AuthProvider>
    </QueryClientProvider>
  );
};
