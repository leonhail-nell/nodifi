import { ToggleButtonGroup } from '@mui/material';
import { ComponentPropsWithRef } from 'react';
import { Control, FieldPath, FieldValues } from 'react-hook-form';

export interface ToggleButtonFieldProps<
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
> extends ComponentPropsWithRef<typeof ToggleButtonGroup> {
  name: TName;
  clearable?: boolean;
  control: Control<TFieldValues>;
}
