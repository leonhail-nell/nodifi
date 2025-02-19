import {
  DriversLicenceIdInformation,
  IdInformationProps,
  IdInformationState,
  MedicareIdInformation,
  PassportIdInformation,
  ProofOfAgeIdInformation,
} from '@/components';
import { EditPersonDetailsSchemaType, IdInformationSchemaType } from '@/schemas';
import { Checkbox, FormControlLabel, FormGroup, Stack, Typography } from '@mui/material';
import { useCallback } from 'react';
import { useFormContext } from 'react-hook-form';

export type IdInformation = {
  idInformation: IdInformationSchemaType;
};

export const IdInformation = ({ state, stateSetter }: IdInformationProps) => {
  const { setValue, getValues } = useFormContext<EditPersonDetailsSchemaType>();

  const handleChange = useCallback(
    (data: IdInformationState) => {
      setValue('idInformation.proofOfAge.number', `${getValues('idInformation.proofOfAge.number')} `, {
        shouldDirty: true,
      });
      stateSetter(data);
    },
    [stateSetter, getValues, setValue]
  );

  return (
    <>
      <Stack spacing={2} marginBottom={1}>
        <Typography variant="h3">ID Information</Typography>

        <FormGroup row sx={{ paddingLeft: 1 }} data-testid={'idInformationOptions'}>
          <FormControlLabel
            control={
              <Checkbox
                checked={state.driversLicence}
                onChange={(e) => {
                  handleChange({ ...state, driversLicence: e.target.checked });
                }}
                name="driversLicence"
              />
            }
            label="Drivers Licence"
          />
          <FormControlLabel
            control={
              <Checkbox
                checked={state.medicare}
                onChange={(e) => {
                  handleChange({ ...state, medicare: e.target.checked });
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
                  handleChange({ ...state, passport: e.target.checked });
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
                  handleChange({ ...state, proofOfAge: e.target.checked });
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
