import { zodResolver } from '@hookform/resolvers/zod';
import { Box, Stack, ToggleButton, ToggleButtonGroup } from '@mui/material';
import { TypeOfEnumsLenderSlug } from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { LenderLogosFromSlug, Modal, ProductType } from '../../constants';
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
import { getServerError, itemDoesNotExist } from '../../utils';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { ApplicationQuoteBidPrimaryPreferenceForm } from './ApplicationQuoteBidPrimaryPreferenceForm.component';
import { ApplicationQuoteBidSecondaryPreferenceForm } from './ApplicationQuoteBidSecondaryPreferenceForm.component';
import { ApplicationQuoteCpddPreferenceForm } from './ApplicationQuoteCpddPreferenceForm.component';
import { ApplicationQuoteDetails } from './ApplicationQuoteDetails.component';

export type ApplicationQuotePreferenceType = 'primary' | 'secondary';

type ApplicationQuotePreferenceFor = 'bid' | 'cpdd';

interface ApplicationQuoteSetPreferencesDrawerProps {
  preferenceFor: ApplicationQuotePreferenceFor;
  productType?: string;
  lender: TypeOfEnumsLenderSlug | null;
  isCalculatorInvalid?: boolean;
  selectedQuote?: SelectedApplicationQuote | null;
  otherLenderName?: string;
  preferenceType?: ApplicationQuotePreferenceType;
  onSave?: (onSuccess: () => void) => void;
}

export const ApplicationQuoteSetPreferencesDrawer = ({
  preferenceType,
  lender,
  isCalculatorInvalid,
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
  const { mutate: saveBidPreference, isLoading: isSavingBidPreference } = useSaveBidPreference();
  const { mutate: saveBidSecondaryPreference, isLoading: isSavingBidSecondaryPreference } =
    useSaveBidSecondaryPreference();
  const { mutate: saveCpddPreference, isLoading: isSavingCpddPreference } = useSaveCpddPreference();
  const [openEditPurchasesPromptDialog] = useModal(Modal.EditPurchasesPromptDialog);

  // The preference type (primary or secondary) can be set by the parent component,
  // and if not set we show a toggle button to set it in this component. Here we
  // default to the provided preference type, then fall back to the toggle
  // button if it is not set.
  const preference = useMemo<ApplicationQuotePreferenceType>(
    () => preferenceType ?? selectedPreference,
    [preferenceType, selectedPreference]
  );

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
              close();

              if (itemDoesNotExist([ProductType.PersonalLoan, ProductType.InsurancePremiumFunding], productType)) {
                openEditPurchasesPromptDialog();
              }

              addNotification({
                severity: 'success',
                description: 'Primary lender preference saved.',
              });
            },
            onError: (errors) => {
              addNotification({
                severity: 'error',
                description: getServerError(errors),
              });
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
              if (itemDoesNotExist([ProductType.PersonalLoan, ProductType.InsurancePremiumFunding], productType)) {
                openEditPurchasesPromptDialog();
              }

              close();
              addNotification({
                severity: 'success',
                description: 'Secondary lender preference saved.',
              });
            },
            onError: (errors) => {
              addNotification({
                severity: 'error',
                description: getServerError(errors),
              });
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
              if (itemDoesNotExist([ProductType.PersonalLoan, ProductType.InsurancePremiumFunding], productType)) {
                openEditPurchasesPromptDialog();
              }
              close();
              addNotification({
                severity: 'success',
                description: 'Lender preference saved.',
              });
            },
            onError: (errors) => {
              addNotification({
                severity: 'error',
                description: getServerError(errors),
              });
            },
          }
        )
      );
    },
    (errors) => console.error('Form errors: ', errors)
  );

  const handleSave = useCallback(() => {
    if (isCalculatorInvalid) {
      return openUnableToSetLenderDialog();
    }

    if (preferenceFor === 'bid' && preference === 'primary') handleSubmitBidPreference();
    if (preferenceFor === 'bid' && preference === 'secondary') handleSubmitBidSecondaryPreference();
    if (preferenceFor === 'cpdd') handleSubmitCpddPreference();
  }, [
    isCalculatorInvalid,
    openUnableToSetLenderDialog,
    handleSubmitBidPreference,
    handleSubmitBidSecondaryPreference,
    handleSubmitCpddPreference,
    preference,
    preferenceFor,
  ]);

  return (
    <BaseDrawer
      open={isOpen}
      title={'Select Lender'}
      onClose={close}
      primaryAction={{
        text: 'Save',
        onClick: handleSave,
        buttonProps: {
          variant: 'contained',
          loading: isSavingBidPreference || isSavingBidSecondaryPreference || isSavingCpddPreference,
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: close,
        buttonProps: {
          variant: 'light',
        },
      }}
      size={{ xs: '100%', md: '90%', lg: '70%', xl: '60%' }}
    >
      <Stack
        justifyContent={'space-evenly'}
        spacing={3}
        sx={{
          flexDirection: {
            '@': 'column',
            '@750': 'row',
          },
        }}
      >
        <Stack spacing={3}>
          {lender && (
            <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
              <Box component={'img'} maxWidth={256} height={32} src={LenderLogosFromSlug[lender]} />
            </Stack>
          )}

          {!preferenceType && preferenceFor === 'bid' && (
            <FieldWrapper
              fieldId={''}
              label="Preference"
              helpText={
                preference === 'primary'
                  ? 'The current primary preference will be replaced.'
                  : 'The current secondary preference will be replaced.'
              }
              renderField={() => (
                <ToggleButtonGroup
                  exclusive
                  fullWidth
                  onChange={(_, value) => setSelectedPreference(value)}
                  value={preference}
                >
                  <ToggleButton value={'primary'}>Primary</ToggleButton>
                  <ToggleButton value={'secondary'}>Secondary</ToggleButton>
                </ToggleButtonGroup>
              )}
            />
          )}

          {preferenceFor === 'bid' && preference === 'primary' && (
            <FormProvider {...bidPreferenceMethods}>
              <ApplicationQuoteBidPrimaryPreferenceForm />
            </FormProvider>
          )}
          {preferenceFor === 'bid' && preference === 'secondary' && (
            <FormProvider {...bidSecondaryPreferenceMethods}>
              <ApplicationQuoteBidSecondaryPreferenceForm />
            </FormProvider>
          )}
          {preferenceFor === 'cpdd' && (
            <FormProvider {...cpddPreferenceMethods}>
              <ApplicationQuoteCpddPreferenceForm />
            </FormProvider>
          )}
        </Stack>
        {selectedQuote && <ApplicationQuoteDetails quoteDetails={selectedQuote} />}
      </Stack>
    </BaseDrawer>
  );
};
