import { LayoutGrid } from '@/components';
import { AustralianMobilePatterns } from '@/constants';
import { CreateSmsSchemaType } from '@/schemas';
import { isValidAustralianMobileNumberPrefix } from '@/utils';
import { KeyboardReturn } from '@mui/icons-material';
import {
  Autocomplete,
  FilterOptionsState,
  ListItemButton,
  ListItemText,
  Stack,
  TextField,
  Typography,
  createFilterOptions,
} from '@mui/material';
import { memo, useCallback } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { patternFormatter } from 'react-number-format';

export interface CreateSmsContactDetailsProps {
  recipients: App.SMS.Data.Responses.RecipientData[];
  senderId: string;
}

const RecipientOption = memo(({ option, ...props }: { option: App.SMS.Data.Responses.RecipientData }) => {
  const isCustomRecipientOption = option.id === 'other';

  return (
    <ListItemButton {...props}>
      <ListItemText primary={option.name ?? option.mobilePhone} />
      {isCustomRecipientOption && (
        <Stack spacing={1} direction={'row'}>
          <ListItemText primary={'Use Number'} primaryTypographyProps={{ variant: 'button', color: 'info.main' }} />
          <KeyboardReturn color={'info'} sx={{ marginTop: 0.5 }} />
        </Stack>
      )}
    </ListItemButton>
  );
});

export const CreateSmsContactDetails = ({ recipients, senderId }: CreateSmsContactDetailsProps) => {
  const { control, setValue, getValues } = useFormContext<CreateSmsSchemaType>();

  const formatMobile = useCallback((numberInput: string) => {
    const patternForMobileNumber = (value: string): string => {
      if (value.startsWith('+')) {
        return AustralianMobilePatterns.withCountryCode;
      }

      if (value.startsWith('6')) {
        return AustralianMobilePatterns.withCountryCodeNoPlus;
      }

      return AustralianMobilePatterns.default;
    };

    return patternFormatter(numberInput.replaceAll(' ', ''), { format: patternForMobileNumber(numberInput) });
  }, []);

  const removeMobileFormat = useCallback((mobile: string) => {
    return patternFormatter(mobile.replaceAll(' ', ''), { format: AustralianMobilePatterns.noFormatting }).trim();
  }, []);

  const filter = createFilterOptions<App.SMS.Data.Responses.RecipientData>();
  const filterOptions = useCallback(
    (
      options: App.SMS.Data.Responses.RecipientData[],
      params: FilterOptionsState<App.SMS.Data.Responses.RecipientData>
    ) => {
      const filtered = filter(options, params);

      if (isValidAustralianMobileNumberPrefix(params.inputValue)) {
        filtered.push({
          id: 'other',
          name: null,
          mobilePhone: formatMobile(params.inputValue),
        });
      }

      return filtered;
    },
    [filter, formatMobile]
  );

  return (
    <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6 }}>
      <Stack spacing={2} direction={'row'} alignItems={'center'}>
        <Typography variant={'small'} fontWeight={600}>
          To:
        </Typography>
        <Controller
          control={control}
          name={'recipientId'}
          render={({ field: { ref, onChange, value, ...field } }) => (
            <Autocomplete
              id={'recipient'}
              fullWidth
              noOptionsText={'No recipients found'}
              onChange={(_, data) => {
                if (data?.id === 'other') {
                  setValue('mobileNumber', removeMobileFormat(data?.mobilePhone ?? ''));
                }

                onChange(data?.id ?? '');
              }}
              value={
                value === 'other'
                  ? { id: 'other', name: null, mobilePhone: formatMobile(getValues('mobileNumber')) }
                  : recipients.find((o) => o.id === value) ?? null
              }
              options={recipients ?? []}
              isOptionEqualToValue={(option, value) => option.id === value.id}
              getOptionLabel={(option) =>
                option.name ? `${option.name} or ${formatMobile(option.mobilePhone)}` : formatMobile(option.mobilePhone)
              }
              renderInput={(params) => (
                <TextField
                  {...params}
                  {...field}
                  InputProps={{ ...params.InputProps, disableUnderline: true }}
                  inputRef={ref}
                  variant={'standard'}
                />
              )}
              renderOption={(props, option) => <RecipientOption {...props} key={option.id} option={option} />}
              filterOptions={(options, params) => filterOptions(options, params)}
              selectOnFocus
              clearOnBlur
              filterSelectedOptions
            />
          )}
        />
      </Stack>

      <Stack spacing={2} direction={'row'} alignItems={'center'}>
        <Typography variant={'small'} fontWeight={600}>
          From:
        </Typography>
        <Typography>{senderId}</Typography>
      </Stack>
    </LayoutGrid>
  );
};
