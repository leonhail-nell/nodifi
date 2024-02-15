import { FieldWrapper, LayoutGrid } from '@/components';
import { NodifiEnumValuesState } from '@/types/enums';
import { Autocomplete, Box, TextField, Typography } from '@mui/material';
import { Controller, useFormContext } from 'react-hook-form';
import { IdInformationSchemaType } from './IdInformation.schema';

export const ProofOfAgeIdInformation = () => {
  const {
    control,
    formState: { errors },
    register,
  } = useFormContext<{ idInformation: IdInformationSchemaType }>();

  return (
    <Box>
      <Box marginBottom={1}>
        <Typography variant="h6">Proof of Age Card</Typography>
      </Box>

      <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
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
          fieldId={'issuingState'}
          label={'Issuing State'}
          error={!!errors.idInformation?.proofOfAge?.issuingState}
          errorMessage={errors.idInformation?.proofOfAge?.issuingState?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name="idInformation.proofOfAge.issuingState"
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id="issuingState"
                  onChange={(_, data) => {
                    onChange(data);
                  }}
                  value={value ?? null}
                  options={Object.values(NodifiEnumValuesState)}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />
      </LayoutGrid>
    </Box>
  );
};
