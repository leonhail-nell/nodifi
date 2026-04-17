import { zodResolver } from '@hookform/resolvers/zod';
import CheckCircleOutlineOutlined from '@mui/icons-material/CheckCircleOutlineOutlined';
import ErrorOutline from '@mui/icons-material/ErrorOutline';
import { Alert, AlertTitle, Button, Stack, ToggleButton, ToggleButtonGroup, Typography } from '@mui/material';
import { EnumsApplicationsProductType, TypeOfEnumsLenderSlug } from '@nodifi/types';
import {
  EnablementEnumsComplianceDocumentType,
  TypeOfEnablementEnumsComplianceDocumentType,
} from '@nodifi/types/src/enums';
import { getServerError, itemDoesNotExist } from '@nodifi/utils';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useParams } from 'react-router';
import { Modal } from '../../constants';
import { useModal, useSaveBidPreference, useSaveBidSecondaryPreference, useSaveCpddPreference } from '../../hooks';
import { useNotifications } from '../../providers/NotificationsProvider';
import {
  BidPreferenceSchemaType,
  BidSecondaryPreferenceSchemaType,
  CpddPreferenceSchemaType,
  bidPreferenceSchema,
  bidSecondaryPreferenceSchema,
  cpddPreferenceSchema,
} from '../../schemas';
import { SelectedApplicationQuote } from '../../types';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';
import { LenderLogo } from '../common/LenderLogo.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { ApplicationQuoteBidPrimaryPreferenceForm } from './ApplicationQuoteBidPrimaryPreferenceForm.component';
import { ApplicationQuoteBidSecondaryPreferenceForm } from './ApplicationQuoteBidSecondaryPreferenceForm.component';
import { ApplicationQuoteCpddPreferenceForm } from './ApplicationQuoteCpddPreferenceForm.component';
import { ApplicationQuoteDetails } from './ApplicationQuoteDetails.component';
import { UnableToSetLenderContent } from './UnableToSetLenderContent.component';

export type ApplicationQuotePreferenceType = 'primary' | 'secondary';

interface ApplicationQuoteSetPreferencesDrawerProps {
  preferenceFor: TypeOfEnablementEnumsComplianceDocumentType;
  productType?: string;
  lender: TypeOfEnumsLenderSlug | null;
  isApplicationInvalidForUpdate?: boolean;
  selectedQuote?: SelectedApplicationQuote | null;
  otherLenderName?: string;
  preferenceType?: ApplicationQuotePreferenceType;
  onSave?: (onSuccess: () => void) => void;
}

