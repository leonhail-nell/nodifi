import {
  CustomerPriorities,
  InitialPreferences,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  Steps,
} from '@/components';
import { useApplication, useEditPreferencesAndPriorities, usePreferencesAndPriorities, useStepper } from '@/hooks';
import { useNotifications } from '@/providers';
import {
  EditPreferencesAndPrioritiesFormSchemaType,
  customerPrioritiesFormSchema,
  editPreferencesAndPrioritiesFormSchema,
  initialPreferencesFormSchema,
} from '@/schemas';
import { Step } from '@/types';
import { zodResolver } from '@hookform/resolvers/zod';
import { t } from 'i18next';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const PreferencesWizardSteps = {
  preferences: 'preferences',
  priorities: 'priorities',
} as const;

export type PreferencesWizardStepsType = keyof typeof PreferencesWizardSteps;

export interface PreferencesWizardStep extends Step {
  subtitle?: string;
}

export type PreferencesWizardStepper = {
  [key in PreferencesWizardStepsType]: PreferencesWizardStep;
};

export const PreferencesConsumerWizard = () => {
  const navigate = useNavigate();
  const { application } = useParams();
  const { addNotification } = useNotifications();
  const preferences = usePreferencesAndPriorities(application);
  const { data: applicationData, isSuccess: isApplicationSuccess } = useApplication(application || '');
  const { mutate: editPreferences, isLoading: editPreferencesIsLoading } = useEditPreferencesAndPriorities(application);

  const methods = useForm<EditPreferencesAndPrioritiesFormSchemaType>({
    resolver: zodResolver(editPreferencesAndPrioritiesFormSchema),
    defaultValues: {
      initialPreferences: {
        preferredLoanAmount: '',
        preferredBalloon: '',
        personalLoanReason: null,
        preferredTerm: null,
        preferredSettlement: null,
        preferredPayment: '',
        preferredFrequency: null,
        additionalPayments: null,
        preferredLender: '',
        lenderReason: '',
      },
      customerPriorities: {
        customerPriorities: [],
        otherCustomerPriorities: '',
      },
    },
    mode: 'onChange',
    ...(preferences.isSuccess && { values: preferences.data }),
  });

  const stepper = useStepper<PreferencesWizardStepper>({
    preferences: {
      isValid: () => true,
      subtitle: 'Initial Preferences',
      back: () => true,
    },
    priorities: {
      isValid: () => true,
      subtitle: 'Customer Priorities',
      nextLabel: 'Next',
    },
  });

  const handlePreferencesNext = useCallback(async () => {
    const result = await methods.trigger('initialPreferences');

    if (result && application) {
      editPreferences(
        {
          application,
          preferences: initialPreferencesFormSchema.safeParse(methods.getValues('initialPreferences')).data,
        },
        {
          onSuccess: () => stepper.goToNext(),
          onError: () =>
            addNotification({
              severity: 'error',
              title: t('error.update', { ns: 'notification', resource: 'initial preferences' }),
            }),
        }
      );
    }
  }, [addNotification, application, editPreferences, methods, stepper]);

  const handlePrioritiesNext = useCallback(async () => {
    const result = await methods.trigger('customerPriorities');

    if (result && application) {
      editPreferences(
        {
          application,
          priorities: customerPrioritiesFormSchema.safeParse(methods.getValues('customerPriorities')).data,
        },
        {
          onSuccess: () => navigate(`../people`),
          onError: () =>
            addNotification({
              severity: 'error',
              title: t('error.update', { ns: 'notification', resource: 'customer priorities' }),
            }),
        }
      );
    }
  }, [addNotification, application, editPreferences, methods, navigate]);

  const handleNext = useCallback(() => {
    if (stepper.isCurrent('preferences')) {
      handlePreferencesNext();
    } else if (stepper.isCurrent('priorities')) {
      handlePrioritiesNext();
    }
  }, [handlePreferencesNext, handlePrioritiesNext, stepper]);

  if (!isApplicationSuccess) {
    return <PageLoader isLoading={true} />;
  }

  return (
    <PageContainer size="md" disableGutters={false}>
      <PageHeader>
        <PageTitle
          title="Preferences and Priorities"
          subtitle={stepper.current.subtitle}
          subaction={<Steps steps={2} index={stepper.index} />}
        />
      </PageHeader>

      <PageContent>
        {preferences.isLoading ? (
          <PageLoader isLoading={preferences.isLoading} />
        ) : (
          <FormProvider {...methods}>
            {stepper.isCurrent('preferences') && <InitialPreferences loanType={applicationData?.loan?.loanType} />}
            {stepper.isCurrent('priorities') && <CustomerPriorities />}
          </FormProvider>
        )}
      </PageContent>

      <PageActions
        primaryAction={{
          text: stepper.current.nextLabel ?? 'Next',
          onClick: handleNext,
          buttonProps: {
            loading: editPreferencesIsLoading,
          },
        }}
        {...(!stepper.isFirst && {
          tertiaryAction: {
            text: 'Back',
            onClick: () => stepper.goToPrevious(),
          },
        })}
      />
    </PageContainer>
  );
};
