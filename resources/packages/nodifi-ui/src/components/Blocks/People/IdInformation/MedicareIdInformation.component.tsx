import { FieldWrapper, LayoutGrid, MaskedNumberField, ToggleButtonField } from '@/components';
import { DateFormat } from '@/constants';
import { IdInformationSchemaType } from '@/schemas';
import { NodifiEnumValuesMedicareColourOfCard } from '@/types/enums';
import { Box, ToggleButton, Typography } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { Controller, useFormContext } from 'react-hook-form';

export const MedicareIdInformation = () => {
  const {
    control,
    formState: { errors },
  } = useFormContext<{ idInformation: IdInformationSchemaType }>();

  return (
    <Box data-testid={'medicare-information-section'}>
      <Box marginBottom={1}>
        <Typography variant="h6">Medicare</Typography>
      </Box>

      <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
        <FieldWrapper
          fieldId={'medicareNumber'}
          label={'Medicare Number'}
          error={!!errors.idInformation?.medicare?.number}
          errorMessage={errors.idInformation?.medicare?.number?.message}
          renderField={(error) => (
            <MaskedNumberField
              id={'medicareNumber'}
              control={control}
              name="idInformation.medicare.number"
              error={error}
              thousandSeparator={false}
              allowLeadingZeros
              maxAllowedLength={10}
              leftAligned={true}
            />
          )}
        />

        <FieldWrapper
          fieldId={'medicareCardPosition'}
          label={'Position on Card'}
          error={!!errors.idInformation?.medicare?.cardPosition}
          errorMessage={errors.idInformation?.medicare?.cardPosition?.message}
          renderField={(error) => (
            <MaskedNumberField
              control={control}
              allowLeadingZeros={false}
              name="idInformation.medicare.cardPosition"
              id={'medicareCardPosition'}
              maxValue={9}
              error={error}
              leftAligned={true}
            />
          )}
        />

        <FieldWrapper
          fieldId={'medicareExpiryDate'}
          label={'Expiry Date'}
          error={!!errors.idInformation?.medicare?.expiryDate}
          errorMessage={errors.idInformation?.medicare?.expiryDate?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name="idInformation.medicare.expiryDate"
              render={({ field: { value, onChange, ...field } }) => (
                <DesktopDatePicker
                  format={DateFormat.DAY_MONTH_YEAR}
                  value={value ?? null}
                  onChange={(value) => {
                    onChange(value);
                  }}
                  {...field}
                  slotProps={{
                    textField: { error, id: 'medicareExpiryDate' },
                  }}
                />
              )}
            />
          )}
        />

        <FieldWrapper
          fieldId={'cardType'}
          label={'Colour of Card'}
          error={!!errors.idInformation?.medicare?.cardType}
          errorMessage={errors.idInformation?.medicare?.cardType?.message}
          renderField={() => (
            <ToggleButtonField id="cardType" name="idInformation.medicare.cardType" control={control}>
              {Object.values(NodifiEnumValuesMedicareColourOfCard).map((value) => (
                <ToggleButton key={value} value={value}>
                  {value}
                </ToggleButton>
              ))}
            </ToggleButtonField>
          )}
        />
      </LayoutGrid>
    </Box>
  );
};
