import Add from '@mui/icons-material/Add';
import Edit from '@mui/icons-material/Edit';
import { Button, IconButton, List, ListItem, ListItemText, Stack, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import {
  ApplicationFormsEnumsIdInformationType,
  TypeOfApplicationFormsEnumsIdInformationType,
  TypeOfNodifiEnumValuesCountry,
  TypeOfNodifiEnumValuesState,
} from '@nodifi/types';
import { memo, useCallback, useMemo, useState } from 'react';
import { useFormContext, useWatch } from 'react-hook-form';
import { Modal } from '../../../constants';
import { useDeletePersonIdInformation, useModal, useUpdatePerson } from '../../../hooks';
import { useNotifications } from '../../../providers';
import { EditPersonDetailsSchemaType } from '../../../schemas';
import { IdInformationDrawer } from './IdInformationDrawer.component';

const IdInformationRow = memo(
  ({ label, onEdit, isLastRow }: { label: string; onEdit: () => void; isLastRow: boolean }) => (
    <ListItem divider={!isLastRow}>
      <ListItemText>
        <Typography variant={'body2'}>{label}</Typography>
      </ListItemText>
      <IconButton size={'small'} onClick={onEdit}>
        <Edit fontSize={'small'} />
      </IconButton>
    </ListItem>
  )
);

export const CustomerIdInformation = ({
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

  return (
    <Stack spacing={1}>
      <Stack spacing={2} justifyContent={'space-between'} direction={'row'} alignItems={'start'}>
        <Stack spacing={1} marginBottom={1}>
          <Typography variant={'h3'}>ID Information</Typography>
          <Typography color={'textSecondary'}>Please add 2 or more types of identification documents.</Typography>
        </Stack>
        <Button
          startIcon={<Add />}
          onClick={() => handleDrawerOpen(null)}
          variant={'contained'}
          disabled={addIdentificationDisabled}
        >
          Identification
        </Button>
      </Stack>

      <List disablePadding>
        {hasDriversLicenseInformation && (
          <IdInformationRow
            label={
              driversLicenceState
                ? `${t(`adjectives.${driversLicenceState}`, '', { ns: 'state' })} Drivers Licence`
                : 'Drivers Licence'
            }
            onEdit={() => handleDrawerOpen(ApplicationFormsEnumsIdInformationType.DriversLicence)}
            isLastRow={!hasPassportInformation && !hasProofOfAgeInformation && !hasMedicareInformation}
          />
        )}
        {hasMedicareInformation && (
          <IdInformationRow
            label={'Medicare'}
            onEdit={() => handleDrawerOpen(ApplicationFormsEnumsIdInformationType.Medicare)}
            isLastRow={!hasPassportInformation && !hasProofOfAgeInformation}
          />
        )}
        {hasPassportInformation && (
          <IdInformationRow
            label={
              passportCountryOfIssue
                ? `${t(`adjectives.${passportCountryOfIssue}`, '', { ns: 'country' })} Passport`
                : 'Passport'
            }
            onEdit={() => handleDrawerOpen(ApplicationFormsEnumsIdInformationType.Passport)}
            isLastRow={!hasProofOfAgeInformation}
          />
        )}
        {hasProofOfAgeInformation && (
          <IdInformationRow
            label={'Proof of Age Card'}
            onEdit={() => handleDrawerOpen(ApplicationFormsEnumsIdInformationType.ProofOfAge)}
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
