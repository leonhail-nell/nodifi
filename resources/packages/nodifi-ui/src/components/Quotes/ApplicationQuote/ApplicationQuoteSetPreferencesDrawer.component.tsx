import {
  ApplicationQuoteBidPrimaryPreferenceForm,
  ApplicationQuoteBidSecondaryPreferenceForm,
  ApplicationQuoteCpddPreferenceForm,
  BaseDrawer,
  FieldWrapper,
} from '@/components';
import { LenderLogosFromSlug, Modal } from '@/constants';
import { useModal, useSaveBidPreference, useSaveBidSecondaryPreference, useSaveCpddPreference } from '@/hooks';
import { useNotifications } from '@/providers';
import {
  BidPreferenceSchemaType,
  BidSecondaryPreferenceSchemaType,
  CpddPreferenceSchemaType,
  bidPreferenceSchema,
  bidSecondaryPreferenceSchema,
  cpddPreferenceSchema,
} from '@/schemas';
import { EnablementQuotesEnumsClientRecommendationReason, TypeOfEnumsLenderSlug } from '@/types/enums';
import { getServerError } from '@/utils';
import { zodResolver } from '@hookform/resolvers/zod';
import { Box, Stack, ToggleButton, ToggleButtonGroup } from '@mui/material';
import { useCallback, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';

type PreferenceType = 'primary' | 'secondary';

type PreferenceFor = 'bid' | 'cpdd';

interface ApplicationQuoteSetPreferencesDrawerProps {
  preferenceFor: PreferenceFor;
  lender?: TypeOfEnumsLenderSlug;
  preferenceType?: PreferenceType;
}

export const ApplicationQuoteSetPreferencesDrawer = ({
  preferenceType,
  lender,
  preferenceFor,
}: ApplicationQuoteSetPreferencesDrawerProps) => {
  const { application, quote: applicationQuote } = useParams();
  const { addNotification } = useNotifications();
  const [, close, isOpen] = useModal(Modal.ApplicationQuotePreferencesDrawer);
  const [preference, setPreference] = useState<PreferenceType>(preferenceType ?? 'primary');
  const { mutate: saveBidPreference, isLoading: isSavingBidPreference } = useSaveBidPreference();
  const { mutate: saveBidSecondaryPreference, isLoading: isSavingBidSecondaryPreference } =
    useSaveBidSecondaryPreference();
  const { mutate: saveCpddPreference, isLoading: isSavingCpddPreference } = useSaveCpddPreference();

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
      meetsTargetMarketDetermination: false,
      recommendationReason: EnablementQuotesEnumsClientRecommendationReason.ClientRequested,
      whyCustomerDoesNotMeetTargetMarket: '',
    },
  });
  const handleSubmitBidPreference = bidPreferenceMethods.handleSubmit(
    (data) => {
      if (!(application && applicationQuote && lender)) {
        addNotification({
          severity: 'error',
          description: 'Failed to save primary preference as no application or quote is in context.',
        });

        return;
      }

      saveBidPreference(
        {
          application,
          applicationQuote,
          data: {
            ...data,
            lender,
          },
        },
        {
          onSuccess: () => {
            close();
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
      );
    },
    (errors) => console.warn(errors)
  );

  const bidSecondaryPreferenceMethods = useForm<BidSecondaryPreferenceSchemaType>({
    resolver: zodResolver(bidSecondaryPreferenceSchema),
    shouldUnregister: true,
    mode: 'onBlur',
  });
  const handleSubmitBidSecondaryPreference = bidSecondaryPreferenceMethods.handleSubmit(
    (data) => {
      if (!(application && applicationQuote && lender)) {
        addNotification({
          severity: 'error',
          description: 'Failed to save secondary preference as no application or quote is in context.',
        });

        return;
      }

      saveBidSecondaryPreference(
        {
          application,
          applicationQuote,
          data: {
            ...data,
            lender,
          },
        },
        {
          onSuccess: () => {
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
      );
    },
    (errors) => console.warn(errors)
  );

  const cpddPreferenceMethods = useForm<CpddPreferenceSchemaType>({
    resolver: zodResolver(cpddPreferenceSchema),
    shouldUnregister: true,
    mode: 'onBlur',
  });
  const handleSubmitCpddPreference = cpddPreferenceMethods.handleSubmit(
    (data) => {
      if (!(application && applicationQuote && lender)) {
        addNotification({
          severity: 'error',
          description: 'Failed to save preference as no application or quote is in context.',
        });

        return;
      }

      saveCpddPreference(
        {
          application,
          applicationQuote,
          data: {
            ...data,
            lender,
          },
        },
        {
          onSuccess: () => {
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
      );
    },
    (errors) => console.warn(errors)
  );

  const handleSave = useCallback(() => {
    if (preferenceFor === 'bid' && preference === 'primary') handleSubmitBidPreference();
    if (preferenceFor === 'bid' && preference === 'secondary') handleSubmitBidSecondaryPreference();
    if (preferenceFor === 'cpdd') handleSubmitCpddPreference();
  }, [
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
              <ToggleButtonGroup exclusive fullWidth onChange={(_, value) => setPreference(value)} value={preference}>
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
    </BaseDrawer>
  );
};
