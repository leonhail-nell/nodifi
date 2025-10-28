import { EnumsPlatform } from '@nodifi/types';
import { ReactElement, createContext, useContext, useMemo } from 'react';
import { PlatformProviderContext, PlatformProviderProps } from '../types';

const defaultPlatformContext: PlatformProviderContext = {
  platform: EnumsPlatform.Nodifi,
  isNodifi: true,
  isIntroducerPortal: false,
  isCustomerPortal: false,
  isAfx: false,
};

const PlatformContext = createContext<PlatformProviderContext>(defaultPlatformContext);

export const PlatformProvider = ({ children, platform }: PlatformProviderProps): ReactElement => {
  const contextValue = useMemo(
    () => ({
      platform,
      isNodifi: platform === EnumsPlatform.Nodifi,
      isIntroducerPortal: platform === EnumsPlatform.IntroducerPortal,
      isCustomerPortal: platform === EnumsPlatform.CustomerPortal,
      isAfx: platform === EnumsPlatform.Afx,
    }),
    [platform]
  );

  return <PlatformContext.Provider value={contextValue}>{children}</PlatformContext.Provider>;
};

export const usePlatformContext = (): PlatformProviderContext => {
  const context = useContext(PlatformContext);

  if (!context) {
    throw new Error('usePlatformContext must be used within a PlatformProvider');
  }

  return context;
};
