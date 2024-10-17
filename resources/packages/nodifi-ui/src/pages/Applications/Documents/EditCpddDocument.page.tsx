import {
  CpddDocumentEditorForm,
  EditLoanDetailsDrawer,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  StyledCard,
} from '@/components';
import { LoanSummaryPanel } from '@/components/Applications/LoanSummaryPanel';
import { Modal } from '@/constants';
import { useDownloadCpdd, useGetCpddDetails, useModal, useUpdateCpddDetails } from '@/hooks';
import { useNotifications } from '@/providers';
import { EditCpddDocumentSchemaType, editCpddDocumentSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { DescriptionOutlined } from '@mui/icons-material';
import { LoadingButton } from '@mui/lab';
import { Divider, Stack, Typography } from '@mui/material';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';

export const EditCpddDocument = () => {
  const { application } = useParams();
  const { addNotification } = useNotifications();
  const { data: cpddDetails, isSuccess, isLoading } = useGetCpddDetails(application);
  const { mutate: downloadPdf, isLoading: downloadPdfIsLoading } = useDownloadCpdd();
  const { mutate: updateCpdd, isLoading: cpddUpdating } = useUpdateCpddDetails();
  const [open] = useModal(Modal.EditLoanDetailsDrawer);

  const methods = useForm<EditCpddDocumentSchemaType>({
    resolver: zodResolver(editCpddDocumentSchema),
    defaultValues: {
      recommendationReason: '',
    },
    ...(isSuccess && { values: { recommendationReason: cpddDetails.recommendationReason } }),
    mode: 'onBlur',
  });

  const { handleSubmit } = methods;

  const handleSaveChanges = useCallback(() => {
    if (!application) {
      return addNotification({ title: 'Application ID is missing', severity: 'error' });
    }

    handleSubmit(
      (data) => {
        updateCpdd(
          {
            application,
            data,
          },
          {
            onSuccess: () => addNotification({ title: 'Successfully Update CPDD', severity: 'success' }),
            onError: () => addNotification({ title: 'Failed to Update CPDD', severity: 'error' }),
          }
        );
      },
      (errors) => console.error('Form errors:', errors)
    )();
  }, [handleSubmit, updateCpdd, application, addNotification]);

  const handleGenerate = useCallback(() => {
    if (!application) {
      return addNotification({ title: 'Application ID is missing', severity: 'error' });
    }

    handleSubmit(
      (data) => {
        downloadPdf(
          {
            application,
            data,
          },
          {
            onError: () => addNotification({ title: 'Failed to download PDF', severity: 'error' }),
          }
        );
      },
      (errors) => console.error('Form errors:', errors)
    )();
  }, [handleSubmit, downloadPdf, application, addNotification]);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Deal Enablement" to={'../loan-details'} />

        <PageTitle title={'CPDD Document'} />
      </PageHeader>

      <PageContent isLoading={isLoading}>
        <Stack direction={'row'} height={'auto'} spacing={2}>
          <LoanSummaryPanel lenderDetails={cpddDetails?.primaryLender} onEdit={open} />

          <Stack width={'100%'}>
            <StyledCard sx={{ borderBottomLeftRadius: 0, borderBottomRightRadius: 0 }}>
              <Stack direction={'row'} alignItems={'center'} spacing={10}>
                <Typography variant={'h6'}>CPDD Document</Typography>
              </Stack>
            </StyledCard>

            <StyledCard sx={{ borderTopLeftRadius: 0, borderTopRightRadius: 0, marginTop: -1 }}>
              <Stack spacing={2}>
                {!isLoading && (
                  <FormProvider {...methods}>
                    <CpddDocumentEditorForm
                      clientPreferences={cpddDetails?.clientPreferences}
                      priorities={cpddDetails?.priorities}
                      primaryLender={cpddDetails?.primaryLender}
                    />
                  </FormProvider>
                )}

                <Divider />

                <Stack direction={'row'} justifyContent={'flex-end'} spacing={2}>
                  <LoadingButton variant={'light'} loading={cpddUpdating} onClick={handleSaveChanges}>
                    Save Changes
                  </LoadingButton>

                  <LoadingButton
                    variant={'contained'}
                    loading={downloadPdfIsLoading}
                    onClick={handleGenerate}
                    disabled={!cpddDetails?.primaryLender}
                    startIcon={<DescriptionOutlined fontSize={'small'} />}
                  >
                    Generate CPDD
                  </LoadingButton>
                </Stack>
              </Stack>
            </StyledCard>
          </Stack>
        </Stack>
      </PageContent>

      <EditLoanDetailsDrawer />
    </PageContainer>
  );
};
