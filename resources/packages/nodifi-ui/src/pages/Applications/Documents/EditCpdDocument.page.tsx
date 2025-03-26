import {
  CpdDocumentEditorForm,
  EditLoanDetailsDrawer,
  LoanSummaryPanel,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  StyledCard,
} from '@/components';
import { HTTP_STATUS, Modal } from '@/constants';
import { useApplication, useDownloadCpdd, useGetCpddDetails, useModal, useUpdateCpddDetails } from '@/hooks';
import { useNotifications } from '@/providers';
import { EditCpdDocumentSchemaType, editCpdDocumentSchema } from '@/schemas';
import { EnumsApplicationsApplicationFormType, EnumsReferralHubsReferralHubFeeType } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import DescriptionOutlined from '@mui/icons-material/DescriptionOutlined';
import { Alert, Button, Divider, List, ListItem, Stack, Typography } from '@mui/material';
import { startCase } from 'lodash';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';

export const EditCpdDocument = () => {
  const { application } = useParams();
  const { addNotification } = useNotifications();
  const { data: cpddDetails, isSuccess, isLoading } = useGetCpddDetails(application);
  const { data: applicationData } = useApplication(application, {
    useErrorBoundary: true,
  });
  const { mutate: downloadPdf, isLoading: downloadPdfIsLoading, error: downloadCpddError } = useDownloadCpdd();
  const { mutate: updateCpdd, isLoading: cpddUpdating } = useUpdateCpddDetails();
  const [open] = useModal(Modal.EditLoanDetailsDrawer);

  const methods = useForm<EditCpdDocumentSchemaType>({
    resolver: zodResolver(editCpdDocumentSchema),
    defaultValues: {
      meetsTargetMarketDetermination: undefined,
      whyCustomerDoesNotMeetTargetMarket: '',
      payingReferralFees: undefined,
      referralPartnerName: '',
      referralFeeMethod: EnumsReferralHubsReferralHubFeeType.FlatFee,
      referralFeeEstimate: '',
      hasChangingCircumstances: undefined,
      changingCircumstancesDetails: undefined,
    },
    ...(isSuccess && {
      values: {
        meetsTargetMarketDetermination: cpddDetails.meetsTargetMarket,
        whyCustomerDoesNotMeetTargetMarket: cpddDetails.whyDoesNotMeetTargetMarket,
        payingReferralFees: cpddDetails.payingReferralFees,
        referralPartnerName: cpddDetails.referralPartnerName,
        referralFeeMethod: cpddDetails.referralFeeMethod,
        referralFeeEstimate: cpddDetails.referralFeeEstimate,
        hasChangingCircumstances: cpddDetails.hasChangingCircumstances,
        changingCircumstancesDetails: cpddDetails.changingCircumstancesDetails,
      },
    }),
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
      (errors) => console.error('Form errors: ', errors)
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

  const errors = useMemo(() => {
    return Object.entries(downloadCpddError?.response?.data.errors || {}).map(([field]) => startCase(field));
  }, [downloadCpddError?.response?.data.errors]);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Application Summary" to={'../loan-details'} />

        <PageTitle title={'CPD Document'} />
      </PageHeader>

      <PageContent isLoading={isLoading}>
        <Stack direction={'row'} height={'auto'} spacing={2}>
          <LoanSummaryPanel
            applicationFormType={
              applicationData?.applicationFormType ?? EnumsApplicationsApplicationFormType.Individual
            }
            lenderDetails={cpddDetails?.primaryLender}
            fundingInsurance={cpddDetails?.fundingInsurance}
            onEdit={open}
          />

          <Stack width={'100%'}>
            <StyledCard sx={{ borderBottomLeftRadius: 0, borderBottomRightRadius: 0 }}>
              <Stack direction={'row'} alignItems={'center'} spacing={10}>
                <Typography variant={'h6'}>CPD Document</Typography>
              </Stack>
            </StyledCard>

            <StyledCard sx={{ borderTopLeftRadius: 0, borderTopRightRadius: 0, marginTop: -1 }}>
              <Stack spacing={2}>
                {!isLoading && (
                  <FormProvider {...methods}>
                    <CpdDocumentEditorForm
                      clientPreferences={cpddDetails?.clientPreferences}
                      priorities={cpddDetails?.priorities}
                      primaryLender={cpddDetails?.primaryLender}
                    />
                  </FormProvider>
                )}

                <Divider />

                <Stack direction={'row'} justifyContent={'flex-end'} spacing={2}>
                  <Button variant={'light'} loading={cpddUpdating} onClick={handleSaveChanges}>
                    Save Changes
                  </Button>

                  <Button
                    variant={'contained'}
                    loading={downloadPdfIsLoading}
                    onClick={handleGenerate}
                    disabled={!cpddDetails?.primaryLender}
                    startIcon={<DescriptionOutlined fontSize={'small'} />}
                  >
                    Generate CPDD
                  </Button>
                </Stack>

                {downloadCpddError && (
                  <>
                    <Alert severity={'error'}>
                      <Stack spacing={1}>
                        <Typography variant={'body2'}>Failed to generate document.</Typography>

                        {downloadCpddError.status === HTTP_STATUS.UNPROCESSABLE_ENTITY && errors.length > 0 ? (
                          <Typography variant={'body2'} fontWeight={400}>
                            The following data is missing, please contact your broker support manager for assistance.
                          </Typography>
                        ) : (
                          <Typography variant={'body2'} fontWeight={400}>
                            Please contact your broker support manager for assistance.
                          </Typography>
                        )}
                      </Stack>

                      {downloadCpddError.status === HTTP_STATUS.UNPROCESSABLE_ENTITY && errors.length > 0 && (
                        <List dense>
                          {errors.map((field) => (
                            <ListItem key={field} sx={{ fontWeight: 400 }}>
                              {field}
                            </ListItem>
                          ))}
                        </List>
                      )}
                    </Alert>
                  </>
                )}
              </Stack>
            </StyledCard>
          </Stack>
        </Stack>
      </PageContent>

      <EditLoanDetailsDrawer />
    </PageContainer>
  );
};
