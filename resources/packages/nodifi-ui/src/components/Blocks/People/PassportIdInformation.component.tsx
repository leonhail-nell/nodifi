import { Autocomplete, Box, TextField, Typography } from '@mui/material';
import { NodifiEnumValuesCountry } from '@nodifi/types';
import { Controller, useFormContext } from 'react-hook-form';
import { DateFormat } from '../../../constants';
import { IdInformationSchemaType } from '../../../schemas';
import { LayoutGrid, LayoutGridProps } from '../../common/LayoutGrid/LayoutGrid';
import { DatePickerField } from '../../Forms/DatePickerField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
export const PassportIdInformation = ({ breakPoints = { xs: 12, sm: 6, md: 3 }, ...rest }: LayoutGridProps) => {
  const {
    control,
    formState: { errors },
    register,
    watch,
  } = useFormContext<{ idInformation: IdInformationSchemaType }>();

  const passportIssueDate = watch('idInformation.passport.issueDate');

  return (
    <Box data-testid={'passport-information-section'}>
      <Box marginBottom={1}>
        <Typography variant="h6">Passport</Typography>
      </Box>

      <LayoutGrid container columnSpacing={3} breakPoints={breakPoints} {...rest}>
        <FieldWrapper
          fieldId={'passportNumber'}
          label={'Passport Number'}
          error={!!errors.idInformation?.passport?.number}
          errorMessage={errors.idInformation?.message}
          renderField={(error) => (
            <TextField id={'passportNumber'} error={error} {...register('idInformation.passport.number')} />
          )}
        />

        <FieldWrapper
          fieldId={'countryOfIssue'}
          label={'Country of Issue'}
          error={!!errors.idInformation?.passport?.countryOfIssue}
          errorMessage={errors.idInformation?.passport?.countryOfIssue?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name="idInformation.passport.countryOfIssue"
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id="countryOfIssue"
                  onChange={(_, data) => {
                    onChange(data);
                  }}
                  value={value ?? null}
                  options={Object.values(NodifiEnumValuesCountry)}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />

        <FieldWrapper
          fieldId={'passportIssueDate'}
          label={'Issue Date'}
          error={!!errors.idInformation?.passport?.issueDate}
          errorMessage={errors.idInformation?.passport?.issueDate?.message}
          renderField={(error) => (
            <DatePickerField
              id={'passportIssueDate'}
              control={control}
              name={'idInformation.passport.issueDate'}
              format={DateFormat.DAY_MONTH_YEAR}
              maxDate={new Date()}
              error={error}
            />
          )}
        />

        <FieldWrapper
          fieldId={'passportExpiryDate'}
          label={'Expiry Date'}
          error={!!errors.idInformation?.passport?.expiryDate}
          errorMessage={errors.idInformation?.passport?.expiryDate?.message}
          renderField={(error) => (
            <DatePickerField
              id={'passportExpiryDate'}
              control={control}
              name={'idInformation.passport.expiryDate'}
              format={DateFormat.DAY_MONTH_YEAR}
              minDate={passportIssueDate}
              error={error}
            />
          )}
        />
      </LayoutGrid>
    </Box>
  );
};
