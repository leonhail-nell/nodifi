import { zodResolver } from '@hookform/resolvers/zod';
import { t } from '@nodifi/i18n';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  CustomerPriorities,
  EditPreferencesAndPrioritiesFormSchemaType,
  IStep,
  InitialPreferences,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  Steps,
  UnsavedChangesDialog,
  customerPrioritiesFormSchema,
  editPreferencesAndPrioritiesFormSchema,
  initialPreferencesFormSchema,
  useApplication,
  useEditPreferencesAndPriorities,
  useNotifications,
  usePreferencesAndPriorities,
  useStepper,
} from '@nodifi/ui';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

const PreferencesWizardSteps = {
  initialPreferences: 'initialPreferences',
  customerPriorities: 'customerPriorities',
} as const;

type PreferencesWizardStepsType = keyof typeof PreferencesWizardSteps;

interface PreferencesWizardStep extends IStep {
  step: PreferencesWizardStepsType;
  subtitle?: string;
}

type PreferencesWizardStepper = {
  [key in PreferencesWizardStepsType]: PreferencesWizardStep;
};

const PreferencesConsumerWizard = () => {
  const navigate = useNavigate();
  const { application } = useParams();
  const { addNotification } = useNotifications();
  const {
    data: preferences,
    isSuccess: isPreferencesSuccess,
    isLoading: isPreferencesLoading,
  } = usePreferencesAndPriorities(application);
  const { data: applicationData, isSuccess: isApplicationSuccess } = useApplication(application || '');
  const { mutate: editPreferences, isLoading: editPreferencesIsLoading } = useEditPreferencesAndPriorities({
    onSuccess: () => addNotification({ severity: 'success', title: 'Saved preferences and priorities' }),
    onError: () => addNotification({ severity: 'error', title: 'Failed to save preferences and priorities' }),
  });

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
    mode: 'onBlur',
    ...(isPreferencesSuccess && { values: preferences }),
  });
  const {
    formState: { isValid, isDirty },
  } = methods;

  const stepper = useStepper<PreferencesWizardStepper>({
    initialPreferences: {
      isValid: () => true,
      step: PreferencesWizardSteps.initialPreferences,
      subtitle: 'Initial Preferences',
      back: () => true,
    },
    customerPriorities: {
      isValid: () => true,
      step: PreferencesWizardSteps.customerPriorities,
      subtitle: 'Customer Priorities',
      nextLabel: 'Next',
    },
  });

  const handlePreferencesNext = useCallback(
    async (step: PreferencesWizardStepsType, onSuccess?: () => void) => {
      const result = await methods.trigger(step);

      const data = stepper.isCurrent('initialPreferences')
        ? { preferences: initialPreferencesFormSchema.safeParse(methods.getValues(step)).data }
        : { priorities: customerPrioritiesFormSchema.safeParse(methods.getValues(step)).data };

      if (result && application) {
        editPreferences(
          {
            application,
            ...data,
          },
          {
            onSuccess,
            onError: () =>
              addNotification({
                severity: 'error',
                title: t('error.update', { ns: 'notification', resource: 'initial preferences' }),
              }),
          }
        );
      }
    },
    [addNotification, application, editPreferences, methods, stepper]
  );

  const handleNext = useCallback(() => {
    handlePreferencesNext(
      stepper.current.step,
      stepper.isLast
        ? () => navigate(paths.applications.application.individual.people.href(application))
        : () => stepper.goToNext()
    );
  }, [handlePreferencesNext, navigate, stepper, application]);

  const handleSaveOnNavigate = useCallback(async () => {
    if (!isDirty) return;

    handlePreferencesNext(stepper.current.step);
  }, [handlePreferencesNext, isDirty, stepper]);

  if (!isApplicationSuccess) {
    return <PageLoader isLoading={true} />;
  }

  return (
    <>
      <UnsavedChangesDialog shouldBlock={!isValid && isDirty} onNavigate={handleSaveOnNavigate} />

      <PageContainer size="md" disableGutters={false}>
        <PageHeader>
          <PageTitle
            title="Preferences and Priorities"
            subtitle={stepper.current.subtitle}
            subaction={<Steps steps={2} index={stepper.index} />}
          />
        </PageHeader>

        <PageContent>
          {isPreferencesLoading ? (
            <PageLoader isLoading={isPreferencesLoading} />
          ) : (
            <FormProvider {...methods}>
              {stepper.isCurrent('initialPreferences') && (
                <InitialPreferences loanType={applicationData?.loan?.loanType} />
              )}
              {stepper.isCurrent('customerPriorities') && <CustomerPriorities />}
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
    </>
  );
};

export default PreferencesConsumerWizard;
