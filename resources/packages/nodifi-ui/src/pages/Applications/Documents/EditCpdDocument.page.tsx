import { zodResolver } from '@hookform/resolvers/zod';
import DescriptionOutlined from '@mui/icons-material/DescriptionOutlined';
import { Alert, Button, Divider, Link, List, ListItem, Stack, Typography } from '@mui/material';
import { EnumsApplicationsProductType, EnumsReferralHubsReferralHubFeeType } from '@nodifi/types';
import { startCase } from 'lodash';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import {
  ClientPreferencesAndPriorities,
  CpdDocumentEditorForm,
  EditLoanDetailsDrawer,
  LoanSummaryPanel,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  UnsavedChangesDialog,
} from '../../../components';
import { HTTP_STATUS, Modal, UnsavedChangesDialogContent } from '../../../constants';
import {
  useApplication,
  useBugReport,
  useDownloadCpdd,
  useGetCpddDetails,
  useGetLoanSpecificDetails,
  useModal,
  useUpdateCpddDetails,
} from '../../../hooks';
import { useNotifications } from '../../../providers';
import { EditCpdDocumentSchemaType, editCpdDocumentSchema } from '../../../schemas';
import { itemExists, transformAppNameForPdf } from '../../../utils';

export const EditCpdDocument = () => {
  const { application } = useParams();
  const { addNotification } = useNotifications();
  const { bugReportUrl } = useBugReport();
  const { data: cpddDetails, isSuccess, isLoading } = useGetCpddDetails(application);
  const { data: loanDetails } = useGetLoanSpecificDetails(application, { useErrorBoundary: true });
  const { data: applicationData } = useApplication(application);
  const {
    mutate: downloadPdf,
    isPending: downloadPdfIsLoading,
    error: downloadCpddError,
  } = useDownloadCpdd(transformAppNameForPdf(applicationData?.name ?? ''));
  const { mutate: updateCpdd, isPending: cpddUpdating } = useUpdateCpddDetails();
  const [open] = useModal(Modal.EditLoanDetailsDrawer);
  const [dialogContent, setDialogContent] = useState(UnsavedChangesDialogContent);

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
        payingReferralFees: cpddDetails.payingReferralFees ?? Boolean(cpddDetails.referralPartnerName),
        referralPartnerName: cpddDetails.referralPartnerName,
        referralFeeMethod: cpddDetails.referralFeeMethod,
        referralFeeEstimate: cpddDetails.referralFeeEstimate,
        hasChangingCircumstances: cpddDetails.hasChangingCircumstances,
        changingCircumstancesDetails: cpddDetails.changingCircumstancesDetails,
      },
    }),
    mode: 'onBlur',
  });

  const {
    handleSubmit,
    formState: { isValid, errors, isDirty },
  } = methods;

  const isSecured = useMemo(() => {
    return itemExists(
      [
        EnumsApplicationsProductType.ChattelMortgageSSA,
        EnumsApplicationsProductType.ConsumerLoan,
        EnumsApplicationsProductType.LeaseNovatedLease,
        EnumsApplicationsProductType.RentalOperatingLease,
      ],
      loanDetails?.productType
    );
  }, [loanDetails]);

  const handleNextLocation = useCallback(
    (location: string) => {
      if (location.includes('preferences-and-priorities')) {
        return setDialogContent({
          title: 'Un-saved Changes',
          subTitle: 'If you leave this page your changes will be lost.',
          description: '',
        });
      }

      return setDialogContent({
        title: 'Discard Changes',
        subTitle: 'You have unsaved changes. If you leave this page your changes will not be saved.',
        description: '',
      });
    },
    [setDialogContent]
  );

  const handleSaveChanges = useCallback(() => {
    if (!application) {
      return addNotification({ title: 'Application ID is missing', severity: 'error' });
    }

    updateCpdd(
      {
        application,
        data: methods.getValues(),
      },
      {
        onSuccess: () => addNotification({ title: 'Successfully Update CPDD', severity: 'success' }),
        onError: () => addNotification({ title: 'Failed to Update CPDD', severity: 'error' }),
      }
    );
  }, [methods, updateCpdd, application, addNotification]);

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

  const downloadErrors = useMemo(() => {
    return Object.entries(downloadCpddError?.response?.data.errors || {}).map(([field]) => startCase(field));
  }, [downloadCpddError?.response?.data.errors]);

  const formErrors = useMemo(() => {
    return Object.entries(errors).map(([field]) => startCase(field));
  }, [errors]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Application Summary" to={'../loan-details'} />

        <PageTitle title={'CPD Document'} />
      </PageHeader>

      <PageContent spacing={3} isLoading={isLoading}>
        <ClientPreferencesAndPriorities
          clientPreferences={cpddDetails?.clientPreferences}
          balloon={cpddDetails?.requestedBalloon?.currency}
          priorities={cpddDetails?.priorities}
          isSecured={isSecured}
        />

        <Divider />

        <Stack spacing={2}>
          <Typography variant={'h3'}>Lender Recommendation</Typography>
          <LoanSummaryPanel lenderDetails={cpddDetails?.primaryLender} isSecured={isSecured} onEdit={open} />
        </Stack>

        {!isLoading && (
          <FormProvider {...methods}>
            <CpdDocumentEditorForm primaryLender={cpddDetails?.primaryLender} />
          </FormProvider>
        )}

        <Divider />

        {downloadCpddError && (
          <Alert severity={'error'}>
            <Stack spacing={1}>
              <Typography variant={'body2'}>Failed to generate document.</Typography>

              {downloadCpddError.status === HTTP_STATUS.UNPROCESSABLE_ENTITY && downloadErrors.length > 0 ? (
                <Typography variant={'body2'} fontWeight={400}>
                  The following data is missing, please contact your broker success manager for assistance or submit a{' '}
                  <Link href={bugReportUrl} target={'_blank'} rel={'noreferrer'} color={'inherit'}>
                    bug report.
                  </Link>
                </Typography>
              ) : (
                <Typography variant={'body2'} fontWeight={400}>
                  Please contact your broker success manager for assistance or submit a{' '}
                  <Link href={bugReportUrl} target={'_blank'} rel={'noreferrer'} color={'inherit'}>
                    bug report.
                  </Link>
                </Typography>
              )}
            </Stack>

            {downloadCpddError.status === HTTP_STATUS.UNPROCESSABLE_ENTITY && downloadErrors.length > 0 && (
              <List dense>
                {downloadErrors.map((field) => (
                  <ListItem key={field} sx={{ fontWeight: 400 }}>
                    {field}
                  </ListItem>
                ))}
              </List>
            )}
          </Alert>
        )}

        {!isValid && formErrors.length ? (
          <Alert severity={'error'}>
            <Typography variant={'body2'}>Failed to validate document.</Typography>
            <Typography variant={'body2'}>
              There are validation errors, please review the required fields on the page.
            </Typography>{' '}
            <List dense>
              {formErrors.map((field) => (
                <ListItem key={field} sx={{ fontWeight: 400 }}>
                  {field}
                </ListItem>
              ))}
            </List>
          </Alert>
        ) : (
          <></>
        )}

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
      </PageContent>

      <EditLoanDetailsDrawer />
      <UnsavedChangesDialog
        title={dialogContent.title}
        subTitle={dialogContent.subTitle}
        description={dialogContent.description}
        shouldBlock={isDirty}
        onNextLocation={handleNextLocation}
      />
    </PageContainer>
  );
};
