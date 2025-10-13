import { Stack, StackProps } from '@mui/material';
import { MouseEvent, ReactElement, useCallback, useMemo } from 'react';
import { RadioButtonGroupContext } from './RadioButtonGroupContext';

export type RadioButtonGroupProps = {
  onChange?: (event: MouseEvent<HTMLButtonElement>, value: string) => void;
  value: string;
  children: ReactElement[] | ReactElement;
  sx?: StackProps['sx'];
};

export const RadioButtonGroup = ({ value, onChange, children, sx }: RadioButtonGroupProps) => {
  const handleChange = useCallback(
    (event: MouseEvent<HTMLButtonElement>, buttonValue: string) => {
      if (!onChange) {
        return;
      }

      onChange(event, buttonValue);
    },
    [onChange]
  );

  const context = useMemo(
    () => ({
      onChange: handleChange,
      value,
    }),
    [handleChange, value]
  );

  return (
    <RadioButtonGroupContext.Provider value={context}>
      <Stack spacing={1} direction={'column'} sx={sx}>
        {children}
      </Stack>
    </RadioButtonGroupContext.Provider>
  );
};
