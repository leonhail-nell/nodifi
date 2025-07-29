import { Box, TextField, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';
import { DateFormat } from '../../../constants';
import { IdInformationSchemaType } from '../../../schemas';
import { LayoutGrid, LayoutGridProps } from '../../common/LayoutGrid/LayoutGrid';
import { DatePickerField } from '../../Forms/DatePickerField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { StateAutocompleteField } from '../../Forms/StateAutocompleteField.component';

export const DriversLicenceIdInformation = ({ breakPoints = { xs: 12, sm: 6, md: 3 }, ...rest }: LayoutGridProps) => {
  const {
    control,
    formState: { errors },
    register,
  } = useFormContext<{ idInformation: IdInformationSchemaType }>();

  return (
    <Box data-testid={'drivers-licence-information-section'}>
      <Box marginBottom={1}>
        <Typography variant="h6">Drivers Licence</Typography>
      </Box>

      <LayoutGrid container columnSpacing={3} breakPoints={breakPoints} {...rest}>
        <FieldWrapper
          fieldId={'licenceNumber'}
          label={'Licence Number'}
          error={!!errors.idInformation?.driversLicence?.licenceNumber}
          errorMessage={errors.idInformation?.message}
          renderField={(error) => (
            <TextField id={'licenceNumber'} error={error} {...register('idInformation.driversLicence.licenceNumber')} />
          )}
        />

        <FieldWrapper
          fieldId={'expiryDate'}
          label={'Expiry Date'}
          error={!!errors.idInformation?.driversLicence?.expiryDate}
          errorMessage={errors.idInformation?.driversLicence?.expiryDate?.message}
          renderField={(error) => (
            <DatePickerField
              id={'expiryDate'}
              control={control}
              name={'idInformation.driversLicence.expiryDate'}
              format={DateFormat.DAY_MONTH_YEAR}
              error={error}
            />
          )}
        />

        <FieldWrapper
          fieldId={'state'}
          label={'Issuing State'}
          error={!!errors.idInformation?.driversLicence?.state}
          errorMessage={errors.idInformation?.driversLicence?.state?.message}
          renderField={(error) => (
            <StateAutocompleteField control={control} name="idInformation.driversLicence.state" error={error} />
          )}
        />

        <FieldWrapper
          fieldId={'cardNumber'}
          label={'Card Number'}
          error={!!errors.idInformation?.driversLicence?.cardNumber}
          errorMessage={errors.idInformation?.driversLicence?.cardNumber?.message}
          renderField={(error) => (
            <TextField id={'cardNumber'} error={error} {...register('idInformation.driversLicence.cardNumber')} />
          )}
        />
      </LayoutGrid>
    </Box>
  );
};
