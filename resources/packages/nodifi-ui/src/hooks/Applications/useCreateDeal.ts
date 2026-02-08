import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { CreateDealSchemaType } from '../../schemas/CreateDeal.schema';

export const useCreateDeal = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: async (data: CreateDealSchemaType) => {
      const { applicant, ...rest } = data;

      let individualApplicantId: string | undefined;
      let organisationApplicantId: string | undefined;

      if (applicant.isCreatingNew && applicant.type === 'individual' && applicant.newContact) {
        const newIndividual = await clientApi.post<App.Crm.Individuals.Data.Responses.IndividualData>('individuals', {
          firstName: applicant.newContact.firstName,
          middleName: applicant.newContact.middleName ?? null,
          lastName: applicant.newContact.lastName,
          phone: applicant.newContact.phone ?? null,
          email: applicant.newContact.email ?? null,
          duplicatesChecked: applicant.duplicatesChecked ?? false,
        });
        individualApplicantId = newIndividual.id;
      } else if (applicant.isCreatingNew && applicant.type === 'organisation' && applicant.newOrganisation) {
        const newOrganisation = await clientApi.post<App.Crm.Organisations.Data.Responses.OrganisationData>(
          'organisations',
          {
            entityType: applicant.newOrganisation.entityType,
            trustType: applicant.newOrganisation.trustType ?? null,
            abn: applicant.newOrganisation.abn ?? null,
            legalName: applicant.newOrganisation.legalName ?? null,
            businessName: applicant.newOrganisation.businessName ?? null,
            duplicatesChecked: applicant.newOrganisation.duplicatesChecked ?? false,
          }
        );
        organisationApplicantId = newOrganisation.id;
      } else if (applicant.type === 'individual') {
        individualApplicantId = applicant.id;
      } else {
        organisationApplicantId = applicant.id;
      }

      return clientApi.post<App.Crm.Deals.Data.Responses.CreateDealData>('deals', {
        ...rest,
        ...(individualApplicantId ? { individualApplicantId } : { organisationApplicantId }),
      });
    },
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['deals'] });
      queryClient.invalidateQueries({ queryKey: ['applications'] });
      queryClient.invalidateQueries({ queryKey: ['individuals'] });
      queryClient.invalidateQueries({ queryKey: ['organisations'] });
    },
  });
};
