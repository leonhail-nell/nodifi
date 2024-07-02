import {
  CreateReferralForm,
  CreateReferralSummaryForm,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@/components';
import { useStepper } from '@/hooks';
import {
  CreateReferralWizardSchemaType,
  createReferralFormSchema,
  createReferralFormSummarySchema,
  createReferralWizardSchema,
} from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { ChevronLeft, ChevronRight, ForwardToInbox, Send } from '@mui/icons-material';
import { Stack } from '@mui/material';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';

type Step = {
  stepName: CreateReferralWizardStepsType;
  isValid: () => boolean | Promise<boolean | undefined> | void;
  onNext?: () => void;
};

export const CreateReferralWizardSteps = {
  createReferralForm: 'createReferralForm',
  createReferralSummaryForm: 'createReferralSummaryForm',
} as const;

export type CreateReferralWizardStepsType = keyof typeof CreateReferralWizardSteps;

export type CreateReferralWizardStepper = {
  [Key in CreateReferralWizardStepsType]: Step;
};

export const CreateReferralWizard = () => {
  const methods = useForm<CreateReferralWizardSchemaType>({
    defaultValues: {
      createReferralForm: {
        loanAmount: '',
        isBusinessUse: undefined,
        loanType: 'Unsecured',
        isNovatedLease: false,
        employerName: null,
        submissionNotes: '',
        firstName: '',
        lastName: '',
        mobileNumber: '',
        otherContactNumber: '',
        email: '',
        isSupplyClientDetails: undefined,
      },
      createReferralFormSummary: {
        referralHubId: '',
        referralType: '',
      },
    },
    resolver: zodResolver(createReferralWizardSchema),
    mode: 'onBlur',
  });

  const { handleSubmit, trigger, getValues } = methods;

  const onSubmit = useCallback(() => {}, []);

  const validateCreateReferralFormStep = useCallback(() => {
    trigger('createReferralForm');

    createReferralFormSchema.safeParse(getValues('createReferralForm')).success;
  }, [trigger, getValues]);

  const validateCreateReferralSummaryFormStep = useCallback(() => {
    trigger('createReferralFormSummary');

    return createReferralFormSummarySchema.safeParse(getValues('createReferralFormSummary')).success;
  }, [trigger, getValues]);

  const handleSubmitWizard = async () => {
    if (await stepper.current.isValid()) {
      await handleSubmit(onSubmit)();
    }
  };

  const stepper = useStepper<CreateReferralWizardStepper>({
    createReferralForm: {
      stepName: CreateReferralWizardSteps.createReferralForm,
      isValid: () => validateCreateReferralFormStep(),
    },
    createReferralSummaryForm: {
      stepName: CreateReferralWizardSteps.createReferralSummaryForm,
      isValid: () => validateCreateReferralSummaryFormStep(),
      onNext: () => handleSubmitWizard(),
    },
  });

  const handleNextStep = useCallback(async () => {
    if (stepper.current.onNext) {
      return stepper.current.onNext();
    }

    if (await stepper.current.isValid()) {
      return stepper.goToNext();
    }
  }, [stepper]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <Stack direction={'row'} spacing={2}>
          <ForwardToInbox fontSize="large" color={'primary'} />
          <PageTitle title="New Referral" />
        </Stack>
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          {stepper.isCurrent(CreateReferralWizardSteps.createReferralForm) && <CreateReferralForm />}
          {stepper.isCurrent(CreateReferralWizardSteps.createReferralSummaryForm) && <CreateReferralSummaryForm />}
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: stepper.isLast ? 'Submit Referral' : 'Next',
          onClick: handleNextStep,
          buttonProps: {
            loading: false,
            endIcon: stepper.isFirst ? <ChevronRight /> : undefined,
            startIcon: stepper.isLast ? <Send /> : undefined,
          },
        }}
        {...(!stepper.isFirst && {
          tertiaryAction: {
            text: 'Back',
            onClick: () => stepper.goToPrevious(),
            buttonProps: {
              startIcon: <ChevronLeft />,
            },
          },
        })}
      />
    </PageContainer>
  );
};
