import DeleteOutline from '@mui/icons-material/DeleteOutline';
import { Stack, Typography } from '@mui/material';
import { useCallback, useMemo } from 'react';
import { FormProvider } from 'react-hook-form';
import {
  DeleteDialog,
  FinancialScorecardForm,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
} from '../components';
import { Modal } from '../constants';
import { useFinancialScorecardForm, useModal } from '../hooks';

export const FinancialScorecard = () => {
  const { methods } = useFinancialScorecardForm();

  const [setOpen, setClose, isOpen] = useModal(Modal.FinancialScorecardDelete);

  const handleDelete = useCallback(() => {
    // TODO: implement delete functionality
    setClose();
  }, [setClose]);

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Export',
        variant: 'light',
        onClick: () => {
          // TODO: Implement export functionality
        },
      },
    ];
  }, []);

  return (
    <PageContainer>
      <PageHeader>
        <PageTitle title="Financial Scorecard" actions={pageActions} />
      </PageHeader>
      <PageContent>
        <FormProvider {...methods}>
          <FinancialScorecardForm />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{ text: 'Next', onClick: () => undefined }}
        secondaryAction={{ text: 'Cancel', onClick: () => undefined }}
        tertiaryAction={{
          text: 'Delete',
          buttonProps: { variant: 'text', color: 'error' },
          icon: DeleteOutline,
          onClick: setOpen,
        }}
      />

      <DeleteDialog
        title={'Delete Financial Scorecard'}
        onCancel={setClose}
        onClose={setClose}
        onDelete={handleDelete}
        open={isOpen}
      >
        <Stack spacing={2}>
          <Typography>Are you sure you want to delete this financial scorecard?</Typography>
        </Stack>
      </DeleteDialog>
    </PageContainer>
  );
};
