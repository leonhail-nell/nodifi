import { ActionBar, PageContainer, PageTitle, SecuritiesEditForm } from '@/components';
import { useSecurity } from '@/hooks';
import { PurchaseParentKind } from '@/types';
import { NodifiEnumKindsPurchase } from '@/types/enums';
import { getKindById } from '@/utils';
import { zodResolver } from '@hookform/resolvers/zod';
import { Delete } from '@mui/icons-material';
import { FormProvider, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { SecuritiesEditFormSchemaType, securitiesEditFormSchema } from './SecuritiesEditForm.schema';

export const SecuritiesEdit = () => {
  const { application, security: id } = useParams();
  const { data: security, isSuccess: isSecuritySuccess } = useSecurity(application, id);

  const methods = useForm<SecuritiesEditFormSchemaType, SecuritiesEditFormSchemaType>({
    resolver: zodResolver(securitiesEditFormSchema),
    defaultValues: {
      kind: security?.kind?.id,
      parentKindId: security?.parentKindId as PurchaseParentKind,
      vendorDetails: {
        vendorFound: Boolean(security?.vendorKnown) || undefined,
        name: security?.vendorName,
        phone: security?.vendorPhone,
        email: security?.vendorEmail,
      },
      securityDetails: {
        condition: security?.condition || undefined,
        nvic: security?.nvic,
        yearOfManufacture: security?.yearOfManufacture?.toString() || '',
        make: security?.make,
        model: security?.model,
        variant: security?.variant,
      },
      purchasePrice: {
        purchasePrice: security?.purchasePrice?.value || '',
        cashDeposit: security?.cashDeposit?.value || '',
        tradeInAmount: security?.tradeInAmount?.value || '',
        tradeInDescription: security?.tradeInDescription,
        payoutAmount: security?.payoutAmount?.value || '',
        payoutTo: security?.payoutTo,
      },
      additionalInformation: {
        nvic: security?.nvic,
        vin: security?.vin,
        serialNumber: security?.serialNumber,
        engineNumber: security?.engineNumber,
        hin: security?.hin,
        registrationNumber: security?.registrationNumber,
        registrationState: security?.registrationState || undefined,
        buildDate: security?.buildDate ? new Date(security?.buildDate) : undefined,
        complianceDate: security?.complianceDate ? new Date(security?.complianceDate) : undefined,
        colour: security?.colour,
        bodyType: security?.bodyType || undefined,
        transmission: security?.transmission || undefined,
        odometer: security?.odometer?.toString() || '',
        hours: security?.hours?.toString() || '',
        fuelType: security?.fuelType || undefined,
      },
    },
    ...(isSecuritySuccess && security
      ? {
          values: {
            kind: security?.kind?.id,
            parentKindId: security?.parentKindId as PurchaseParentKind,
            vendorDetails: {
              vendorFound: Boolean(security?.vendorKnown) || undefined,
              name: security.vendorName,
              phone: security.vendorPhone,
              email: security.vendorEmail,
            },
            securityDetails: {
              condition: security.condition || undefined,
              nvic: security.nvic,
              yearOfManufacture: security.yearOfManufacture?.toString() || '',
              make: security.make,
              model: security.model,
              variant: security.variant,
            },
            purchasePrice: {
              purchasePrice: security.purchasePrice?.value || '',
              cashDeposit: security.cashDeposit?.value || '',
              tradeInAmount: security.tradeInAmount?.value || '',
              tradeInDescription: security.tradeInDescription,
              payoutAmount: security.payoutAmount?.value || '',
              payoutTo: security?.payoutTo,
            },
            additionalInformation: {
              nvic: security.nvic,
              vin: security.vin,
              serialNumber: security.serialNumber,
              engineNumber: security.engineNumber,
              hin: security.hin,
              registrationNumber: security.registrationNumber,
              registrationState: security.registrationState || undefined,
              buildDate: security.buildDate ? new Date(security.buildDate) : undefined,
              complianceDate: security.complianceDate ? new Date(security.complianceDate) : undefined,
              colour: security.colour,
              bodyType: security.bodyType || undefined,
              transmission: security.transmission || undefined,
              odometer: security.odometer?.toString() || '',
              hours: security.hours?.toString() || '',
              fuelType: security.fuelType || undefined,
            },
          },
        }
      : null),
    mode: 'onChange',
  });

  if (!isSecuritySuccess) {
    return <></>;
  }

  return (
    <PageContainer>
      <PageTitle
        title="Security Details"
        subtitle={getKindById(NodifiEnumKindsPurchase, security.kind?.id).name || undefined}
      ></PageTitle>

      <FormProvider {...methods}>
        <SecuritiesEditForm parentKindId={security.parentKindId} kindId={security.kind?.id as string} />

        <ActionBar
          primaryAction={{ text: 'Save', onClick: methods.handleSubmit((data) => console.log(data)) }}
          secondaryAction={{ text: 'Back', onClick: methods.handleSubmit((data) => console.log(data)) }}
          tertiaryAction={{
            text: 'Delete',
            onClick: methods.handleSubmit((data) => console.log(data)),
            buttonProps: {
              variant: 'text',
              color: 'error',
            },
            icon: Delete,
          }}
        />
      </FormProvider>
    </PageContainer>
  );
};
