import { zodResolver } from '@hookform/resolvers/zod';
import DescriptionOutlined from '@mui/icons-material/DescriptionOutlined';
import SendOutlined from '@mui/icons-material/SendOutlined';
import { Alert, Button, Divider, Link, List, ListItem, Stack, Tooltip, Typography } from '@mui/material';
import { EnumsApplicationsProductType, EnumsReferralHubsReferralHubFeeType } from '@nodifi/types';
import { itemExists } from '@nodifi/utils';
import { differenceInMinutes } from 'date-fns';
import { startCase } from 'lodash';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useParams } from 'react-router';
import { HTTP_STATUS, UnsavedChangesDialogContent } from '../../constants';
import {
  useBugReport,
  useGetBidDetails,
  useGetLoanSpecificDetails,
  useResendBid,
  useSendBid,
  useUpdateBidDetails,
} from '../../hooks';
import { useNotifications } from '../../providers';
import { BidDocumentEditorFormSchemaType, bidDocumentEditorFormSchema } from '../../schemas';
import { ClientPreferencesAndPriorities } from '../common/ClientPreferencesAndPriorities.component';
import { UnsavedChangesDialog } from '../FinancialScorecard/UnsavedChangesDialog.component';
import { BidDocumentEditorForm } from './BidDocumentEditorForm.component';

