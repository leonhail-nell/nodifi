import { SimpleKYCReports, SimpleKYCSplashScreen } from '../../components';
import { useSimpleKYCContext } from '../../providers';

export const SimpleKYCPage = () => {
  const { hasConnectors } = useSimpleKYCContext();
  return hasConnectors ? <SimpleKYCReports /> : <SimpleKYCSplashScreen />;
};
export default SimpleKYCPage;
