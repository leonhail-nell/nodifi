import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { SecuritiesEditFormSchemaType } from '../../schemas';

type AddSecurityRequest = {
  application: string;
  data: SecuritiesEditFormSchemaType;
};

const transformRequest = (data: SecuritiesEditFormSchemaType) => {
  return {
    kindId: data.kindId,
    parentKindId: data.parentKindId,
    vendorDetails: {
      isVendorFound: data.vendorDetails.vendorFound,
      type: data.vendorDetails.vendorType,
      business: data.vendorDetails.vendorBusiness,
      name: data.vendorDetails.name,
      phone: data.vendorDetails.phone,
      email: data.vendorDetails.email,
      address: data.vendorDetails.vendorAddress,
    },
    securityDetails: {
      condition: data.securityDetails.condition,
      yearOfManufacture: data.securityDetails.yearOfManufacture,
      make: data.securityDetails.make,
      model: data.securityDetails.model,
      variant: data.securityDetails.variant,
    },
    priceDetails: {
      purchasePrice: data.purchasePrice.purchasePrice,
      cashDeposit: data.purchasePrice.cashDeposit,
      tradeInAmount: data.purchasePrice.tradeInAmount,
      tradeInDescription: data.purchasePrice.tradeInDescription,
      payoutAmount: data.purchasePrice.payoutAmount,
      payoutTo: data.purchasePrice.payoutTo,
    },
    additionalDetails: {
      vin: data.additionalInformation.vin,
      nvic: data.additionalInformation.nvic,
      serialNumber: data.additionalInformation.serialNumber,
      hin: data.additionalInformation.hin,
      engineNumber: data.additionalInformation.engineNumber,
      registrationNumber: data.additionalInformation.registrationNumber,
      registrationState: data.additionalInformation.registrationState,
      buildDate: data.additionalInformation.buildDate,
      complianceDate: data.additionalInformation.complianceDate,
      colour: data.additionalInformation.colour,
      bodyType: data.additionalInformation.bodyType,
      transmission: data.additionalInformation.transmission,
      odometer: data.additionalInformation.odometer,
      hours: data.additionalInformation.hours,
      fuelType: data.additionalInformation.fuelType,
    },
  };
};

export const useAddSecurity = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: AddSecurityRequest) =>
      clientApi.post<App.Enablement.Data.Responses.SecurityFormData>(
        `applications/${application}/enablement/securities`,
        transformRequest(data)
      ),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
      queryClient.invalidateQueries({ queryKey: ['deals', application, 'deal-summary'] });
      queryClient.invalidateQueries({ queryKey: ['deals', application, 'opportunity-summary'] });
    },
  });
};
