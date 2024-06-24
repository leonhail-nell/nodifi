import {
  AccordionSelectorItem,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  ReferenceEditor,
  ReferencesTypeSelector,
} from '@/components';
import { ReferenceBaseTypeKinds, RelationshipOptions } from '@/constants';
import { useStepper } from '@/hooks';
import { referenceEditorFormSchema } from '@/schemas';
import { Step, TypeOfReferenceBaseTypes } from '@/types';
import { zodResolver } from '@hookform/resolvers/zod';
import { useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const ReferencesWizardSteps = {
  referenceType: 'referenceType',
  referenceDetails: 'referenceDetails',
} as const;

export type ReferencesWizardStepsType = keyof typeof ReferencesWizardSteps;

export type ReferencesWizardStepper = {
  [Key in ReferencesWizardStepsType]: Step;
};

export const ReferencesConsumerWizard = () => {
  const [referenceType, setReferenceType] = useState<TypeOfReferenceBaseTypes>();

  const methods = useForm<ReferenceEditor>({
    defaultValues: {
      referenceEditor: {
        referenceType: undefined,
        relationship: undefined,
        businessName: '',
        contactName: '',
        contactPhone: '',
        email: '',
        address: '',
      },
    },
    mode: 'onBlur',
    resolver: zodResolver(referenceEditorFormSchema),
  });
  const stepper = useStepper<ReferencesWizardStepper>({
    referenceType: {
      isValid: () => true,
      back: () => true,
    },
    referenceDetails: {
      isValid: () => true,
      back: () => true,
    },
  });
  const navigate = useNavigate();
  const { application } = useParams();
  const { reset, setValue } = methods;

  const handleNavigateBack = () => {
    if (stepper.isFirst) {
      navigate(`/references/${application}/consumer`);
      return;
    }

    reset();
    stepper.goToPrevious();
  };

  const handleSelectReferenceType = (referenceItem: AccordionSelectorItem<TypeOfReferenceBaseTypes>) => {
    setValue('referenceEditor.referenceType', ReferenceBaseTypeKinds[referenceItem.value]);
    setReferenceType(referenceItem.value);

    if (RelationshipOptions[referenceItem.value].length === 1) {
      setValue('referenceEditor.relationship', RelationshipOptions[referenceItem.value][0]!.value);
    }

    stepper.goToNext();
  };

  return (
    <PageContainer size={stepper.isFirst ? 'sm' : 'md'}>
      <PageHeader>
        <NavigationBack buttonProps={{ onClick: handleNavigateBack }} />

        <PageTitle title="Add Reference" />
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          {stepper.isCurrent('referenceType') && <ReferencesTypeSelector onSelected={handleSelectReferenceType} />}
          {stepper.isCurrent('referenceDetails') && <ReferenceEditor referenceBaseType={referenceType} />}
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: stepper.isLast ? 'Save Reference' : 'Next',
          onClick: () => stepper.goToNext(),
          buttonProps: {
            disabled: stepper.isFirst,
          },
        }}
      />
    </PageContainer>
  );
};
