import { MaskedPhoneFieldProps } from '@/components';
import { formatPhoneWithPattern, removeNonNumeric } from '@/utils';
import { TextField } from '@mui/material';
import { Controller, FieldPath, FieldValues } from 'react-hook-form';
import { NumberFormatBase } from 'react-number-format';

export const MaskedPhoneField = <
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
>({
  control,
  name,
  onChange,
  ...rest
}: MaskedPhoneFieldProps<TFieldValues, TName>) => {
  return (
    <Controller
      control={control}
      name={name}
      render={({ field: { ref, onChange: setFormState, ...field } }) => (
        <NumberFormatBase
          customInput={TextField}
          format={formatPhoneWithPattern}
          inputRef={ref}
          onChange={(e) => {
            onChange?.(removeNonNumeric(e.target.value));
            setFormState(removeNonNumeric(e.target.value));
          }}
          {...field}
          {...rest}
        />
      )}
    />
  );
};
