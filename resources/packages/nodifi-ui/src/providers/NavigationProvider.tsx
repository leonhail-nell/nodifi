import { createContext, ReactNode, useCallback, useContext, useEffect, useMemo, useRef, useState } from 'react';

interface NavigationConfig {
  onNavigate?: () => void;
  navigateLabel?: string;
}

interface NavigationContextType {
  showMenuIcon: boolean;
  backNavigationLabel: string;
  onBackNavigation?: () => void;
  setNavigation: (config: NavigationConfig) => void;
  clearNavigation: () => void;
}

const NavigationContext = createContext<NavigationContextType | undefined>(undefined);

interface NavigationProviderProps {
  children: ReactNode;
}

export const NavigationProvider = ({ children }: NavigationProviderProps) => {
  const [navigationConfig, setNavigationConfig] = useState<NavigationConfig>({});
  const [isRootView, setIsRootView] = useState(true);

  const setNavigation = useCallback((config: NavigationConfig) => {
    setNavigationConfig(config);
    setIsRootView(false);
  }, []);

  const clearNavigation = useCallback(() => {
    setNavigationConfig({});
    setIsRootView(true);
  }, []);

  const value: NavigationContextType = useMemo(
    () => ({
      showMenuIcon: isRootView,
      backNavigationLabel: navigationConfig.navigateLabel || 'Back',
      onBackNavigation: !isRootView ? navigationConfig.onNavigate : undefined,
      setNavigation,
      clearNavigation,
    }),
    [isRootView, navigationConfig.navigateLabel, navigationConfig.onNavigate, setNavigation, clearNavigation]
  );

  return <NavigationContext.Provider value={value}>{children}</NavigationContext.Provider>;
};

export const useNavigation = (config?: NavigationConfig) => {
  const context = useContext(NavigationContext);

  if (context === undefined) {
    throw new Error('useNavigation must be used within a NavigationProvider');
  }

  const { navigateLabel, onNavigate } = config || {};
  const { setNavigation, clearNavigation } = context;

  const onNavigateRef = useRef(onNavigate);

  onNavigateRef.current = onNavigate;

  useEffect(() => {
    if (navigateLabel || onNavigateRef.current) {
      setNavigation({
        navigateLabel,
        onNavigate: onNavigateRef.current,
      });
    }

    return () => {
      clearNavigation();
    };
  }, [clearNavigation, navigateLabel, setNavigation]);

  return context;
};
