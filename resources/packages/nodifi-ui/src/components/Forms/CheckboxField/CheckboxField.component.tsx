import { Checkbox } from '@mui/material';
import { Control, Controller, FieldPath, FieldValues } from 'react-hook-form';

export type CheckboxFieldProps<
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
> = {
  name: TName;
  control: Control<TFieldValues>;
};

export const CheckboxField = <
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
>({
  control,
  name,
}: CheckboxFieldProps<TFieldValues, TName>) => {
  return (
    <Controller
      name={name}
      control={control}
      render={({ field: { ref, value, ...rest } }) => <Checkbox {...rest} checked={value} inputRef={ref} />}
    />
  );
};
