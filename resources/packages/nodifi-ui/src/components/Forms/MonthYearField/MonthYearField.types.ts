import { DesktopDatePicker } from '@mui/x-date-pickers';
import { DesktopOnlyPickerProps } from '@mui/x-date-pickers/internals';
import { ComponentPropsWithoutRef } from 'react';
import { Control, FieldPath, FieldValues } from 'react-hook-form';

export interface MonthYearFieldProps<
  TDate,
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
> extends ComponentPropsWithoutRef<typeof DesktopDatePicker>,
    DesktopOnlyPickerProps<TDate> {
  name: TName;
  control: Control<TFieldValues>;
  error?: boolean;
  id?: string;
  isCard?: boolean;
}
