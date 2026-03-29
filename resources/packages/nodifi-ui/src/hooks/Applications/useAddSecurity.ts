import { clientApi } from '@nodifi/client-api';
import { toIsoDate } from '@nodifi/utils';
import { useMutation } from '@tanstack/react-query';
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
      gst: data.purchasePrice.gst,
      stampDuty: data.purchasePrice.stampDuty,
    },
    additionalDetails: {
      vin: data.additionalInformation.vin,
      nvic: data.additionalInformation.nvic,
      serialNumber: data.additionalInformation.serialNumber,
      hin: data.additionalInformation.hin,
      engineNumber: data.additionalInformation.engineNumber,
      registrationNumber: data.additionalInformation.registrationNumber,
      registrationState: data.additionalInformation.registrationState,
      buildDate: toIsoDate(data.additionalInformation.buildDate ?? null),
      complianceDate: toIsoDate(data.additionalInformation.complianceDate ?? null),
      colour: data.additionalInformation.colour,
      bodyType: data.additionalInformation.bodyType,
      transmission: data.additionalInformation.transmission,
      odometer: data.additionalInformation.odometer,
      hours: data.additionalInformation.hours,
      fuelType: data.additionalInformation.fuelType,
    },
    valuation: {
      valuerName: data.valuation.valuerName,
      valuationMethod: data.valuation.valuationMethod,
      valuationAmount: data.valuation.valuationAmount,
      valuationDate: toIsoDate(data.valuation.valuationDate ?? null),
    },
    propertyAddress: data.propertyAddress,
  };
};

export const useAddSecurity = () => {
  return useMutation({
    mutationFn: ({ application, data }: AddSecurityRequest) =>
      clientApi.post<App.Enablement.Data.Responses.SecurityFormData>(
        `applications/${application}/enablement/securities`,
        transformRequest(data)
      ),
  });
};
