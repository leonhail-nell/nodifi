import { AdditionalInformation, PageTitle, SecurityDetails, VendorDetails } from '@/components';
import { useSecurity } from '@/hooks';
import { PurchaseParentKind } from '@/types';
import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { FormProvider, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { SecuritiesEditFormSchemaType, securitiesEditFormSchema } from './SecuritiesEditForm.schema';

export const SecuritiesEdit = () => {
  const { application, security: id } = useParams();
  const { data: security, isSuccess: isSecuritySuccess } = useSecurity(application, id);

  const methods = useForm<SecuritiesEditFormSchemaType, SecuritiesEditFormSchemaType>({
    resolver: zodResolver(securitiesEditFormSchema),
    defaultValues: {
      kind: security?.kind?.id as PurchaseParentKind,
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
            kind: security?.kind?.id as PurchaseParentKind,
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
    <Stack direction="column">
      <PageTitle title="Security Details" subtitle="Motor Vehicle"></PageTitle>

      <FormProvider {...methods}>
        <Stack spacing={2}>
          <VendorDetails />
          <SecurityDetails />
          <AdditionalInformation security={security} />
        </Stack>
      </FormProvider>
    </Stack>
  );
};
