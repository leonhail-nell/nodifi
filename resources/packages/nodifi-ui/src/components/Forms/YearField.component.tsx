import { FieldPath, FieldValues } from 'react-hook-form';
import { MaskedField, MaskedFieldProps } from './MaskedField.component';

export const YearField = <
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
>(
  props: Omit<MaskedFieldProps<TFieldValues, TName>, 'format'>
) => {
  return (
    <MaskedField
      format={'####'}
      slotProps={{
        htmlInput: {
          inputMode: 'number',
        },
      }}
      {...props}
    />
  );
};
