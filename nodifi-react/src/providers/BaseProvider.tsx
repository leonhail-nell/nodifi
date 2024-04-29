import { HttpClientProvider, LayoutProvider, NotificationsProvider } from '@/providers';
import { ThemeProvider } from '@/themes';
import { NodifiClient } from '@/utils';
import '@fontsource/inter/100.css';
import '@fontsource/inter/200.css';
import '@fontsource/inter/300.css';
import '@fontsource/inter/400.css';
import '@fontsource/inter/500.css';
import '@fontsource/inter/600.css';
import '@fontsource/inter/700.css';
import '@fontsource/inter/800.css';
import '@fontsource/inter/900.css';
import { LocalizationProvider } from '@mui/x-date-pickers';
import { AdapterDateFns } from '@mui/x-date-pickers/AdapterDateFnsV3';
import { QueryClient, QueryClientProvider } from '@tanstack/react-query';
import { ReactQueryDevtools } from '@tanstack/react-query-devtools';
import { ReactNode, createContext, useState } from 'react';
import '../i18n';

interface BaseProvidersInterface {
  baseUrl: string;
  token: string;
  children: ReactNode;
}

export const BaseProvidersContext = createContext<BaseProvidersInterface | null>(null);

export const BaseProvider = ({ baseUrl, token, children }: BaseProvidersInterface) => {
  const [nodifiClient] = useState(() => new NodifiClient({ baseUrl, token }));
  const [queryClient] = useState(
    () =>
      new QueryClient({
        defaultOptions: {
          queries: {
            staleTime: 1000 * 20,
            refetchOnWindowFocus: false,
          },
        },
      })
  );

  return (
    <LocalizationProvider dateAdapter={AdapterDateFns}>
      <HttpClientProvider client={nodifiClient}>
        <QueryClientProvider client={queryClient}>
          <ReactQueryDevtools initialIsOpen={false} />
          <ThemeProvider>
            <NotificationsProvider>
              <LayoutProvider>{children}</LayoutProvider>
            </NotificationsProvider>
          </ThemeProvider>
        </QueryClientProvider>
      </HttpClientProvider>
    </LocalizationProvider>
  );
};
