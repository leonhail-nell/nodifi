import { Stack } from '@mui/material';
import { MouseEvent, ReactElement, useCallback, useMemo } from 'react';
import { CheckButtonGroupContext } from './CheckButtonGroupContext';

export type CheckButtonGroupProps = {
  onChange?: (event: MouseEvent<HTMLButtonElement>, value: string[]) => void;
  value: string[];
  children: ReactElement[] | ReactElement;
};

export const CheckButtonGroup = ({ value, onChange, children }: CheckButtonGroupProps) => {
  const handleChange = useCallback(
    (event: MouseEvent<HTMLButtonElement>, buttonValue: string) => {
      if (!onChange) {
        return;
      }

      let newValue = [];

      if (value.includes(buttonValue)) {
        newValue = value.filter((v) => v !== buttonValue);
      } else {
        newValue = [...value, buttonValue];
      }

      onChange(event, newValue);
    },
    [onChange, value]
  );

  const context = useMemo(
    () => ({
      onChange: handleChange,
      value,
    }),
    [handleChange, value]
  );

  return (
    <CheckButtonGroupContext.Provider value={context}>
      <Stack spacing={3} direction={{ xs: 'column', sm: 'row' }}>
        {children}
      </Stack>
    </CheckButtonGroupContext.Provider>
  );
};
