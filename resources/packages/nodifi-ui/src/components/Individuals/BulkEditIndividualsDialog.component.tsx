import EditOutlined from '@mui/icons-material/EditOutlined';
import { Autocomplete, Chip, Stack, TextField, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { useCallback, useMemo, useState } from 'react';
import { Modal } from '../../constants';
import { useBulkEditIndividuals, useDebounce, useModal } from '../../hooks';
import { useGetAvailableMarketingTags } from '../../hooks/useGetAvailableMarketingTags';
import { useNotifications } from '../../providers';
import { BaseDialog } from '../common/BaseDialog/BaseDialog.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import MarketingTagData = App.Crm.Data.Responses.MarketingTagData;

interface BulkEditIndividualsDialogProps {
  individuals: App.Crm.Individuals.Data.Responses.IndividualRowData[];
  onSuccess?: () => void;
}

export const BulkEditIndividualsDialog = ({ individuals, onSuccess }: BulkEditIndividualsDialogProps) => {
  const [, close, isOpen] = useModal(Modal.BulkEditIndividualsDialog);
  const { addNotification } = useNotifications();
  const { mutate: bulkEdit, isPending } = useBulkEditIndividuals();

  const [filterInput, setFilterInput] = useState('');
  const debouncedFilter = useDebounce(filterInput, 300);
  const { data: marketingTags } = useGetAvailableMarketingTags({ filter: debouncedFilter });

  const [addMarketingTags, setAddMarketingTags] = useState<MarketingTagData[]>([]);
  const [removeMarketingTags, setRemoveMarketingTags] = useState<MarketingTagData[]>([]);

  const isDisabled = useMemo(() => {
    return isPending || (addMarketingTags.length === 0 && removeMarketingTags.length === 0) || individuals.length === 0;
  }, [isPending, addMarketingTags.length, removeMarketingTags.length, individuals.length]);

  const handleSubmit = useCallback(() => {
    const ids = individuals.map((ind) => ind.id);
    bulkEdit(
      {
        individuals: ids,
        addMarketingTags: addMarketingTags.map((tag) => tag.id),
        removeMarketingTags: removeMarketingTags.map((tag) => tag.id),
      },
      {
        onSuccess: (response) => {
          close();
          addNotification({
            title: `${response.affected} individual(s) updated successfully.`,
            severity: 'success',
          });
          setAddMarketingTags([]);
          setRemoveMarketingTags([]);
          setFilterInput('');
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
  }, [individuals, bulkEdit, addMarketingTags, removeMarketingTags, close, onSuccess, addNotification]);

  const handleClose = useCallback(() => {
    setAddMarketingTags([]);
    setRemoveMarketingTags([]);
    setFilterInput('');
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

        <FieldWrapper
          fieldId="addMarketingTags"
          label="Add Marketing Tag"
          renderField={(_, id) => (
            <Autocomplete
              id={id}
              multiple
              value={addMarketingTags}
              onChange={(_, newValue) => {
                setAddMarketingTags(newValue);
                const newIds = newValue.map((tag) => tag.id);
                setRemoveMarketingTags((prev) => prev.filter((r) => !newIds.includes(r.id)));
              }}
              onInputChange={(_, value, reason) => {
                if (reason !== 'reset') setFilterInput(value);
              }}
              filterOptions={(x) => x}
              isOptionEqualToValue={(option, value) => option.id === value.id}
              options={marketingTags ?? []}
              getOptionLabel={(option: MarketingTagData) => option.name}
              renderTags={(value, getTagProps) =>
                value.map((option: MarketingTagData, index) => {
                  const { key, ...tagProps } = getTagProps({ index });
                  return <Chip key={key} label={option.name} size="small" {...tagProps} />;
                })
              }
              renderInput={(params) => <TextField {...params} placeholder="Select marketing tags to add" />}
              fullWidth
            />
          )}
        />

        <FieldWrapper
          fieldId="removeMarketingTags"
          label="Remove Marketing Tag"
          renderField={(_, id) => (
            <Autocomplete
              id={id}
              multiple
              value={removeMarketingTags}
              onChange={(_, newValue) => {
                setRemoveMarketingTags(newValue);
                const newIds = newValue.map((tag) => tag.id);
                setAddMarketingTags((prev) => prev.filter((r) => !newIds.includes(r.id)));
              }}
              onInputChange={(_, value, reason) => {
                if (reason !== 'reset') setFilterInput(value);
              }}
              filterOptions={(x) => x}
              isOptionEqualToValue={(option, value) => option.id === value.id}
              options={marketingTags ?? []}
              getOptionLabel={(option: MarketingTagData) => option.name}
              renderTags={(value, getTagProps) =>
                value.map((option: MarketingTagData, index) => {
                  const { key, ...tagProps } = getTagProps({ index });
                  return <Chip key={key} label={option.name} size="small" color="warning" {...tagProps} />;
                })
              }
              renderInput={(params) => <TextField {...params} placeholder="Select marketing tags to remove" />}
              fullWidth
            />
          )}
        />
      </Stack>
    </BaseDialog>
  );
};
