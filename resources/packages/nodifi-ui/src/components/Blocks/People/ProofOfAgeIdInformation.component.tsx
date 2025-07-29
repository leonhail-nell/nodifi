import { Box, TextField, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';
import { IdInformationSchemaType } from '../../../schemas';
import { LayoutGrid, LayoutGridProps } from '../../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { StateAutocompleteField } from '../../Forms/StateAutocompleteField.component';

export const ProofOfAgeIdInformation = ({ breakPoints = { xs: 12, sm: 6, md: 3 }, ...rest }: LayoutGridProps) => {
  const {
    control,
    formState: { errors },
    register,
  } = useFormContext<{ idInformation: IdInformationSchemaType }>();

  return (
    <Box data-testid={'proof-of-age-information-section'}>
      <Box marginBottom={1}>
        <Typography variant="h6">Proof of Age Card</Typography>
      </Box>

      <LayoutGrid container columnSpacing={3} breakPoints={breakPoints} {...rest}>
        <FieldWrapper
          fieldId={'proofOfAgeNumber'}
          label={'Card Number'}
          error={!!errors.idInformation?.proofOfAge?.number}
          errorMessage={errors.idInformation?.proofOfAge?.number?.message}
          renderField={(error) => (
            <TextField id={'proofOfAgeNumber'} error={error} {...register('idInformation.proofOfAge.number')} />
          )}
        />

        <FieldWrapper
          fieldId={'proofOfAgeState'}
          label={'Issuing State'}
          error={!!errors.idInformation?.proofOfAge?.state}
          errorMessage={errors.idInformation?.proofOfAge?.state?.message}
          renderField={(error) => (
            <StateAutocompleteField control={control} name="idInformation.proofOfAge.state" error={error} />
          )}
        />
      </LayoutGrid>
    </Box>
  );
};
