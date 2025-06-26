import '@/css/fonts';
import '@/css/styles.css';
import { AppRouter } from '@/routes';
import { AppProvider } from './AppProvider';

export const App = () => {
  return (
    <AppProvider>
      <AppRouter />
    </AppProvider>
  );
};
