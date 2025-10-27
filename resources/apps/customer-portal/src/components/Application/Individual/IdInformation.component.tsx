import { ValidatedKeyValue } from '@/components/common/ValidKeyValue.component';
import Add from '@mui/icons-material/Add';
import { Button, List, Stack, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import {
  ApplicationFormsEnumsIdInformationType,
  TypeOfApplicationFormsEnumsIdInformationType,
  TypeOfNodifiEnumValuesCountry,
  TypeOfNodifiEnumValuesState,
} from '@nodifi/types';
import { LayoutGrid } from '@nodifi/ui';
import { IdInformationDrawer } from '@nodifi/ui/src/components/Blocks/People/IdInformationDrawer.component';
import { StyledListItem } from '@nodifi/ui/src/components/common/StyledListItem.component';
import { Modal } from '@nodifi/ui/src/constants';
import { useDeletePersonIdInformation, useModal, useUpdatePerson } from '@nodifi/ui/src/hooks';
import { useNotifications } from '@nodifi/ui/src/providers';
import { EditPersonDetailsSchemaType } from '@nodifi/ui/src/schemas';
import { useCallback, useMemo, useState } from 'react';
import { useFormContext, useWatch } from 'react-hook-form';

export const IdInformation = ({
  applicationId,
  personId,
  driversLicenceState,
  passportCountryOfIssue,
}: {
  applicationId?: string;
  personId?: string;
  driversLicenceState?: TypeOfNodifiEnumValuesState;
  passportCountryOfIssue?: TypeOfNodifiEnumValuesCountry;
}) => {
  const { addNotification } = useNotifications();
  const [isEditing, setIsEditing] = useState(false);
  const [idType, setIdType] = useState<TypeOfApplicationFormsEnumsIdInformationType | null>(null);
  const { control, handleSubmit, resetField } = useFormContext<EditPersonDetailsSchemaType>();
  const [open, close] = useModal(Modal.IdInformationDrawer);
  const [hasDriversLicenseInformation, hasMedicareInformation, hasPassportInformation, hasProofOfAgeInformation] =
    useWatch({
      control,
      name: [
        'idInformation.driversLicence.hasDriversLicenseInformation',
        'idInformation.medicare.hasMedicareInformation',
        'idInformation.passport.hasPassportInformation',
        'idInformation.proofOfAge.hasProofOfAgeInformation',
      ],
    });

  const { mutate: updateIdInformation } = useUpdatePerson({
    onSuccess: () => addNotification({ severity: 'success', title: `Saved ${idType} details` }),
    onError: () => addNotification({ severity: 'error', title: `Error saving ${idType} details` }),
  });
  const { mutate: deleteIdInformation } = useDeletePersonIdInformation();

  const handleDrawerOpen = useCallback(
    (idType: TypeOfApplicationFormsEnumsIdInformationType | null) => {
      setIsEditing(!!idType);
      setIdType(idType);
      open();
    },
    [open]
  );

  const handleDrawerSave = useCallback(() => {
    if (!idType || !applicationId || !personId) {
      return;
    }

    handleSubmit(
      (data) => {
        updateIdInformation({
          application: applicationId,
          person: personId,
          data: { idInformation: { ...data.idInformation } },
        });
        close();
      },
      (error) => console.log('Form errors: ', error)
    )();
  }, [applicationId, close, handleSubmit, idType, personId, updateIdInformation]);

  const handleDrawerDelete = useCallback(() => {
    if (!idType || !applicationId || !personId) {
      return;
    }

    deleteIdInformation(
      {
        application: applicationId,
        person: personId,
        idType,
      },
      {
        onSuccess: () => {
          addNotification({ severity: 'success', title: `Successfully deleted ${idType} details` });
          close();
        },
        onError: () => addNotification({ severity: 'error', title: `Error deleting ${idType} details` }),
      }
    );
  }, [addNotification, applicationId, close, deleteIdInformation, idType, personId]);

  const handleDrawerClose = useCallback(() => {
    setIdType(null);
    resetField('idInformation');
    close();
  }, [close, resetField]);

  const idTypeSelections = useMemo(
    () => [
      {
        id: ApplicationFormsEnumsIdInformationType.DriversLicence,
        label: ApplicationFormsEnumsIdInformationType.DriversLicence,
        value: ApplicationFormsEnumsIdInformationType.DriversLicence,
        disabled: hasDriversLicenseInformation,
      },
      {
        id: ApplicationFormsEnumsIdInformationType.Medicare,
        label: ApplicationFormsEnumsIdInformationType.Medicare,
        value: ApplicationFormsEnumsIdInformationType.Medicare,
        disabled: hasMedicareInformation,
      },
      {
        id: ApplicationFormsEnumsIdInformationType.Passport,
        label: ApplicationFormsEnumsIdInformationType.Passport,
        value: ApplicationFormsEnumsIdInformationType.Passport,
        disabled: hasPassportInformation,
      },
      {
        id: ApplicationFormsEnumsIdInformationType.ProofOfAge,
        label: ApplicationFormsEnumsIdInformationType.ProofOfAge,
        value: ApplicationFormsEnumsIdInformationType.ProofOfAge,
        disabled: hasProofOfAgeInformation,
      },
    ],
    [hasDriversLicenseInformation, hasMedicareInformation, hasPassportInformation, hasProofOfAgeInformation]
  );

  const addIdentificationDisabled = useMemo(
    () => hasDriversLicenseInformation && hasMedicareInformation && hasPassportInformation && hasProofOfAgeInformation,
    [hasDriversLicenseInformation, hasMedicareInformation, hasPassportInformation, hasProofOfAgeInformation]
  );

  const calculatedRecords = useMemo(
    () =>
      Number(hasDriversLicenseInformation) +
      Number(hasMedicareInformation) +
      Number(hasPassportInformation) +
      Number(hasProofOfAgeInformation),
    [hasDriversLicenseInformation, hasMedicareInformation, hasPassportInformation, hasProofOfAgeInformation]
  );

  return (
    <Stack spacing={1.5}>
      <LayoutGrid breakPoints={{ xs: 12, md: 6 }} rowSpacing={2} columnSpacing={3}>
        <Stack spacing={0.5}>
          <Typography variant={'h3'}>ID Information</Typography>
          <Typography color={'textSecondary'}>Please add 2 or more types of identification documents.</Typography>
        </Stack>
        <Stack spacing={0.5} justifyContent={'space-between'} direction={'row'} alignItems={'start'}>
          <ValidatedKeyValue keyText={'Records'} valueText={`${calculatedRecords}`} isValid={calculatedRecords >= 2} />

          <Button
            startIcon={<Add />}
            onClick={() => handleDrawerOpen(null)}
            variant={'contained'}
            disabled={addIdentificationDisabled}
          >
            Identification
          </Button>
        </Stack>
      </LayoutGrid>

      <List disablePadding>
        {hasDriversLicenseInformation && (
          <StyledListItem
            title={
              driversLicenceState
                ? `${t(`adjectives.${driversLicenceState}`, '', { ns: 'state' })} Drivers Licence`
                : 'Drivers Licence'
            }
            onClick={() => handleDrawerOpen(ApplicationFormsEnumsIdInformationType.DriversLicence)}
            sx={{ padding: 2 }}
            isLastRow={!hasPassportInformation && !hasProofOfAgeInformation && !hasMedicareInformation}
          />
        )}
        {hasMedicareInformation && (
          <StyledListItem
            title={'Medicare'}
            onClick={() => handleDrawerOpen(ApplicationFormsEnumsIdInformationType.Medicare)}
            sx={{ padding: 2 }}
            isLastRow={!hasPassportInformation && !hasProofOfAgeInformation}
          />
        )}
        {hasPassportInformation && (
          <StyledListItem
            title={
              passportCountryOfIssue
                ? `${t(`adjectives.${passportCountryOfIssue}`, '', { ns: 'country' })} Passport`
                : 'Passport'
            }
            onClick={() => handleDrawerOpen(ApplicationFormsEnumsIdInformationType.Passport)}
            isLastRow={!hasProofOfAgeInformation}
            sx={{ padding: 2 }}
          />
        )}
        {hasProofOfAgeInformation && (
          <StyledListItem
            title={'Proof of Age Card'}
            onClick={() => handleDrawerOpen(ApplicationFormsEnumsIdInformationType.ProofOfAge)}
            sx={{ padding: 2 }}
            isLastRow
          />
        )}
      </List>
      <IdInformationDrawer
        isEditing={isEditing}
        selectedIdType={idType}
        idTypeSelections={idTypeSelections}
        onSave={handleDrawerSave}
        onDelete={handleDrawerDelete}
        handleClose={handleDrawerClose}
        onTypeSelection={setIdType}
      />
    </Stack>
  );
};
