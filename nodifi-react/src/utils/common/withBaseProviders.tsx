import '@/i18n';
import { HttpClientProvider } from '@/providers';
import { ThemeProvider } from '@/themes';
import { NodifiClient, NodifiClientProps } from '@/utils';
import '@fontsource/inter/400.css';
import { LocalizationProvider } from '@mui/x-date-pickers';
import { AdapterDateFns } from '@mui/x-date-pickers/AdapterDateFns';
import { QueryClient, QueryClientProvider } from '@tanstack/react-query';
import { ReactQueryDevtools } from '@tanstack/react-query-devtools';
import { ElementType, FC, ReactElement, useState } from 'react';
import '../../globals.css';

export const withBaseProviders = <P extends object>(
  Component: ElementType,
  { baseUrl, token }: NodifiClientProps
): FC<P> => {
  return (props: P): ReactElement => {
    const [nodifiClient] = useState(() => new NodifiClient({ baseUrl, token }));
    const [queryClient] = useState(() => new QueryClient());

    return (
      <LocalizationProvider dateAdapter={AdapterDateFns}>
        <HttpClientProvider client={nodifiClient}>
          <QueryClientProvider client={queryClient}>
            <ReactQueryDevtools initialIsOpen={false} />
            <ThemeProvider>
              <Component {...props} />
            </ThemeProvider>
          </QueryClientProvider>
        </HttpClientProvider>
      </LocalizationProvider>
    );
  };
};
