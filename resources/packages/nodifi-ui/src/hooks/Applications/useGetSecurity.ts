import {
  TypeOfNodifiEnumBodyType,
  TypeOfNodifiEnumFuelType,
  TypeOfNodifiEnumTransmission,
  TypeOfNodifiEnumValuesState,
} from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { SecuritiesEditFormSchemaType } from '../../schemas';

const transformResponse = (data: App.Enablement.Data.Responses.SecurityFormData): SecuritiesEditFormSchemaType => {
  const { vendorDetails, securityDetails, priceDetails, additionalDetails } = data;

  return {
    kindId: data.kind ?? '',
    parentKindId: data.parentKindId ?? '',
    vendorDetails: {
      vendorFound: vendorDetails.isVendorFound,
      vendorType: vendorDetails.type ?? undefined,
      vendorBusiness: vendorDetails.business,
      name: vendorDetails.name,
      phone: vendorDetails.phone,
      email: vendorDetails.email,
      vendorAddress: vendorDetails.address,
    },
    securityDetails: {
      condition: securityDetails.condition ?? undefined,
      yearOfManufacture: securityDetails.yearOfManufacture ?? undefined,
      make: securityDetails.make,
      model: securityDetails.model,
      variant: securityDetails.variant,
    },
    purchasePrice: {
      purchasePrice: priceDetails.purchasePrice?.value ?? '',
      cashDeposit: priceDetails.cashDeposit?.value ?? '',
      tradeInAmount: priceDetails.tradeInAmount?.value ?? '',
      tradeInDescription: priceDetails.tradeInDescription ?? '',
      payoutAmount: priceDetails.payoutAmount?.value ?? '',
      payoutTo: priceDetails.payoutTo,
    },
    additionalInformation: {
      nvic: additionalDetails.nvic,
      vin: additionalDetails.vin,
      serialNumber: additionalDetails.serialNumber,
      engineNumber: additionalDetails.engineNumber,
      hin: additionalDetails.hin,
      registrationNumber: additionalDetails.registrationNumber,
      registrationState: additionalDetails.registrationState as TypeOfNodifiEnumValuesState,
      buildDate: additionalDetails.buildDate ? new Date(additionalDetails.buildDate) : null,
      complianceDate: additionalDetails.complianceDate ? new Date(additionalDetails.complianceDate) : null,
      colour: additionalDetails.colour,
      bodyType: additionalDetails.bodyType as TypeOfNodifiEnumBodyType,
      transmission: additionalDetails.transmission as TypeOfNodifiEnumTransmission,
      odometer: additionalDetails.odometer,
      hours: additionalDetails.hours,
      fuelType: additionalDetails.fuelType as TypeOfNodifiEnumFuelType,
    },
  };
};

export const useGetSecurity = (application?: string, security?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'enablement', 'securities', security],
    queryFn: () =>
      client.get<App.Enablement.Data.Responses.SecurityFormData>(
        `applications/${application}/enablement/securities/${security}`
      ),
    enabled: !!application && !!security,
    ...options,
    select: transformResponse,
  });
};
