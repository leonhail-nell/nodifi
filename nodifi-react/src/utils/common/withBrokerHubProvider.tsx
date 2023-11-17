import { BrokerHubProvider } from '@/providers';
import { ComponentType, FC } from 'react';

export const withBrokerHubProvider = <P extends object>(Component: ComponentType<P>): FC<P> => {
  return (props: P) => (
    <BrokerHubProvider>
      <Component {...props} />
    </BrokerHubProvider>
  );
};
