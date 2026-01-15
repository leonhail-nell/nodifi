import { clientApi } from '@nodifi/client-api';
import { CrmDealsEnumRelatedContactType, TypeOfCrmDealsEnumRelatedContactType } from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';
import { Paginator } from '../types';

const ContactTypeRouteMap = {
  [CrmDealsEnumRelatedContactType.Individual]: 'individuals',
  [CrmDealsEnumRelatedContactType.Organisation]: 'organisations',
} as const;

interface UseGetRelatedContactsProps {
  application: string;
  type: TypeOfCrmDealsEnumRelatedContactType;
  searchTerm?: string;
  enabled?: boolean;
}

export const useGetRelatedContacts = ({
  application,
  type = CrmDealsEnumRelatedContactType.Individual,
  searchTerm,
  enabled = true,
}: UseGetRelatedContactsProps) => {
  return useQuery<
    Paginator<App.Crm.Deals.Data.Responses.IndividualData | App.Crm.Deals.Data.Responses.OrganisationData>
  >({
    queryKey: ['deals', application, 'related-contacts', 'search', ContactTypeRouteMap[type], searchTerm],
    queryFn: () =>
      clientApi.get(`deals/${application}/related-contacts/search/${ContactTypeRouteMap[type]}`, {
        search: searchTerm,
      }),
    enabled: !!application && enabled,
  });
};
