import {
  CpddDocumentEditorForm,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  StyledCard,
} from '@/components';
import { LoanSummaryPanel } from '@/components/Applications/LoanSummaryPanel';
import { useDownloadCpdd, useGetCpddDetails, useUpdateCpddDetails } from '@/hooks';
import { useNotifications } from '@/providers';
import { CpddDocumentSchemaType, cpddDocumentSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { DescriptionOutlined, WarningAmber } from '@mui/icons-material';
import { LoadingButton } from '@mui/lab';
import { Divider, Stack, Typography } from '@mui/material';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';

export const CpddDocument = () => {
  const { application } = useParams();
  const { addNotification } = useNotifications();
  const { data: cpddDetails, isSuccess, isLoading } = useGetCpddDetails(application);
  const { mutate: downloadPdf, isLoading: downloadPdfIsLoading } = useDownloadCpdd();
  const { mutate: updateCpdd, isLoading: cpddUpdating } = useUpdateCpddDetails();

  const methods = useForm<CpddDocumentSchemaType>({
    resolver: zodResolver(cpddDocumentSchema),
    defaultValues: {
      cpddDocumentEditorForm: {
        recommendationReason: '',
      },
    },
    ...(isSuccess && {
      values: { cpddDocumentEditorForm: { recommendationReason: cpddDetails.recommendationReason } },
    }),
    mode: 'onChange',
  });

  const { handleSubmit } = methods;

  const handleSaveChanges = useCallback(() => {
    handleSubmit(
      (data) => {
        updateCpdd(
          {
            application,
            data: {
              ...data.cpddDocumentEditorForm,
            },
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
    handleSubmit(
      (data) => {
        downloadPdf(
          {
            application,
            data: {
              ...data.cpddDocumentEditorForm,
            },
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
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Deal Enablement" to={'../../loan-details'} />
        <PageTitle title={'CPDD Document'} />
      </PageHeader>

      <PageContent isLoading={isLoading}>
        <Stack direction={'row'} height={'auto'} spacing={2}>
          <LoanSummaryPanel lenderDetails={cpddDetails?.primaryLender} />

          <Stack width={'100%'}>
            <StyledCard sx={{ borderBottomLeftRadius: 0, borderBottomRightRadius: 0 }}>
              <Stack direction={'row'} alignItems={'center'} spacing={10}>
                <Stack direction={'row'} alignItems={'center'} spacing={2}>
                  <WarningAmber fontSize={'small'} color={'warning'} />
                  <Typography variant={'h6'}>CPDD Document</Typography>
                </Stack>
                {!cpddDetails?.documentSent && (
                  <Typography sx={(theme) => ({ color: theme.palette.warning.main })}>
                    CPDD Document Not Sent
                  </Typography>
                )}
              </Stack>
            </StyledCard>
            <StyledCard sx={{ borderTopLeftRadius: 0, borderTopRightRadius: 0, marginTop: -1 }}>
              <Stack spacing={2}>
                <FormProvider {...methods}>
                  <CpddDocumentEditorForm
                    clientPreferences={cpddDetails?.clientPreferences}
                    priorities={cpddDetails?.priorities}
                    primaryLender={cpddDetails?.primaryLender}
                  />
                </FormProvider>
                <Divider />
                <Stack direction={'row'} justifyContent={'flex-end'} spacing={2}>
                  <LoadingButton variant={'light'} loading={cpddUpdating} onClick={handleSaveChanges}>
                    Save Changes
                  </LoadingButton>
                  <LoadingButton
                    variant={'contained'}
                    loading={downloadPdfIsLoading}
                    onClick={handleGenerate}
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
    </PageContainer>
  );
};
