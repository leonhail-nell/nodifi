import { ReactElement, ReactNode, createContext, useContext, useMemo } from 'react';

export interface LenderSpecificFormProviderContext {
  hasSavedChanges: boolean;
}

export interface LenderSpecificFormProviderProps {
  children: ReactNode;
  hasSavedChanges: boolean;
}

const defaultLenderSpecificFormProviderContext: LenderSpecificFormProviderContext = {
  hasSavedChanges: false,
};

const LenderSpecificFormContext = createContext<LenderSpecificFormProviderContext>(
  defaultLenderSpecificFormProviderContext
);

export const LenderSpecificFormProvider = ({
  children,
  hasSavedChanges,
}: LenderSpecificFormProviderProps): ReactElement => {
  const contextValue = useMemo(() => ({ hasSavedChanges }), [hasSavedChanges]);

  return <LenderSpecificFormContext.Provider value={contextValue}>{children}</LenderSpecificFormContext.Provider>;
};

export const useLenderSpecificFormProviderContext = () => {
  const context = useContext(LenderSpecificFormContext);

  if (!context) {
    throw new Error('useLenderSpecificFormProviderContext must be used within a LenderSpecificFormProvider.');
  }

  return context;
};
