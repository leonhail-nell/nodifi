import { AustraliaPhonePatterns, MaskedPhoneFieldProps } from '@/components';
import { removeNonNumeric } from '@/utils';
import { TextField } from '@mui/material';
import { useCallback } from 'react';
import { Controller, FieldPath, FieldValues } from 'react-hook-form';
import { NumberFormatBase, patternFormatter } from 'react-number-format';

export const MaskedPhoneField = <
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
>({
  control,
  name,
  ...rest
}: MaskedPhoneFieldProps<TFieldValues, TName>) => {
  const applyPatternForInput = useCallback((value: string) => {
    const strippedValue = value.replaceAll(' ', '').replaceAll('+', '');

    if (strippedValue.startsWith('04')) {
      return patternFormatter(strippedValue, { format: AustraliaPhonePatterns.mobileDefault });
    }

    if (strippedValue.startsWith('6') && !strippedValue.startsWith('614')) {
      return patternFormatter(strippedValue, { format: AustraliaPhonePatterns.landlineCountryCode });
    }

    if (strippedValue.startsWith('6') || strippedValue.startsWith('614')) {
      return patternFormatter(strippedValue, { format: AustraliaPhonePatterns.mobileCountryCode });
    }

    return patternFormatter(strippedValue, { format: AustraliaPhonePatterns.landlineDefault });
  }, []);

  return (
    <Controller
      control={control}
      name={name}
      render={({ field: { ref, ...field } }) => (
        <NumberFormatBase
          customInput={TextField}
          inputRef={ref}
          format={applyPatternForInput}
          removeFormatting={removeNonNumeric}
          {...rest}
          {...field}
        />
      )}
    />
  );
};
