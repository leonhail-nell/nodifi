import {
  DeleteDialog,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  SecuritiesEditForm,
} from '@/components';
import { Modal } from '@/constants';
import { useModal, useSecurity } from '@/hooks';
import { PurchaseParentKind } from '@/types';
import { NodifiEnumKindsPurchase } from '@/types/enums';
import { getKindById } from '@/utils';
import { zodResolver } from '@hookform/resolvers/zod';
import { Delete } from '@mui/icons-material';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import { SecuritiesEditFormSchemaType, securitiesEditFormSchema } from './SecuritiesEditForm.schema';

export const SecuritiesBrokerEdit = () => {
  const { application, security: id } = useParams();
  const { data: security, isSuccess: isSecuritySuccess } = useSecurity(application, id);
  const [open, close, isOpen] = useModal(Modal.DeleteDialog);
  const navigate = useNavigate();

  const methods = useForm<SecuritiesEditFormSchemaType, SecuritiesEditFormSchemaType>({
    resolver: zodResolver(securitiesEditFormSchema),
    defaultValues: {
      kind: security?.kind?.id,
      parentKindId: security?.parentKindId as PurchaseParentKind,
      vendorDetails: {
        vendorFound: Boolean(security?.vendorKnown) || undefined,
        vendorType: security?.vendorType || undefined,
        vendorBusiness: security?.vendorBusiness,
        vendorAddress: security?.vendorAddress,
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
              vendorType: security.vendorType || undefined,
              vendorBusiness: security.vendorBusiness,
              vendorAddress: security.vendorAddress,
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

  const handleBack = () => {
    navigate(`/securities/${application}`);
  };

  return (
    <>
      <DeleteDialog
        title="Delete"
        open={!!isOpen}
        description="Are you sure you want to delete this security from the application?"
        onDelete={() => {
          // perform delete here
          close();
        }}
        onClose={() => close()}
        onCancel={() => close()}
      />

      <PageContainer size="lg">
        <PageHeader>
          <PageTitle
            title="Security Details"
            subtitle={getKindById(NodifiEnumKindsPurchase, security.kind?.id).name || undefined}
          ></PageTitle>
        </PageHeader>

        <PageContent>
          <FormProvider {...methods}>
            <SecuritiesEditForm parentKindId={security.parentKindId} kindId={security.kind?.id as string} />
          </FormProvider>
        </PageContent>

        <PageActions
          primaryAction={{ text: 'Save', onClick: () => undefined }}
          secondaryAction={{ text: 'Back', onClick: handleBack }}
          tertiaryAction={{
            text: 'Delete',
            onClick: open,
            buttonProps: {
              variant: 'text',
              color: 'error',
            },
            icon: Delete,
          }}
        />
      </PageContainer>
    </>
  );
};
