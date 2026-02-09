import SearchOutlined from '@mui/icons-material/SearchOutlined';
import { Button, Stack, TextFieldProps } from '@mui/material';
import { Control, FieldPath, FieldValues } from 'react-hook-form';
import { PatternFormatProps } from 'react-number-format';
import { MaskedField } from './MaskedField.component';

interface AbnFieldProps<
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
> extends Omit<PatternFormatProps<TextFieldProps>, 'name' | 'format' | 'onChange'> {
  name: TName;
  control: Control<TFieldValues>;
  onSearch?: () => void;
  showSearchButton?: boolean;
  searchButtonLabel?: string;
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
  searchButtonLabel = 'Search',
  ...rest
}: AbnFieldProps<TFieldValues, TName>) => {
  return (
    <Stack direction={'row'} spacing={3}>
      <MaskedField id={id} control={control} name={name} error={error} format={'## ### ### ###'} fullWidth {...rest} />

      {showSearchButton && (
        <Button
          startIcon={<SearchOutlined fontSize={'small'} />}
          variant={'light'}
          sx={{
            height: 40,
            px: 2,
            py: 1,
            minWidth: 102,
            maxWidth: 160,
            whiteSpace: 'nowrap',
            flexShrink: 0,
          }}
          onClick={onSearch}
        >
          {searchButtonLabel}
        </Button>
      )}
    </Stack>
  );
};
