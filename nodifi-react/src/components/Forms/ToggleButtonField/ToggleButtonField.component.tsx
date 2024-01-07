import { ToggleButtonGroup } from '@mui/material';
import { Controller, FieldPath, FieldValues } from 'react-hook-form';
import { ToggleButtonFieldProps } from './ToggleButtonField.types';

export const ToggleButtonField = <
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
>({
  control,
  name,
  children,
}: ToggleButtonFieldProps<TFieldValues, TName>) => {
  return (
    <Controller
      control={control}
      name={name}
      render={({ field: { onChange, ...field } }) => (
        <ToggleButtonGroup
          onChange={(_e, d) => {
            if (d === null) return undefined;
            onChange(d);
          }}
          fullWidth
          exclusive
          {...field}
        >
          {children}
        </ToggleButtonGroup>
      )}
    />
  );
};
