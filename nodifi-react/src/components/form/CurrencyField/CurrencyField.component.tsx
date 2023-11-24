import { defaultCurrencyOptions } from '@/utils/masks';
import { maskitoNumberOptionsGenerator } from '@maskito/kit';
import { useMaskito } from '@maskito/react';
import { InputAdornment, TextField } from '@mui/material';
import useMergedRef from '@react-hook/merged-ref';
import { merge } from 'lodash';
import { ChangeEvent, Ref, forwardRef } from 'react';
import { CurrencyFieldProps } from './CurrencyField.types';

export const CurrencyField = forwardRef(({ currencyOptions, ...rest }: CurrencyFieldProps, ref: Ref<HTMLElement>) => {
  const maskInputRef = useMaskito({
    options: maskitoNumberOptionsGenerator(merge(defaultCurrencyOptions, currencyOptions)),
  });

  const mergedRef = useMergedRef(maskInputRef, ref);

  return (
    <TextField
      {...rest}
      ref={mergedRef}
      placeholder={rest.placeholder ?? '0.00'}
      onInput={(e: ChangeEvent<HTMLInputElement>) => rest.onChange?.(e)}
      InputProps={{
        startAdornment: <InputAdornment position="start">$</InputAdornment>,
        inputProps: { style: { textAlign: 'right' } },
      }}
    />
  );
});
