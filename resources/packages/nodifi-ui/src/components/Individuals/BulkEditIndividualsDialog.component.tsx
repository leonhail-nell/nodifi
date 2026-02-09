import EditOutlined from '@mui/icons-material/EditOutlined';
import { Autocomplete, Chip, Stack, TextField, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { CrmEnumsTaggedRole, TypeOfCrmEnumsTaggedRole } from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import { Modal } from '../../constants';
import { useBulkEditIndividuals } from '../../hooks';
import { useModal } from '../../hooks/useModal';
import { useNotifications } from '../../providers';
import { BaseDialog } from '../common/BaseDialog/BaseDialog.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

interface BulkEditIndividualsDialogProps {
  individuals: App.Crm.Individuals.Data.Responses.IndividualRowData[];
  onSuccess?: () => void;
}

const roleOptions: TypeOfCrmEnumsTaggedRole[] = Object.values(CrmEnumsTaggedRole);

export const BulkEditIndividualsDialog = ({ individuals, onSuccess }: BulkEditIndividualsDialogProps) => {
  const [, close, isOpen] = useModal(Modal.BulkEditIndividualsDialog);
  const { addNotification } = useNotifications();
  const { mutate: bulkEdit, isPending } = useBulkEditIndividuals();

  const [addRoles, setAddRoles] = useState<TypeOfCrmEnumsTaggedRole[]>([]);
  const [removeRoles, setRemoveRoles] = useState<TypeOfCrmEnumsTaggedRole[]>([]);

  const isDisabled = useMemo(() => {
    return isPending || (addRoles.length === 0 && removeRoles.length === 0) || individuals.length === 0;
  }, [isPending, addRoles.length, removeRoles.length, individuals.length]);

  const handleSubmit = useCallback(() => {
    const ids = individuals.map((ind) => ind.id);
    bulkEdit(
      {
        individuals: ids,
        addRoles,
        removeRoles,
      },
      {
        onSuccess: (response) => {
          close();
          if (response.affected === 0) {
            addNotification({
              title: 'Role changes could not be applied. Individual roles are currently computed from relationships.',
              severity: 'info',
            });
          } else {
            addNotification({
              title: `${response.affected} individual(s) updated successfully.`,
              severity: 'success',
            });
          }
          setAddRoles([]);
          setRemoveRoles([]);
          onSuccess?.();
        },
        onError: () => {
          addNotification({
            title: 'Error updating individuals.',
            severity: 'error',
          });
        },
      }
    );
  }, [bulkEdit, individuals, addRoles, removeRoles, close, addNotification, onSuccess]);

  const handleClose = useCallback(() => {
    setAddRoles([]);
    setRemoveRoles([]);
    close();
  }, [close]);

  return (
    <BaseDialog
      title={'Bulk Edit Individuals'}
      primaryAction={{
        text: 'Update',
        onClick: handleSubmit,
        buttonProps: {
          variant: 'text',
          color: 'primary',
          loading: isPending,
          disabled: isDisabled,
          startIcon: <EditOutlined />,
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: handleClose,
        buttonProps: {
          variant: 'text',
          color: 'inherit',
        },
      }}
      open={isOpen}
      onClose={handleClose}
      maxWidth="xs"
    >
      <Stack spacing={2} sx={{ pb: 2 }}>
        <Typography variant="body2" color="text.secondary">
          {individuals.length}{' '}
          {String(
            individuals.length === 1
              ? t('individuals.singular', { ns: 'context' })
              : t('individuals.plural', { ns: 'context' })
          ).toLowerCase()}{' '}
          selected
        </Typography>

        <Typography variant="caption" color="text.secondary">
          Note: Individual roles are currently computed from relationships. Role changes may have limited effect.
        </Typography>

        <FieldWrapper
          fieldId="addRoles"
          label="Add Role"
          renderField={(_, id) => (
            <Autocomplete
              id={id}
              multiple
              value={addRoles}
              onChange={(_, newValue) => {
                setAddRoles(newValue);
                // Remove from removeRoles if selected in addRoles
                setRemoveRoles((prev) => prev.filter((r) => !newValue.includes(r)));
              }}
              options={roleOptions}
              getOptionLabel={(option) => option}
              renderTags={(value, getTagProps) =>
                value.map((option, index) => {
                  const { key, ...tagProps } = getTagProps({ index });
                  return <Chip key={key} label={option} size="small" {...tagProps} />;
                })
              }
              renderInput={(params) => <TextField {...params} placeholder="Select roles to add" />}
              fullWidth
            />
          )}
        />

        <FieldWrapper
          fieldId="removeRoles"
          label="Remove Role"
          renderField={(_, id) => (
            <Autocomplete
              id={id}
              multiple
              value={removeRoles}
              onChange={(_, newValue) => {
                setRemoveRoles(newValue);
                // Remove from addRoles if selected in removeRoles
                setAddRoles((prev) => prev.filter((r) => !newValue.includes(r)));
              }}
              options={roleOptions}
              getOptionLabel={(option) => option}
              renderTags={(value, getTagProps) =>
                value.map((option, index) => {
                  const { key, ...tagProps } = getTagProps({ index });
                  return <Chip key={key} label={option} size="small" color="warning" {...tagProps} />;
                })
              }
              renderInput={(params) => <TextField {...params} placeholder="Select roles to remove" />}
              fullWidth
            />
          )}
        />
      </Stack>
    </BaseDialog>
  );
};
