import {
  BidDocumentEditorForm,
  EditBidSecondaryLenderDrawer,
  EditLoanDetailsDrawer,
  LoanSummaryPanel,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  SecondaryLenderSummaryCard,
  StyledCard,
} from '@/components';
import { HTTP_STATUS, Modal } from '@/constants';
import { useApplication, useGetBidDetails, useModal, useSendBid } from '@/hooks';
import { useUpdateBidDetails } from '@/hooks/Applications/useUpdateBidDetails';
import { useNotifications } from '@/providers';
import { BidDocumentEditorFormSchemaType, bidDocumentEditorFormSchema } from '@/schemas';
import { EnumsApplicationsApplicationFormType, EnumsReferralHubsReferralHubFeeType } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import DescriptionOutlined from '@mui/icons-material/DescriptionOutlined';
import WarningAmber from '@mui/icons-material/WarningAmber';
import { Alert, Button, Divider, List, ListItem, Stack, Typography } from '@mui/material';
import { startCase } from 'lodash';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';

export const EditBidDocument = () => {
  const { application } = useParams();
  const { data: bidDetails, isSuccess } = useGetBidDetails(application);
  const { data: applicationData } = useApplication(application, {
    useErrorBoundary: true,
  });
  const { mutate: updateBidDetails, isLoading: isUpdateBidDetailsLoading } = useUpdateBidDetails();
  const { mutate: sendBid, isLoading: isSendBidLoading, isError: isSendBidError, error: sendBidError } = useSendBid();
  const { addNotification } = useNotifications();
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
    ...(isSuccess && {
      values: bidDetails,
    }),
    mode: 'onBlur',
  });
  const { handleSubmit } = methods;
  const [openLoanDetailsDrawer] = useModal(Modal.EditLoanDetailsDrawer);
  const [openSecondaryLenderDrawer] = useModal(Modal.EditBidSecondaryLenderDrawer);

  const handleSave = useCallback(() => {
    if (!application) {
      addNotification({
        title: 'Application ID is missing',
        severity: 'error',
      });
    }

    handleSubmit(
      (data) => {
        updateBidDetails(
          { application, data },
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
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [addNotification, application, handleSubmit, updateBidDetails]);

  const bidSent = useMemo(() => !!bidDetails?.documentSentAt, [bidDetails?.documentSentAt]);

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

  const errors = useMemo(() => {
    const fieldsWithMessage = ['liabilityPaymentFrequencies'];

    return Object.entries(sendBidError?.response?.data.errors || {}).map(([field, messages]) => {
      if (fieldsWithMessage.includes(field)) {
        return messages[0] ?? startCase(field);
      }

      return startCase(field);
    });
  }, [sendBidError?.response?.data.errors]);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Application Summary" to={'../loan-details'} />

        <PageTitle title={'BID Document'} />
      </PageHeader>

      <PageContent>
        <Stack direction={'row'} height={'auto'} spacing={2}>
          <Stack spacing={2}>
            <LoanSummaryPanel
              applicationFormType={
                applicationData?.applicationFormType ?? EnumsApplicationsApplicationFormType.Individual
              }
              lenderDetails={bidDetails?.primaryLender}
              fundingInsurance={bidDetails?.fundingInsurance}
              onEdit={openLoanDetailsDrawer}
              bidSent={bidSent}
            />

            <SecondaryLenderSummaryCard
              lenderDetails={bidDetails?.secondaryLender}
              onEdit={openSecondaryLenderDrawer}
              bidSent={bidSent}
            />
          </Stack>

          <Stack width={'100%'}>
            <StyledCard sx={{ borderBottomLeftRadius: 0, borderBottomRightRadius: 0 }}>
              <Stack direction={'row'} alignItems={'center'} spacing={10}>
                <Stack direction={'row'} alignItems={'center'} spacing={2}>
                  {!bidSent && <WarningAmber fontSize={'small'} color={'warning'} />}

                  <Typography variant={'h6'}>BID Document</Typography>
                </Stack>

                {!bidSent && (
                  <Typography sx={(theme) => ({ color: theme.palette.warning.main })}>BID Document Not Sent</Typography>
                )}
              </Stack>
            </StyledCard>

            <StyledCard sx={{ borderTopLeftRadius: 0, borderTopRightRadius: 0, marginTop: -1 }}>
              <Stack spacing={2}>
                <FormProvider {...methods}>
                  <BidDocumentEditorForm
                    primaryLender={bidDetails?.primaryLender}
                    secondaryLender={bidDetails?.secondaryLender}
                    loanAmount={bidDetails?.clientPreferences.loanAmount.currency}
                    term={bidDetails?.clientPreferences.term}
                    payment={bidDetails?.clientPreferences.payment.currency}
                    paymentFrequency={bidDetails?.clientPreferences.paymentFrequency}
                    preferredLender={bidDetails?.clientPreferences.preferredLender}
                    priorities={bidDetails?.priorities}
                    bidSent={bidSent}
                  />
                </FormProvider>

                <Divider />

                <Stack direction={'row'} justifyContent={'flex-end'} spacing={2}>
                  <Button variant={'light'} onClick={handleSave} loading={isUpdateBidDetailsLoading} disabled={bidSent}>
                    Save Changes
                  </Button>

                  <Button
                    variant={'contained'}
                    startIcon={<DescriptionOutlined fontSize={'small'} />}
                    onClick={handleSend}
                    loading={isSendBidLoading}
                    loadingPosition="start"
                    disabled={bidSent}
                  >
                    BID Document
                  </Button>
                </Stack>

                {isSendBidError && (
                  <>
                    <Alert severity={'error'}>
                      <Stack spacing={1}>
                        <Typography variant={'body2'}>Failed to validate document.</Typography>

                        {sendBidError.status === HTTP_STATUS.UNPROCESSABLE_ENTITY && errors.length > 0 ? (
                          <Typography variant={'body2'} fontWeight={400}>
                            The following data is missing, please contact your broker support manager for assistance.
                          </Typography>
                        ) : (
                          <Typography variant={'body2'} fontWeight={400}>
                            Please contact your broker support manager for assistance.
                          </Typography>
                        )}
                      </Stack>

                      {sendBidError.status === HTTP_STATUS.UNPROCESSABLE_ENTITY && errors.length > 0 && (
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
      <EditBidSecondaryLenderDrawer />
    </PageContainer>
  );
};
