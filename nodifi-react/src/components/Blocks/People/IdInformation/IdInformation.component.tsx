import {
  DriversLicenceIdInformation,
  MedicareIdInformation,
  PassportIdInformation,
  ProofOfAgeIdInformation,
} from '@/components';
import { Checkbox, FormControlLabel, FormGroup, Stack, Typography } from '@mui/material';
import { IdInformationSchemaType } from './IdInformation.schema';
import { IdInformationProps } from './IdInformation.types';

export type IdInformation = {
  idInformation: IdInformationSchemaType;
};

export const IdInformation = ({ state, stateSetter }: IdInformationProps) => {
  return (
    <>
      <Stack spacing={2} marginBottom={1}>
        <Typography variant="h3">ID Information</Typography>

        <FormGroup row sx={{ paddingLeft: 1 }}>
          <FormControlLabel
            control={
              <Checkbox
                checked={state.driversLicence}
                onChange={(e) => {
                  stateSetter({ ...state, driversLicence: e.target.checked });
                }}
                name="driversLicence"
              />
            }
            label="Drivers License"
          />
          <FormControlLabel
            control={
              <Checkbox
                checked={state.medicare}
                onChange={(e) => {
                  stateSetter({ ...state, medicare: e.target.checked });
                }}
                name="medicare"
              />
            }
            label="Medicare"
          />
          <FormControlLabel
            control={
              <Checkbox
                checked={state.passport}
                onChange={(e) => {
                  stateSetter({ ...state, passport: e.target.checked });
                }}
                name="passport"
              />
            }
            label="Passport"
          />
          <FormControlLabel
            control={
              <Checkbox
                checked={state.proofOfAge}
                onChange={(e) => {
                  stateSetter({ ...state, proofOfAge: e.target.checked });
                }}
                name="proofOfAge"
              />
            }
            label="Proof of Age Card"
          />
        </FormGroup>
      </Stack>

      {state.driversLicence && <DriversLicenceIdInformation />}

      {state.medicare && <MedicareIdInformation />}

      {state.passport && <PassportIdInformation />}

      {state.proofOfAge && <ProofOfAgeIdInformation />}
    </>
  );
};
