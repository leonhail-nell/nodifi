import { ColorInputButton, ColorInputFieldProps } from '@/components';
import { ColorInputFallbackColor } from '@/constants';
import { InputAdornment, TextField } from '@mui/material';
import { ChangeEvent, forwardRef, useCallback, useState } from 'react';

export const ColorInputField = forwardRef<HTMLDivElement | null, ColorInputFieldProps>(
  ({ value, onChange, ...rest }: ColorInputFieldProps, ref) => {
    const [inputValue, setInputValue] = useState(value || ColorInputFallbackColor);
    const [currentColor, setCurrentColor] = useState(value || ColorInputFallbackColor);

    const handleChangeColor = useCallback(
      (event: ChangeEvent<HTMLInputElement | HTMLTextAreaElement>) => {
        const newColorValue = event.target.value;

        setInputValue(newColorValue);
        setCurrentColor(newColorValue);
        onChange?.(newColorValue);
      },
      [setInputValue, setCurrentColor, onChange]
    );

    const handleChangeInput = useCallback(
      (event: ChangeEvent<HTMLInputElement | HTMLTextAreaElement>) => {
        const newInputValue = event.target.value;

        if (!newInputValue || newInputValue === '') {
          setInputValue(ColorInputFallbackColor);
          setCurrentColor(ColorInputFallbackColor);
          onChange?.(newInputValue);
        } else {
          setInputValue(newInputValue);
          setCurrentColor(newInputValue);
          onChange?.(newInputValue);
        }
      },
      [setInputValue, setCurrentColor, onChange]
    );

    return (
      <TextField
        ref={ref}
        fullWidth
        value={inputValue}
        onChange={handleChangeInput}
        InputProps={{
          startAdornment: (
            <InputAdornment position={'start'}>
              <ColorInputButton value={currentColor} onChange={handleChangeColor} />
            </InputAdornment>
          ),
        }}
        sx={{
          '&>.MuiInputBase-root': {
            paddingLeft: '1px',
          },
        }}
        {...rest}
      />
    );
  }
);
