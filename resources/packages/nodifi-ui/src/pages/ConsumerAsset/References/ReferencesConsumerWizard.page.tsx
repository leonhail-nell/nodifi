import { zodResolver } from '@hookform/resolvers/zod';
import { useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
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
} from '../../../components';
import { useStepper } from '../../../hooks';
import { ReferenceEditorSchemaType, referenceEditorFormSchema } from '../../../schemas';
import { NodifiEnumKindsReferenceType, Step } from '../../../types';

export const ReferencesWizardSteps = {
  referenceType: 'referenceType',
  referenceDetails: 'referenceDetails',
} as const;

export type ReferencesWizardStepsType = keyof typeof ReferencesWizardSteps;

export type ReferencesWizardStepper = {
  [Key in ReferencesWizardStepsType]: Step;
};

export const ReferencesConsumerWizard = () => {
  const [referenceType, setReferenceType] = useState<NodifiEnumKindsReferenceType>();

  const methods = useForm<ReferenceEditorSchemaType>({
    defaultValues: {
      kindId: undefined,
      relationship: undefined,
      businessName: '',
      name: '',
      phone: '',
      email: '',
      address: {
        placeId: '',
        streetNumber: '',
        streetName: '',
        streetType: '',
        suburb: '',
        state: '',
        postcode: '',
        fullAddress: '',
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

  const handleSelectReferenceType = (referenceItem: AccordionSelectorItem<NodifiEnumKindsReferenceType>) => {
    setValue('kindId', referenceItem.value);
    setReferenceType(referenceItem.value);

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
export default ReferencesConsumerWizard;
