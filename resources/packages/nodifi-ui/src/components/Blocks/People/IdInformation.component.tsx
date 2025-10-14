import { FormControlLabel, FormGroup, Stack, Typography } from '@mui/material';
import { NodifiInsights } from '@nodifi/insights';
import { InsightsEnumsInsightType, NodifiEnumValuesState } from '@nodifi/types';
import { useFormContext, useWatch } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { useFeatureAccess } from '../../../hooks';
import { EditPersonDetailsSchemaType } from '../../../schemas';
import { InsightsThemeProvider } from '../../../themes';
import { CheckboxField } from '../../Forms/CheckboxField.component';
import { DriversLicenceIdInformation } from './DriversLicenceIdInformation.component';
import { MedicareIdInformation } from './MedicareIdInformation.component';
import { PassportIdInformation } from './PassportIdInformation.component';
import { ProofOfAgeIdInformation } from './ProofOfAgeIdInformation.component';

export const IdInformation = () => {
  const { application, person } = useParams();
  const { isAccessible } = useFeatureAccess();
  const { control, setValue } = useFormContext<EditPersonDetailsSchemaType>();

  const showDriversLicenceFields = useWatch({
    control,
    name: 'idInformation.driversLicence.hasDriversLicenseInformation',
  });

  const showMedicareFields = useWatch({
    control,
    name: 'idInformation.medicare.hasMedicareInformation',
  });

  const showPassportFields = useWatch({
    control,
    name: 'idInformation.passport.hasPassportInformation',
  });

  const showProofOfAgeFields = useWatch({
    control,
    name: 'idInformation.proofOfAge.hasProofOfAgeInformation',
  });

  return (
    <>
      <Stack spacing={2} marginBottom={1}>
        <Typography variant="h3">ID Information</Typography>

        {isAccessible('applicationInsights') && (
          <InsightsThemeProvider>
            <NodifiInsights
              tooltip={'ID insights from Equifax Data'}
              application={application}
              filter={(insight) => insight?.forId === person}
              config={[
                {
                  type: InsightsEnumsInsightType.DriversLicence,
                  label: 'Drivers Licence',
                  onAccept: () => setValue('idInformation.driversLicence.hasDriversLicenseInformation', true),
                  items: [
                    {
                      label: 'Licence Number',
                      fieldId: 'licenceNumber',
                      onAccept: (value) =>
                        setValue('idInformation.driversLicence.licenceNumber', value.toString(), { shouldDirty: true }),
                    },
                    {
                      label: 'Expiry Date',
                      fieldId: 'expiryDate',
                      onAccept: (value) =>
                        setValue('idInformation.driversLicence.expiryDate', new Date(value), { shouldDirty: true }),
                    },
                    {
                      label: 'Issuing State',
                      fieldId: 'state',
                      onAccept: (value) =>
                        setValue(
                          'idInformation.driversLicence.state',
                          Object.values(NodifiEnumValuesState).find((state) => state === value) || null,
                          { shouldDirty: true }
                        ),
                    },
                    {
                      label: 'Card Number',
                      fieldId: 'cardNumber',
                      onAccept: (value) =>
                        setValue('idInformation.driversLicence.cardNumber', value.toString(), { shouldDirty: true }),
                    },
                  ],
                },
              ]}
            />
          </InsightsThemeProvider>
        )}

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

      {showDriversLicenceFields && <DriversLicenceIdInformation />}
      {showMedicareFields && <MedicareIdInformation />}
      {showPassportFields && <PassportIdInformation />}
      {showProofOfAgeFields && <ProofOfAgeIdInformation />}
    </>
  );
};
