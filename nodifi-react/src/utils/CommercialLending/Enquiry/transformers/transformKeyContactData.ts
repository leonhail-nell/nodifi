import { AddPersonSchemaType } from '@/components';

export const transformKeyContactDataResponse = (
  data: App.ApplicationForms.Enquiry.Data.Responses.KeyContactData
): AddPersonSchemaType &
  Pick<App.ApplicationForms.Enquiry.Data.Responses.KeyContactData['personalDetails'], 'fullName'> => {
  return {
    personalDetails: data.personalDetails
      ? {
          firstName: data.personalDetails.firstName,
          middleName: data.personalDetails.middleName,
          lastName: data.personalDetails.lastName,
          phone: data.personalDetails.phone,
          email: data.personalDetails.email,
          address: data.personalDetails.address
            ? {
                placeId: data.personalDetails.address.id ?? undefined,
                streetNumber: data.personalDetails.address.streetNumber,
                streetName: data.personalDetails.address.streetName,
                streetType: data.personalDetails.address.streetType,
                suburb: data.personalDetails.address.suburb,
                state: data.personalDetails.address.state?.toString() ?? '',
                postcode: data.personalDetails.address.postcode,
                fullAddress: data.personalDetails.address.fullAddress,
              }
            : {
                placeId: undefined,
                streetNumber: '',
                streetName: '',
                streetType: '',
                suburb: '',
                state: '',
                postcode: '',
                fullAddress: undefined,
              },
        }
      : {
          firstName: '',
          middleName: '',
          lastName: '',
          phone: '',
          email: '',
          address: {
            placeId: undefined,
            streetNumber: '',
            streetName: '',
            streetType: '',
            suburb: '',
            state: '',
            postcode: '',
            fullAddress: undefined,
          },
        },
    fullName: data.personalDetails.fullName,
    selectExisting: false,
    personId: data.id,
    role: data.commercialRole,
  };
};
