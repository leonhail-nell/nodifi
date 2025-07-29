import { Box, ToggleButton, Typography } from '@mui/material';
import { NodifiEnumValuesMedicareColourOfCard } from '@nodifi/types';
import { useFormContext } from 'react-hook-form';
import { IdInformationSchemaType } from '../../../schemas';
import { LayoutGrid, LayoutGridProps } from '../../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedNumberField } from '../../Forms/MaskedNumberField.component';
import { MonthYearField } from '../../Forms/MonthYearField.component';
import { ToggleButtonField } from '../../Forms/ToggleButtonField.component';

export const MedicareIdInformation = ({ breakPoints = { xs: 12, sm: 6, md: 3 }, ...rest }: LayoutGridProps) => {
  const {
    control,
    formState: { errors },
  } = useFormContext<{ idInformation: IdInformationSchemaType }>();

  return (
    <Box data-testid={'medicare-information-section'}>
      <Box marginBottom={1}>
        <Typography variant="h6">Medicare</Typography>
      </Box>

      <LayoutGrid container columnSpacing={3} breakPoints={breakPoints} {...rest}>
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
          renderField={(error, id) => (
            <MonthYearField id={id} name={'idInformation.medicare.expiryDate'} control={control} error={error} isCard />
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
