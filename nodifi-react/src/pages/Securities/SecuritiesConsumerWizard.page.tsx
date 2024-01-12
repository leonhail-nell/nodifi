import {
  AccordionSelectorItem,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PurchasePrice,
  SecuritiesTypeSelector,
  SecurityDetails,
  TypeSelectorValue,
  VendorDetails,
} from '@/components';
import { useStepper } from '@/hooks';
import { NodifiEnumKindsPurchase } from '@/types/enums';
import { getKindById } from '@/utils';
import { zodResolver } from '@hookform/resolvers/zod';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import { SecuritiesEditFormSchemaType, securitiesEditFormSchema } from './SecuritiesEditForm.schema';

type Step = {
  isValid: () => boolean | Promise<boolean | undefined> | void;
  back?: () => void;
  onNext?: () => void;
  nextLabel?: string;
};

export const SecuritiesWizardSteps = {
  kindSelection: 'kindSelection',
  vendorDetails: 'vendorDetails',
  securityDetails: 'securityDetails',
  purchasePrice: 'purchasePrice',
} as const;

export type SecuritiesWizardStepsType = keyof typeof SecuritiesWizardSteps;

export type SecuritiesWizardStepper = {
  [Key in SecuritiesWizardStepsType]: Step;
};

export const SecuritiesConsumerWizard = () => {
  const methods = useForm<SecuritiesEditFormSchemaType, SecuritiesEditFormSchemaType>({
    resolver: zodResolver(securitiesEditFormSchema),
    defaultValues: {
      kind: undefined,
      parentKindId: undefined,
      vendorDetails: {
        vendorFound: undefined,
        name: undefined,
        phone: undefined,
        email: undefined,
      },
      securityDetails: {
        condition: undefined,
        nvic: undefined,
        yearOfManufacture: '',
        make: undefined,
        model: undefined,
        variant: undefined,
      },
      additionalInformation: {
        nvic: undefined,
        vin: undefined,
        serialNumber: undefined,
        engineNumber: undefined,
        hin: undefined,
        registrationNumber: undefined,
        registrationState: undefined,
        buildDate: undefined,
        complianceDate: undefined,
        colour: undefined,
        bodyType: undefined,
        transmission: undefined,
        odometer: '',
        hours: '',
        fuelType: undefined,
      },
      purchasePrice: {
        purchasePrice: '',
        cashDeposit: '',
        tradeInAmount: '',
        tradeInDescription: '',
        payoutAmount: '',
        payoutTo: '',
      },
    },
    mode: 'onChange',
  });
  const stepper = useStepper<SecuritiesWizardStepper>({
    kindSelection: {
      isValid: () => true,
      back: () => true,
    },
    vendorDetails: {
      isValid: () => true,
      back: () => true,
    },
    securityDetails: {
      back: () => {},
      isValid: () => true,
    },
    purchasePrice: {
      isValid: () => true,
      nextLabel: 'Save Security',
    },
  });
  const navigate = useNavigate();
  const params = useParams();

  const handleNavigateBack = () => {
    if (stepper.isFirst) {
      const applicationId = params?.application;

      navigate(`/securities/${applicationId}/consumer`);

      return;
    }
    stepper.goToPrevious();
  };

  const handleSelectSecurityType = (value: AccordionSelectorItem<TypeSelectorValue>) => {
    methods.setValue('parentKindId', value.value.parentKind);
    methods.setValue('kind', value.value.kind);
    stepper.goToNext();
  };

  return (
    <PageContainer size={stepper.isFirst ? 'sm' : 'lg'}>
      <PageHeader>
        <NavigationBack buttonProps={{ onClick: handleNavigateBack }} />

        <PageTitle
          title="Add Security"
          subtitle={getKindById(NodifiEnumKindsPurchase, methods.getValues('kind')).name}
        />
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          {stepper.isCurrent('kindSelection') && <SecuritiesTypeSelector onSelected={handleSelectSecurityType} />}
          {stepper.isCurrent('vendorDetails') && <VendorDetails />}
          {stepper.isCurrent('securityDetails') && <SecurityDetails />}
          {stepper.isCurrent('purchasePrice') && <PurchasePrice />}
        </FormProvider>
      </PageContent>

      {!stepper.isFirst && (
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
      )}
    </PageContainer>
  );
};
