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
import { useApplication, useStepper } from '@/hooks';
import { customerPrioritiesFormSchema, initialPreferencesFormSchema } from '@/schemas';
import { Step } from '@/types';
import { zodResolver } from '@hookform/resolvers/zod';
import { FormProvider, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { z } from 'zod';

export const preferencesEditFormSchema = z.object({
  initialPreferences: initialPreferencesFormSchema,
  customerPriorities: customerPrioritiesFormSchema,
});

export type PreferencesEditFormSchemaType = z.infer<typeof preferencesEditFormSchema>;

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
  const { application } = useParams();
  const { data: applicationData, isSuccess: isApplicationSuccess } = useApplication(application || '');

  const methods = useForm<PreferencesEditFormSchemaType, PreferencesEditFormSchemaType>({
    resolver: zodResolver(preferencesEditFormSchema),
    defaultValues: {
      initialPreferences: {
        preferredLoanAmount: '',
        preferredBalloon: '',
        personalLoanReason: '',
        preferredTerm: '',
        preferredSettlement: '',
        preferredPayment: '',
        preferredFrequency: '',
        additionalPayments: undefined,
        preferredLender: '',
        lenderReason: '',
      },
      customerPriorities: {
        customerPriorities: [],
        otherCustomerPriorities: '',
      },
    },
    mode: 'onChange',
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
        <FormProvider {...methods}>
          {stepper.isCurrent('preferences') && <InitialPreferences loanType={applicationData?.type} />}
          {stepper.isCurrent('priorities') && <CustomerPriorities />}
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: stepper.current.nextLabel ?? 'Next',
          onClick: () => stepper.goToNext(),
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
