import { useHttpClientContext } from '@/providers';
import { SecuritiesEditFormSchemaType } from '@/schemas';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type useUpdateSecurityRequest = {
  application?: string;
  security?: string;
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
      contactName: '',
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

export const useUpdateSecurity = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, security, data }: useUpdateSecurityRequest) =>
      client.patch(`applications/${application}/enablement/securities/${security}`, transformRequest(data)),
    onSuccess: (_, { application, security }) => {
      queryClient.resetQueries(['useGetSecurity', application, security]);
      queryClient.resetQueries(['useGetSecurities', application]);
      queryClient.resetQueries(['useGetLoanSpecificDetails']);
    },
  });
};
