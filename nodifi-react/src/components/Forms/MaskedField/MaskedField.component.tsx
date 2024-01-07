import { MaskedFieldProps } from '@/components';
import { TextField } from '@mui/material';
import { Controller, FieldPath, FieldValues } from 'react-hook-form';
import { PatternFormat } from 'react-number-format';

export const MaskedField = <
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
>({
  control,
  name,
  ...rest
}: MaskedFieldProps<TFieldValues, TName>) => {
  return (
    <Controller
      control={control}
      name={name}
      render={({ field: { ref, ...field } }) => (
        <PatternFormat customInput={TextField} inputRef={ref} {...field} {...rest} />
      )}
    />
  );
};
