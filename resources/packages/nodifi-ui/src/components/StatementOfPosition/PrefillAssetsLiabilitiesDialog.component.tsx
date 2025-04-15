import { Stack, Typography } from '@mui/material';
import { useCallback } from 'react';
import { useFormContext } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { defaultStatementOfPositionItem, Modal } from '../../constants';
import { useModal, useStatementOfPositionPrefillPersonAssetsLiabilities } from '../../hooks';
import { statementOfPositionMap } from '../../hooks/StatementOfPosition/useGetStatementOfPositionCalculator';
import { useNotifications } from '../../providers/NotificationsProvider';
import { StatementOfPositionFormSchemaType } from '../../schemas';
import { BaseDialog } from '../common/BaseDialog/BaseDialog.component';

type PrefillAssetsLiabilitiesDialogProps = {
  selectedParty?: App.Calculators.Data.PartyData;
};

export const PrefillAssetsLiabilitiesDialog = ({ selectedParty }: PrefillAssetsLiabilitiesDialogProps) => {
  const { application } = useParams();
  const [, close, isOpen] = useModal(Modal.MergeEntityAssetsLiabilitiesDialog);
  const { setValue, handleSubmit } = useFormContext<{ input: StatementOfPositionFormSchemaType }>();
  const { mutate: mergeAssetsLiabilities, isLoading } = useStatementOfPositionPrefillPersonAssetsLiabilities();
  const { addNotification } = useNotifications();

  const handleMergeAssetsLiabilities = useCallback(() => {
    if (!application || !selectedParty) {
      addNotification({
        title: 'Error syncing assets and liabilities',
        severity: 'error',
      });
      return;
    }

    handleSubmit((values) => {
      mergeAssetsLiabilities(
        {
          application,
          selectedParty,
          input: values.input,
        },
        {
          onSuccess: (data: App.Calculators.StatementsOfPosition.Data.Input) => {
            setValue('input.business', data.business.map(statementOfPositionMap) || [defaultStatementOfPositionItem]);
            setValue('input.cash', data.cash.map(statementOfPositionMap) || [defaultStatementOfPositionItem]);
            setValue(
              'input.investment',
              data.investment.map(statementOfPositionMap) || [defaultStatementOfPositionItem]
            );
            setValue('input.other', data.other.map(statementOfPositionMap) || [defaultStatementOfPositionItem]);
            setValue('input.property', data.property.map(statementOfPositionMap) || [defaultStatementOfPositionItem]);
            setValue('input.vehicle', data.vehicle.map(statementOfPositionMap) || [defaultStatementOfPositionItem]);

            addNotification({
              title: 'Successfully pre-filled assets and liabilities',
              severity: 'success',
            });
            close();
          },
        }
      );
    })();
  }, [addNotification, application, close, handleSubmit, mergeAssetsLiabilities, selectedParty, setValue]);

  return (
    <BaseDialog
      title={'Pre-Fill Data'}
      primaryAction={{
        text: 'Pre-Fill Data',
        onClick: handleMergeAssetsLiabilities,
        buttonProps: {
          color: 'primary',
          loading: isLoading,
          variant: 'text',
        },
      }}
      secondaryAction={{
        text: "Don't Pre-Fill",
        onClick: close,
        buttonProps: {
          color: 'inherit',
          variant: 'text',
        },
      }}
      open={isOpen}
      onClose={close}
      maxWidth="xs"
    >
      <Stack spacing={2}>
        <Typography>
          Would you like to pre-fill the Statement of Position with{' '}
          <Typography component={'span'} variant={'body2'}>
            {selectedParty?.name ?? ''}'s
          </Typography>{' '}
          Assets and Liabilities?
        </Typography>
      </Stack>
    </BaseDialog>
  );
};
