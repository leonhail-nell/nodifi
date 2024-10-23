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
import { Modal } from '@/constants';
import { useGetBidDetails, useModal } from '@/hooks';
import { useUpdateBidDetails } from '@/hooks/Applications/useUpdateBidDetails';
import { useNotifications } from '@/providers';
import { BidDocumentEditorFormSchemaType, bidDocumentEditorFormSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { DescriptionOutlined, WarningAmber } from '@mui/icons-material';
import { LoadingButton } from '@mui/lab';
import { Button, Divider, Stack, Typography } from '@mui/material';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';

export const EditBidDocument = () => {
  const { application } = useParams();
  const { data: bidDetails, isSuccess } = useGetBidDetails(application);
  const { mutate: updateBidDetails, isLoading } = useUpdateBidDetails();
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
    },
    ...(isSuccess && {
      values: {
        cost: bidDetails?.cost ?? '',
        customerStatedPriorities: bidDetails?.customerStatedPriorities ?? '',
        customerStatedNeedsAndObjectives: bidDetails?.customerStatedNeedsAndObjectives ?? '',
        customerPersonalCircumstances: bidDetails?.customerPersonalCircumstances ?? '',
        otherRationaleOrComments: bidDetails?.otherRationaleOrComments ?? '',
        meetsTargetMarketDetermination: bidDetails?.meetsTargetMarketDetermination ?? null,
        whyCustomerDoesNotMeetTargetMarket: bidDetails?.whyCustomerDoesNotMeetTargetMarket ?? '',
        secondaryLenderReason: bidDetails?.secondaryLenderReason ?? '',
      },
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
      (errors) => console.warn('Form errors:', errors)
    )();
  }, [addNotification, application, handleSubmit, updateBidDetails]);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Deal Enablement" to={'../../loan-details'} />
        <Stack justifyContent={'space-between'} direction={'row'}>
          <PageTitle title={'BID Document'} />
          <Button variant={'light'}>Export PDF</Button>
        </Stack>
      </PageHeader>

      <PageContent>
        <Stack direction={'row'} height={'auto'} spacing={2}>
          <Stack spacing={2}>
            <LoanSummaryPanel lenderDetails={bidDetails?.primaryLender} onEdit={openLoanDetailsDrawer} />

            <SecondaryLenderSummaryCard
              lenderDetails={bidDetails?.secondaryLender}
              onEdit={openSecondaryLenderDrawer}
            />
          </Stack>

          <Stack width={'100%'}>
            <StyledCard sx={{ borderBottomLeftRadius: 0, borderBottomRightRadius: 0 }}>
              <Stack direction={'row'} alignItems={'center'} spacing={10}>
                <Stack direction={'row'} alignItems={'center'} spacing={2}>
                  <WarningAmber fontSize={'small'} color={'warning'} />
                  <Typography variant={'h6'}>BID Document</Typography>
                </Stack>

                <Typography sx={(theme) => ({ color: theme.palette.warning.main })}>BID Document Not Sent</Typography>
              </Stack>
            </StyledCard>

            <StyledCard sx={{ borderTopLeftRadius: 0, borderTopRightRadius: 0, marginTop: -1 }}>
              <Stack spacing={2}>
                <FormProvider {...methods}>
                  <BidDocumentEditorForm
                    primaryLender={bidDetails?.primaryLender}
                    secondaryLender={bidDetails?.secondaryLender}
                    loanAmount={bidDetails?.primaryLender.totalAmountFinanced.currency}
                    term={bidDetails?.primaryLender.loanTerm}
                    payment={bidDetails?.primaryLender.monthlyRepayment?.currency}
                    paymentFrequency={bidDetails?.primaryLender.paymentFrequency}
                    preferredLender={'preferred lender'}
                    priorities={bidDetails?.priorities}
                  />
                </FormProvider>

                <Divider />

                <Stack direction={'row'} justifyContent={'flex-end'} spacing={2}>
                  <LoadingButton variant={'light'} onClick={handleSave} disabled={isLoading}>
                    Save Changes
                  </LoadingButton>

                  <Button variant={'contained'} startIcon={<DescriptionOutlined fontSize={'small'} />}>
                    BID Document
                  </Button>
                </Stack>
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
