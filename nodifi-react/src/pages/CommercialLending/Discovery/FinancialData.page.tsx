import {
  DeleteDialog,
  FinancialScorecardForm,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
} from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { useFinancialScorecardForm } from '@/hooks/FinancialScorecard/useFinancialScorecardForm';
import { Delete } from '@mui/icons-material';
import { Stack, Typography } from '@mui/material';
import { useCallback, useMemo } from 'react';
import { FormProvider } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

export const FinancialData = () => {
  const { methods, store } = useFinancialScorecardForm();

  const [setOpen, setClose, isOpen] = useModal(Modal.FinancialScorecardDelete);

  const navigate = useNavigate();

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

  const handleDelete = useCallback(() => {
    // TODO: implement delete functionality
    setClose();
  }, [setClose]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle title="Financial Scorecard" actions={pageActions} />
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          <FinancialScorecardForm />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{ text: 'Save', onClick: store }}
        secondaryAction={{ text: 'Cancel', onClick: () => navigate(-1) }}
        tertiaryAction={{
          text: 'Delete',
          onClick: setOpen,
          buttonProps: {
            variant: 'text',
            color: 'error',
          },
          icon: Delete,
        }}
      />

      <DeleteDialog
        title="Delete Financial Scorecard"
        open={isOpen}
        onCancel={setClose}
        onClose={setClose}
        onDelete={handleDelete}
      >
        <Stack spacing={2}>
          <Typography>Are you sure you want to delete this financial scorecard?</Typography>
        </Stack>
      </DeleteDialog>
    </PageContainer>
  );
};