export const ApplicationQuoteSetPreferencesDrawer = ({
  preferenceType,
  lender,
  isApplicationInvalidForUpdate,
  productType,
  selectedQuote,
  otherLenderName,
  preferenceFor,
  onSave,
}: ApplicationQuoteSetPreferencesDrawerProps) => {
  const { application, quote: applicationQuote } = useParams();
  const { addNotification } = useNotifications();
  const [, close, isOpen] = useModal(Modal.ApplicationQuotePreferencesDrawer);
  const [openUnableToSetLenderDialog] = useModal(Modal.UnableToSetLenderDialog);
  const [selectedPreference, setSelectedPreference] = useState<ApplicationQuotePreferenceType>(
    preferenceType ?? 'primary'
  );
  const [showComplianceQuestions, setShowComplianceQuestions] = useState(false);
  const [errors, setErrors] = useState('');
  const [saved, setSaved] = useState(false);
  const {
    mutate: saveBidPreference,
    isPending: isSavingBidPreference,
    isSuccess: saveBidPreferenceSuccess,
    isError: saveBidPreferenceError,
  } = useSaveBidPreference();
  const {
    mutate: saveBidSecondaryPreference,
    isPending: isSavingBidSecondaryPreference,
    isSuccess: saveBidSecondaryPreferenceSuccess,
    isError: saveBidSecondaryPreferenceError,
  } = useSaveBidSecondaryPreference();
  const {
    mutate: saveCpddPreference,
    isPending: isSavingCpddPreference,
    isSuccess: saveCpddSuccess,
    isError: saveCpddPreferenceError,
  } = useSaveCpddPreference();
  const [openEditPurchasesPromptDialog] = useModal(Modal.EditPurchasesPromptDialog);

  // The preference type (primary or secondary) can be set by the parent component,
  // and if not set we show a toggle button to set it in this component. Here we
  // default to the provided preference type, then fall back to the toggle
  // button if it is not set.
  const preference = useMemo<ApplicationQuotePreferenceType>(
    () => preferenceType ?? selectedPreference,
    [preferenceType, selectedPreference]
  );

  const invalidLenderComparison = useMemo(() => {
    return Boolean(isApplicationInvalidForUpdate && selectedQuote);
  }, [isApplicationInvalidForUpdate, selectedQuote]);

  const bidPreferenceMethods = useForm<BidPreferenceSchemaType>({
    resolver: zodResolver(bidPreferenceSchema),
    shouldUnregister: true,
    mode: 'onBlur',
    defaultValues: {
      cost: '',
      customerStatedPriorities: '',
      customerStatedNeedsAndObjectives: '',
      customerPersonalCircumstances: '',
      otherRationaleOrComments: '',
      meetsTargetMarketDetermination: null,
      whyCustomerDoesNotMeetTargetMarket: '',
    },
  });

  const handleSubmitBidPreference = bidPreferenceMethods.handleSubmit(
    (data) => {
      if (!(application && applicationQuote)) {
        addNotification({
          severity: 'error',
          description: 'Failed to save primary preference as no application or quote is in context.',
        });

        return;
      }

      onSave?.(() =>
        saveBidPreference(
          {
            application,
            applicationQuote,
            data: {
              ...data,
              lender,
              otherLenderName,
            },
          },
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
            onError: (errors) => {
              setErrors(getServerError(errors));
            },
          }
        )
      );
    },
    (errors) => console.error('Form errors: ', errors)
  );

  const bidSecondaryPreferenceMethods = useForm<BidSecondaryPreferenceSchemaType>({
    resolver: zodResolver(bidSecondaryPreferenceSchema),
    shouldUnregister: true,
    mode: 'onBlur',
    defaultValues: {
      recommendationReason: '',
    },
  });

  const handleSubmitBidSecondaryPreference = bidSecondaryPreferenceMethods.handleSubmit(
    (data) => {
      if (!(application && applicationQuote)) {
        addNotification({
          severity: 'error',
          description: 'Failed to save secondary preference as no application or quote is in context.',
        });

        return;
      }

      onSave?.(() =>
        saveBidSecondaryPreference(
          {
            application,
            applicationQuote,
            data: {
              ...data,
              lender,
              otherLenderName,
            },
          },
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
            onError: (errors) => {
              setErrors(getServerError(errors));
            },
          }
        )
      );
    },
    (errors) => console.error('Form errors: ', errors)
  );

  const cpddPreferenceMethods = useForm<CpddPreferenceSchemaType>({
    resolver: zodResolver(cpddPreferenceSchema),
    shouldUnregister: true,
    mode: 'onBlur',
    defaultValues: {
      meetsTargetMarketDetermination: null,
      whyCustomerDoesNotMeetTargetMarket: '',
    },
  });

  const handleSubmitCpddPreference = cpddPreferenceMethods.handleSubmit(
    (data) => {
      if (!(application && applicationQuote)) {
        addNotification({
          severity: 'error',
          description: 'Failed to save preference as no application or quote is in context.',
        });

        return;
      }

      onSave?.(() =>
        saveCpddPreference(
          {
            application,
            applicationQuote,
            data: {
              ...data,
              lender,
              otherLenderName,
            },
          },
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
            onError: (errors) => {
              setErrors(getServerError(errors));
            },
          }
        )
      );
    },
    (errors) => console.error('Form errors: ', errors)
  );

  const successMessage = useMemo(() => {
    if (saveBidSecondaryPreferenceSuccess) return 'Alternative lender successfully updated.';
    if (saveCpddSuccess || saveBidPreferenceSuccess) return 'Preferred lender successfully updated.';

    return null;
  }, [saveBidSecondaryPreferenceSuccess, saveCpddSuccess, saveBidPreferenceSuccess]);

  const handleSave = useCallback(() => {
    if (isApplicationInvalidForUpdate) {
      return openUnableToSetLenderDialog();
    }

    if (preferenceFor === EnablementEnumsComplianceDocumentType.Bid && preference === 'primary')
      handleSubmitBidPreference();
    if (preferenceFor === EnablementEnumsComplianceDocumentType.Bid && preference === 'secondary')
      handleSubmitBidSecondaryPreference();
    if (preferenceFor === EnablementEnumsComplianceDocumentType.Cpdd) handleSubmitCpddPreference();
  }, [
    isApplicationInvalidForUpdate,
    openUnableToSetLenderDialog,
    handleSubmitBidPreference,
    handleSubmitBidSecondaryPreference,
    handleSubmitCpddPreference,
    preference,
    preferenceFor,
  ]);

  const handleClose = useCallback(() => {
    setSaved(false);
    setShowComplianceQuestions(false);
    close();
  }, [setSaved, close, setShowComplianceQuestions]);

  useEffect(() => {
    if (successMessage) {
      setSaved(true);
    }
  }, [successMessage, setSaved]);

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

          {successMessage && saved && (
            <Alert
              icon={<CheckCircleOutlineOutlined sx={{ color: 'white' }} />}
              sx={(theme) => ({
                width: '100%',
                backgroundColor: theme.palette.success.main,
                marginBottom: theme.spacing(2),
                color: 'white',
              })}
            >
              <AlertTitle>{successMessage}</AlertTitle>
            </Alert>
          )}

          {(saveBidPreferenceError || saveBidSecondaryPreferenceError || saveCpddPreferenceError) && (
            <Alert icon={<ErrorOutline />} severity={'error'} sx={{ width: '100%' }}>
              <AlertTitle>{`Failed to save, ${errors}`}</AlertTitle>
            </Alert>
          )}

          {!saved && (
            <Stack spacing={2}>
              {invalidLenderComparison && selectedQuote?.type ? (
                <UnableToSetLenderContent productType={selectedQuote?.type} />
              ) : (
                <>
                  {preferenceFor === EnablementEnumsComplianceDocumentType.Bid && (
                    <Typography>Update the loan details or alternative lender based on the quoted values.</Typography>
                  )}

                  {preferenceFor === EnablementEnumsComplianceDocumentType.Cpdd && (
                    <Typography>Update the loan details based on the quoted values.</Typography>
                  )}

                  {!preferenceType && preferenceFor === EnablementEnumsComplianceDocumentType.Bid && (
                    <FieldWrapper
                      fieldId={''}
                      label="Preference"
                      renderField={() => (
                        <ToggleButtonGroup
                          exclusive
                          fullWidth
                          onChange={(_, value) => setSelectedPreference(value)}
                          sx={{ backgroundColor: (theme) => theme.palette.common.white }}
                          value={preference}
                        >
                          <ToggleButton value={'primary'}>Preferred</ToggleButton>
                          <ToggleButton value={'secondary'}>Alternative</ToggleButton>
                        </ToggleButtonGroup>
                      )}
                    />
                  )}

                  {preferenceFor === EnablementEnumsComplianceDocumentType.Bid &&
                    preference === 'primary' &&
                    showComplianceQuestions && (
                      <FormProvider {...bidPreferenceMethods}>
                        <ApplicationQuoteBidPrimaryPreferenceForm />
                      </FormProvider>
                    )}

                  {preferenceFor === EnablementEnumsComplianceDocumentType.Bid &&
                    preference === 'secondary' &&
                    showComplianceQuestions && (
                      <FormProvider {...bidSecondaryPreferenceMethods}>
                        <ApplicationQuoteBidSecondaryPreferenceForm />
                      </FormProvider>
                    )}

                  {preferenceFor === EnablementEnumsComplianceDocumentType.Cpdd && showComplianceQuestions && (
                    <FormProvider {...cpddPreferenceMethods}>
                      <ApplicationQuoteCpddPreferenceForm />
                    </FormProvider>
                  )}
                </>
              )}

              <Stack direction={'row'} justifyContent={'space-between'}>
                <Button
                  variant={'text'}
                  color={'info'}
                  onClick={() => setShowComplianceQuestions(!showComplianceQuestions)}
                  disabled={invalidLenderComparison}
                >
                  {showComplianceQuestions ? 'Hide Compliance Questions' : 'Show Compliance Questions'}
                </Button>
                <Button
                  variant={'contained'}
                  color={'primary'}
                  onClick={handleSave}
                  loading={isSavingBidPreference || isSavingBidSecondaryPreference || isSavingCpddPreference}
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
