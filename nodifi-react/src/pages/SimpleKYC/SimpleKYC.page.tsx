import { SimpleKYCReports, SimpleKYCSplashScreen } from '@/components/SimpleKYC';
import { useSimpleKYCContext } from '@/providers';

export const SimpleKYCPage = () => {
  const { hasConnectors } = useSimpleKYCContext();
  return hasConnectors ? <SimpleKYCReports /> : <SimpleKYCSplashScreen />;
};
