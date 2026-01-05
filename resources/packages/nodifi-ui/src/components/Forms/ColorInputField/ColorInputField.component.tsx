import { InputAdornment, OutlinedInput, OutlinedInputProps } from '@mui/material';
import { ChangeEvent, forwardRef, useCallback } from 'react';
import { ColorInputFallbackColor } from '../../../constants';
import { ColorInputButton } from './ColorInputButton.component';

interface ColorInputFieldProps extends Omit<
  OutlinedInputProps,
  'onChange' | 'select' | 'type' | 'multiline' | 'defaultValue'
> {
  value: string;
  onChange?: (value: string) => void;
}

export const ColorInputField = forwardRef<HTMLDivElement | null, ColorInputFieldProps>(
  ({ value, onChange, ...rest }: ColorInputFieldProps, ref) => {
    const handleChangeColor = useCallback(
      (event: ChangeEvent<HTMLInputElement | HTMLTextAreaElement>) => {
        const newColorValue = event.target.value;

        onChange?.(newColorValue);
      },
      [onChange]
    );

    const handleChangeInput = useCallback(
      (event: ChangeEvent<HTMLInputElement | HTMLTextAreaElement>) => {
        const newInputValue = event.target.value;

        if (!newInputValue || newInputValue === '') {
          onChange?.(ColorInputFallbackColor);
        } else {
          onChange?.(newInputValue);
        }
      },
      [onChange]
    );

    return (
      <OutlinedInput
        ref={ref}
        fullWidth
        inputProps={{
          maxLength: 7,
        }}
        value={value}
        onChange={handleChangeInput}
        startAdornment={
          <InputAdornment position={'start'}>
            <ColorInputButton value={value} onChange={handleChangeColor} />
          </InputAdornment>
        }
        sx={{
          paddingLeft: '1px',
        }}
        {...rest}
      />
    );
  }
);

ColorInputField.displayName = 'ColorInputField';
