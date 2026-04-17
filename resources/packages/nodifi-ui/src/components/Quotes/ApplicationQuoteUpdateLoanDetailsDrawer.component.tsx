import CheckCircleOutlineOutlined from '@mui/icons-material/CheckCircleOutlineOutlined';
import ErrorOutline from '@mui/icons-material/ErrorOutline';
import { Alert, AlertTitle, Button, Stack, Typography } from '@mui/material';
import { EnumsApplicationsProductType, TypeOfEnumsLenderSlug } from '@nodifi/types';
import { itemDoesNotExist } from '@nodifi/utils';
import { useCallback, useMemo } from 'react';
import { useParams } from 'react-router';
import { Modal } from '../../constants';
import { useModal, useSaveLoanDetails } from '../../hooks';
import { useNotifications } from '../../providers/NotificationsProvider';
import { SelectedApplicationQuote } from '../../types';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';
import { LenderLogo } from '../common/LenderLogo.component';
import { ApplicationQuoteDetails } from './ApplicationQuoteDetails.component';
import { UnableToSetLenderContent } from './UnableToSetLenderContent.component';

export const ApplicationQuoteUpdateLoanDetailsDrawer = ({
  lender,
  isApplicationInvalidForUpdate,
  productType,
  selectedQuote,
  otherLenderName,
  isSaving,
  onSave,
}: {
  lender: TypeOfEnumsLenderSlug | null;
  productType?: string;
  isApplicationInvalidForUpdate?: boolean;
  selectedQuote?: SelectedApplicationQuote | null;
  otherLenderName?: string;
  isSaving?: boolean;
  onSave?: (onSuccess: () => void) => void;
}) => {
  const { application, quote } = useParams();
  const { mutate: saveLoanDetails, isPending: isSavingLoanDetails, isSuccess, isError, reset } = useSaveLoanDetails();
  const [, close, isOpen] = useModal(Modal.QuoteUpdateLoanDetailsDrawer);
  const { addNotification } = useNotifications();
  const [openUnableToSetLenderDialog] = useModal(Modal.UnableToSetLenderDialog);
  const [openEditPurchasesPromptDialog] = useModal(Modal.EditPurchasesPromptDialog);

  const handleSave = useCallback(() => {
    if (!application) {
      addNotification({
        title: 'Application ID is required',
        severity: 'error',
      });
      return;
    }

    if (!quote) {
      addNotification({
        title: 'Quote ID is required',
        severity: 'error',
      });
      return;
    }

    if (isApplicationInvalidForUpdate && !selectedQuote) {
      return openUnableToSetLenderDialog();
    }

    onSave?.(() =>
      saveLoanDetails(
        { application, applicationQuote: quote, lender, otherLenderName },
        {
          onSuccess: () => {
            if (
              itemDoesNotExist(
                [EnumsApplicationsProductType.PersonalLoan, EnumsApplicationsProductType.InsurancePremiumFunding],
                productType
              )
            ) {
              openEditPurchasesPromptDialog();
            }
          },
        }
      )
    );
  }, [
    application,
    quote,
    isApplicationInvalidForUpdate,
    selectedQuote,
    onSave,
    addNotification,
    openUnableToSetLenderDialog,
    saveLoanDetails,
    lender,
    otherLenderName,
    productType,
    openEditPurchasesPromptDialog,
  ]);

  const handleClose = useCallback(() => {
    reset();
    close();
  }, [close, reset]);

  const isLoading = useMemo(() => {
    return !!isSaving || isSavingLoanDetails;
  }, [isSaving, isSavingLoanDetails]);

  const invalidLenderComparison = useMemo(() => {
    return Boolean(isApplicationInvalidForUpdate && selectedQuote);
  }, [isApplicationInvalidForUpdate, selectedQuote]);

  return (
    <BaseDrawer
      open={isOpen}
      title={'Lender Details'}
      onClose={handleClose}
      secondaryAction={{
        text: 'Close',
        onClick: handleClose,
        buttonProps: {
          variant: 'light',
        },
      }}
      size={{ xs: '100%', md: '50%', lg: '35%', xl: '25%' }}
    >
      <Stack spacing={2}>
        {lender && (
          <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
            <LenderLogo name={lender} slug={lender} />
          </Stack>
        )}

        <Stack
          spacing={2}
          padding={3}
          sx={(theme) => ({ backgroundColor: theme.palette.grey[100], borderRadius: theme.spacing(0.5) })}
        >
          <Typography variant={'h4'}>Update Loan</Typography>

          {isSuccess && (
            <Alert
              icon={<CheckCircleOutlineOutlined sx={{ color: 'white' }} />}
              sx={(theme) => ({
                width: '100%',
                backgroundColor: theme.palette.success.main,
                marginBottom: theme.spacing(2),
                color: 'white',
              })}
            >
              <AlertTitle>Loan details successfully updated.</AlertTitle>
            </Alert>
          )}

          {isError && (
            <Alert icon={<ErrorOutline />} severity={'error'} sx={{ width: '100%' }}>
              <AlertTitle>Failed to update the loan details</AlertTitle>
            </Alert>
          )}

          {!isSuccess && !isError && (
            <Stack spacing={2}>
              {invalidLenderComparison && selectedQuote?.type ? (
                <UnableToSetLenderContent productType={selectedQuote.type} />
              ) : (
                <Typography>Update the loan details based on the quoted values.</Typography>
              )}
              <Stack direction={'row'} justifyContent={'flex-end'}>
                <Button
                  variant={'contained'}
                  color={'primary'}
                  onClick={handleSave}
                  loading={isLoading}
                  disabled={invalidLenderComparison}
                >
                  Update Loan
                </Button>
              </Stack>
            </Stack>
          )}
        </Stack>
        {selectedQuote && <ApplicationQuoteDetails quoteDetails={selectedQuote} />}
      </Stack>
    </BaseDrawer>
  );
};
