import { FormControlLabel, FormGroup, Stack, Typography } from '@mui/material';
import { useFormContext, useWatch } from 'react-hook-form';
import { EditPersonDetailsSchemaType, IdInformationSchemaType } from '../../../schemas';
import { CheckboxField } from '../../Forms/CheckboxField.component';
import { DriversLicenceIdInformation } from './DriversLicenceIdInformation.component';
import { MedicareIdInformation } from './MedicareIdInformation.component';
import { PassportIdInformation } from './PassportIdInformation.component';
import { ProofOfAgeIdInformation } from './ProofOfAgeIdInformation.component';

type IdInformation = {
  idInformation: IdInformationSchemaType;
};

export const IdInformation = () => {
  const { control } = useFormContext<EditPersonDetailsSchemaType>();
  const hasDriversLicenseInformation = useWatch({
    control,
    name: 'idInformation.driversLicence.hasDriversLicenseInformation',
  });
  const hasMedicareInformation = useWatch({
    control,
    name: 'idInformation.medicare.hasMedicareInformation',
  });
  const hasPassportInformation = useWatch({
    control,
    name: 'idInformation.passport.hasPassportInformation',
  });
  const hasProofOfAgeInformation = useWatch({
    control,
    name: 'idInformation.proofOfAge.hasProofOfAgeInformation',
  });

  return (
    <>
      <Stack spacing={2} marginBottom={1}>
        <Typography variant="h3">ID Information</Typography>

        <FormGroup row sx={{ paddingLeft: 1 }} data-testid={'idInformationOptions'}>
          <FormControlLabel
            label="Drivers Licence"
            control={
              <CheckboxField control={control} name="idInformation.driversLicence.hasDriversLicenseInformation" />
            }
          />
          <FormControlLabel
            label="Medicare"
            control={<CheckboxField control={control} name="idInformation.medicare.hasMedicareInformation" />}
          />
          <FormControlLabel
            label="Passport"
            control={<CheckboxField control={control} name="idInformation.passport.hasPassportInformation" />}
          />
          <FormControlLabel
            label="Proof of Age Card"
            control={<CheckboxField control={control} name="idInformation.proofOfAge.hasProofOfAgeInformation" />}
          />
        </FormGroup>
      </Stack>

      {hasDriversLicenseInformation && <DriversLicenceIdInformation />}

      {hasMedicareInformation && <MedicareIdInformation />}

      {hasPassportInformation && <PassportIdInformation />}

      {hasProofOfAgeInformation && <ProofOfAgeIdInformation />}
    </>
  );
};
