import SearchOutlined from '@mui/icons-material/SearchOutlined';
import { Button, Stack, TextFieldProps } from '@mui/material';
import { Control, FieldPath, FieldValues } from 'react-hook-form';
import { PatternFormatProps } from 'react-number-format';
import { MaskedField } from './MaskedField.component';

export interface AbnFieldProps<
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
> extends Omit<PatternFormatProps<TextFieldProps>, 'name' | 'format' | 'onChange'> {
  name: TName;
  control: Control<TFieldValues>;
  onSearch?: () => void;
  showSearchButton?: boolean;
}

export const AbnField = <
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
>({
  id,
  control,
  name,
  error,
  onSearch,
  showSearchButton = true,
  ...rest
}: AbnFieldProps<TFieldValues, TName>) => {
  return (
    <Stack direction={'row'} spacing={3}>
      <MaskedField id={id} control={control} name={name} error={error} format={'## ### ### ###'} fullWidth {...rest} />

      {showSearchButton && (
        <Button
          startIcon={<SearchOutlined fontSize={'small'} />}
          variant={'light'}
          sx={{ height: 40, px: 2, py: 1, minWidth: 102 }}
          onClick={onSearch}
        >
          Search
        </Button>
      )}
    </Stack>
  );
};