export const EditBidDocumentContent = () => {
  const { application } = useParams();
  const { bugReportUrl } = useBugReport();
  const { data: bidDetails, isLoading: isGetBidDetailsLoading, isSuccess } = useGetBidDetails(application);
  const { data: loanDetails } = useGetLoanSpecificDetails(application, { throwOnError: true });
  const { mutate: updateBidDetails, isPending: isUpdateBidDetailsLoading } = useUpdateBidDetails();
  const {
    mutate: sendBid,
    isPending: isSendBidLoading,
    isError: isSendBidError,
    error: sendBidError,
    isSuccess: isSuccessSendBid,
  } = useSendBid();
  const {
    mutateAsync: resendBid,
    isPending: isResendBidPending,
    isError: isResendBidError,
    error: resendBidError,
  } = useResendBid();
  const { addNotification } = useNotifications();
  const [dialogContent, setDialogContent] = useState(UnsavedChangesDialogContent);
  const canResend = useMemo(() => {
    if (!bidDetails?.documentSentAt) return false;
    const sentAt = new Date(bidDetails.documentSentAt);
    const now = new Date();
    return differenceInMinutes(now, sentAt) >= 10;
  }, [bidDetails?.documentSentAt]);

  const methods = useForm<BidDocumentEditorFormSchemaType>({
    resolver: zodResolver(bidDocumentEditorFormSchema),
    defaultValues: {
      cost: '',
      customerStatedPriorities: '',
      customerStatedNeedsAndObjectives: '',
      customerPersonalCircumstances: '',
      otherRationaleOrComments: '',
      meetsTargetMarketDetermination: undefined,
      whyCustomerDoesNotMeetTargetMarket: '',
      secondaryLenderReason: '',
      payingReferralFees: undefined,
      referralPartnerName: '',
      referralFeeMethod: EnumsReferralHubsReferralHubFeeType.FlatFee,
      referralFeeEstimate: '',
      hasChangingCircumstances: undefined,
      changingCircumstancesDetails: undefined,
    },
    resetOptions: {
      keepDirtyValues: true,
    },
    ...(isSuccess && {
      values: bidDetails,
    }),
    mode: 'onBlur',
  });
  const {
    handleSubmit,
    formState: { isValid, errors, isDirty, isSubmitting },
  } = methods;

  const handleSave = useCallback(() => {
    if (!application) {
      addNotification({
        title: 'Application ID is missing',
        severity: 'error',
      });
      return;
    }

    updateBidDetails(
      { application, data: methods.getValues() },
      {
        onSuccess: () => {
          addNotification({
            title: 'BID Document updated successfully',
            severity: 'success',
          });
        },
        onError: () => {
          addNotification({
            title: 'Failed to update BID Document',
            severity: 'error',
          });
        },
      }
    );
  }, [addNotification, application, methods, updateBidDetails]);

  const bidSent = useMemo(
    () => !!bidDetails?.documentSentAt || isSuccessSendBid,
    [bidDetails?.documentSentAt, isSuccessSendBid]
  );

  const handleSend = useCallback(() => {
    if (!application) {
      addNotification({
        title: 'Application ID is missing',
        severity: 'error',
      });
    }

    handleSubmit(
      (data) => sendBid({ application, data }),
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [addNotification, application, handleSubmit, sendBid]);

  const handleResend = useCallback(async () => {
    if (!application) {
      addNotification({
        title: 'Application ID is missing',
        severity: 'error',
      });
      return;
    }

    const { uri } = await resendBid({ application });

    if (uri) {
      window.open(uri, '_blank');
    }
  }, [addNotification, application, resendBid]);

  const sendBidErrors = useMemo(() => {
    const fieldsWithMessage = ['liabilityPaymentFrequencies'];

    return Object.entries(sendBidError?.response?.data.errors || {}).map(([field, messages]) => {
      if (fieldsWithMessage.includes(field)) {
        return messages[0] ?? startCase(field);
      }

      return startCase(field);
    });
  }, [sendBidError?.response?.data.errors]);

  const resendBidErrors = useMemo(() => {
    const fieldsWithMessage = ['application'];

    return Object.entries(resendBidError?.response?.data.errors || {}).map(([field, messages]) => {
      if (fieldsWithMessage.includes(field)) {
        return messages[0] ?? startCase(field);
      }

      return startCase(field);
    });
  }, [resendBidError?.response?.data.errors]);

  const formErrors = useMemo(() => {
    return Object.entries(errors).map(([field]) => startCase(field));
  }, [errors]);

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

  return (
    <Stack spacing={3}>
      <ClientPreferencesAndPriorities
        clientPreferences={bidDetails?.clientPreferences}
        balloon={bidDetails?.requestedBalloon?.currency}
        priorities={bidDetails?.priorities}
        isSecured={isSecured}
      />

      <Divider />

      {!isGetBidDetailsLoading && (
        <FormProvider {...methods}>
          <BidDocumentEditorForm
            primaryLender={bidDetails?.primaryLender}
            secondaryLender={bidDetails?.secondaryLender}
            bidSent={bidSent}
            isSecured={isSecured}
          />
        </FormProvider>
      )}

      <Divider />

      {isSendBidError && (
        <>
          <Alert severity={'error'}>
            <Stack spacing={1}>
              <Typography variant={'body2'}>Failed to validate document.</Typography>

              {sendBidError.status === HTTP_STATUS.UNPROCESSABLE_ENTITY && sendBidErrors.length > 0 ? (
                <Typography variant={'body2'} fontWeight={400}>
                  The following data is missing.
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

            {sendBidError.status === HTTP_STATUS.UNPROCESSABLE_ENTITY && sendBidErrors.length > 0 && (
              <List dense>
                {sendBidErrors.map((field) => (
                  <ListItem key={field} sx={{ fontWeight: 400 }}>
                    {field}
                  </ListItem>
                ))}
              </List>
            )}
          </Alert>
        </>
      )}

      {isResendBidError && (
        <>
          <Alert severity={'error'}>
            <Stack spacing={1}>
              <Typography variant={'body2'}>Failed to validate document.</Typography>
              {resendBidError.status === HTTP_STATUS.UNPROCESSABLE_ENTITY && resendBidErrors.length > 0 ? (
                <Typography variant={'body2'} fontWeight={400}>
                  {resendBidErrors}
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
          </Alert>
        </>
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
        {bidSent ? (
          <Tooltip title={!canResend ? 'Resend is available 10 minutes after sending' : ''}>
            <span>
              <Button
                variant={'light'}
                startIcon={<SendOutlined fontSize={'small'} />}
                onClick={handleResend}
                loading={isResendBidPending}
                loadingPosition="start"
                disabled={isSubmitting || !canResend}
              >
                Resend BID Document
              </Button>
            </span>
          </Tooltip>
        ) : (
          <>
            <Button variant={'light'} onClick={handleSave} loading={isUpdateBidDetailsLoading}>
              Save Changes
            </Button>
            <Button
              variant={'contained'}
              startIcon={<DescriptionOutlined fontSize={'small'} />}
              onClick={handleSend}
              loading={isSendBidLoading}
              loadingPosition="start"
              disabled={isSubmitting}
            >
              BID Document
            </Button>
          </>
        )}
      </Stack>

      <UnsavedChangesDialog
        title={dialogContent.title}
        subTitle={dialogContent.subTitle}
        description={dialogContent.description}
        shouldBlock={isDirty}
        onNextLocation={handleNextLocation}
      />
    </Stack>
  );
};
