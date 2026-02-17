import { useMatch } from 'react-router';

export const useEntityStructureLayoutRoute = () => {
  const isCommercialEntityStructureRoute = useMatch(
    '/applications/:application/business/entity-structure/role-tree/:structure/:node/*'
  );
  const isEntityStructureCreateBusinessRoute = useMatch(
    '/applications/:application/business/entity-structure/role-tree/:structure/:node/business/create'
  );
  const isEntityStructureCreatePersonRoute = useMatch(
    '/applications/:application/business/entity-structure/role-tree/:structure/:node/person/create'
  );

  const isIndividualForBusinessStructureRoute = useMatch(
    '/applications/:application/individual/guarantor/role-tree/:structure/:node/*'
  );
  const isIndividualForBusinessCreateBusinessRoute = useMatch(
    '/applications/:application/individual/guarantor/role-tree/:structure/:node/business/create'
  );
  const isIndividualForBusinessCreatePersonRoute = useMatch(
    '/applications/:application/individual/guarantor/role-tree/:structure/:node/person/create'
  );

  const isRoute =
    isCommercialEntityStructureRoute ||
    isEntityStructureCreateBusinessRoute ||
    isEntityStructureCreatePersonRoute ||
    isIndividualForBusinessStructureRoute ||
    isIndividualForBusinessCreateBusinessRoute ||
    isIndividualForBusinessCreatePersonRoute;

  return { isRoute };
};
