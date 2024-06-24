import { MaskedField, MaskedFieldProps } from '@/components';
import { FieldPath, FieldValues } from 'react-hook-form';

export const YearField = <
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
>(
  props: Omit<MaskedFieldProps<TFieldValues, TName>, 'format'>
) => {
  return <MaskedField format={'####'} {...props} />;
};
