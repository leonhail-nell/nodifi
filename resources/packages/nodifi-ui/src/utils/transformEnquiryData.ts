import { EnquiryFormSchemaType } from '../schemas';

export const transformEnquiryResponse = (
  data: App.ApplicationForms.Enquiry.Data.Responses.EnquiryData
): EnquiryFormSchemaType &
  Pick<App.ApplicationForms.Enquiry.Data.Responses.EnquiryData, 'keyContacts' | 'primaryBorrower'> => {
  return {
    primaryBorrower: data.primaryBorrower,
    keyContacts: data.keyContacts ?? [],
    lendersBanking: {
      primaryBank: data.primaryBank,
      otherLenders: data.otherLenders ?? [],
      yearsWithPrimaryBank: data.tenureWithBank?.toString() ?? '',
      financialConduct: data.financialConduct,
      atoConduct: data.atoConduct,
    },
    questionBlock: {
      initialRequirements: data.initialRequirements,
      customerBackground: data.customerBackground,
      businessStrategy: data.businessStrategy,
      managementExperience: data.managementExperience,
      numberOfEmployees: data.numberOfEmployees?.toString() ?? '',
    },
  };
};
