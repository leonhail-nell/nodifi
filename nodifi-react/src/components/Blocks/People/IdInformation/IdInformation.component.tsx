import {
  DriversLicenseIdInformation,
  MedicareIdInformation,
  PassportIdInformation,
  ProofOfAgeIdInformation,
} from '@/components';
import { Checkbox, FormControlLabel, FormGroup, Stack, Typography } from '@mui/material';
import { useState } from 'react';
import { useFormContext } from 'react-hook-form';
import { IdInformationSchemaType } from './IdInformation.schema';

export const IdInformation = () => {
  const { resetField } = useFormContext<{ idInformation: IdInformationSchemaType }>();
  const [driversLicense, setDriversLicense] = useState(true);
  const [medicare, setMedicare] = useState(true);
  const [passport, setPassport] = useState(true);
  const [proofOfAge, setProofOfAge] = useState(true);

  return (
    <>
      <Stack spacing={2} marginBottom={1}>
        <Typography variant="h3">ID Information</Typography>

        <FormGroup row sx={{ paddingLeft: 1 }}>
          <FormControlLabel
            control={
              <Checkbox
                checked={driversLicense}
                onChange={(e) => {
                  resetField('idInformation.driversLicense');
                  setDriversLicense(e.target.checked);
                }}
                name="driversLicense"
              />
            }
            label="Drivers License"
          />
          <FormControlLabel
            control={
              <Checkbox
                checked={medicare}
                onChange={(e) => {
                  resetField('idInformation.medicare');
                  setMedicare(e.target.checked);
                }}
                name="medicare"
              />
            }
            label="Medicare"
          />
          <FormControlLabel
            control={
              <Checkbox
                checked={passport}
                onChange={(e) => {
                  resetField('idInformation.passport');
                  setPassport(e.target.checked);
                }}
                name="passport"
              />
            }
            label="Passport"
          />
          <FormControlLabel
            control={
              <Checkbox
                checked={proofOfAge}
                onChange={(e) => {
                  resetField('idInformation.proofOfAge');
                  setProofOfAge(e.target.checked);
                }}
                name="proofOfAge"
              />
            }
            label="Proof of Age Card"
          />
        </FormGroup>
      </Stack>

      {driversLicense && <DriversLicenseIdInformation />}

      {medicare && <MedicareIdInformation />}

      {passport && <PassportIdInformation />}

      {proofOfAge && <ProofOfAgeIdInformation />}
    </>
  );
};
