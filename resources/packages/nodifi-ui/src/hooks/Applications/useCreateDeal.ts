import { clientApi } from '@nodifi/client-api';
import { CrmEnumsEntityType } from '@nodifi/types';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { CreateDealSchemaType } from '../../schemas/CreateDeal.schema';

export const useCreateDeal = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: async (data: CreateDealSchemaType) => {
      const { applicant, ...rest } = data;

      let individualApplicantId: string | undefined;
      let organisationApplicantId: string | undefined;

      if (applicant.isCreatingNew && applicant.type === CrmEnumsEntityType.Individual && applicant.newIndividual) {
        const newIndividual = await clientApi.post<App.Crm.Individuals.Data.Responses.IndividualData>('individuals', {
          firstName: applicant.newIndividual.firstName,
          middleName: applicant.newIndividual.middleName ?? null,
          lastName: applicant.newIndividual.lastName,
          phone: applicant.newIndividual.phone ?? null,
          email: applicant.newIndividual.email ?? null,
          duplicatesChecked: applicant.duplicatesChecked ?? false,
          isSoleTrader: applicant.newIndividual.isSoleTrader ?? false,
        });
        individualApplicantId = newIndividual.id;
      } else if (
        applicant.isCreatingNew &&
        applicant.type === CrmEnumsEntityType.Organisation &&
        applicant.newOrganisation
      ) {
        const newOrganisation = await clientApi.post<App.Crm.Organisations.Data.Responses.OrganisationData>(
          'organisations',
          {
            entityType: applicant.newOrganisation.entityType,
            trustType: applicant.newOrganisation.trustType ?? null,
            abn: applicant.newOrganisation.abn ?? null,
            acn: applicant.newOrganisation.acn ?? null,
            legalName: applicant.newOrganisation.legalName ?? null,
            businessName: applicant.newOrganisation.businessName ?? null,
            duplicatesChecked: applicant.duplicatesChecked ?? false,
          }
        );
        organisationApplicantId = newOrganisation.id;
      } else if (applicant.type === CrmEnumsEntityType.Individual) {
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
