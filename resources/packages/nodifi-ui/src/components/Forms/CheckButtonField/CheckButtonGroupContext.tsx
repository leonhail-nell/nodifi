import { MouseEvent, createContext, useContext } from 'react';

export interface ICheckButtonGroupContext {
  onChange?: (event: MouseEvent<HTMLButtonElement>, buttonValue: string) => void;
  value: string[];
}

export const CheckButtonGroupContext = createContext<ICheckButtonGroupContext | null>(null);

export const useCheckButtonGroupContext = () => {
  const context = useContext(CheckButtonGroupContext) as ICheckButtonGroupContext | null;

  if (!context) {
    throw new Error('useCheckButtonGroupContext must be used within a CheckButtonGroupProvider');
  }

  return context;
};
