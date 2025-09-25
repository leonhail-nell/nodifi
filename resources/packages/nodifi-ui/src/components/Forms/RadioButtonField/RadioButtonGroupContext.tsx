import { createContext, MouseEvent, useContext } from 'react';

type RadioButtonGroupContextProps = {
  onChange?: (event: MouseEvent<HTMLButtonElement>, buttonValue: string) => void;
  value: string;
};

export const RadioButtonGroupContext = createContext<RadioButtonGroupContextProps | null>(null);

export const useRadioButtonGroupContext = () => {
  const context = useContext(RadioButtonGroupContext) as RadioButtonGroupContextProps | null;

  if (!context) {
    throw new Error('useRadioButtonGroupContext must be used within a RadioButtonGroupProvider');
  }

  return context;
};
