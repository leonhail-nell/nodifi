import { MouseEvent, createContext, useContext } from 'react';

export type CheckButtonGroupContext = {
  onChange?: (event: MouseEvent<HTMLButtonElement>, buttonValue: string) => void;
  value: string[];
};

export const CheckButtonGroupContext = createContext<CheckButtonGroupContext | null>(null);

export const useCheckButtonGroupContext = () => {
  const context = useContext(CheckButtonGroupContext) as CheckButtonGroupContext | null;

  if (!context) {
    throw new Error('useCheckButtonGroupContext must be used within a CheckButtonGroupProvider');
  }

  return context;
};
