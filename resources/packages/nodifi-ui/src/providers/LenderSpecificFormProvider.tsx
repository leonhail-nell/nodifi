import { ReactElement, ReactNode, createContext, useContext, useMemo } from 'react';

export interface LenderSpecificFormProviderContext {
  displayValidation: boolean;
}

export interface LenderSpecificFormProviderProps {
  children: ReactNode;
  displayValidation: boolean;
}

const defaultLenderSpecificFormProviderContext: LenderSpecificFormProviderContext = {
  displayValidation: false,
};

const LenderSpecificFormContext = createContext<LenderSpecificFormProviderContext>(
  defaultLenderSpecificFormProviderContext
);

export const LenderSpecificFormProvider = ({
  children,
  displayValidation,
}: LenderSpecificFormProviderProps): ReactElement => {
  const contextValue = useMemo(() => ({ displayValidation }), [displayValidation]);

  return <LenderSpecificFormContext.Provider value={contextValue}>{children}</LenderSpecificFormContext.Provider>;
};

export const useLenderSpecificFormProviderContext = () => {
  const context = useContext(LenderSpecificFormContext);

  if (!context) {
    throw new Error('useLenderSpecificFormProviderContext must be used within a LenderSpecificFormProvider.');
  }

  return context;
};
