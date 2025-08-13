import { useMatch } from 'react-router-dom';

export const useEntityStructureLayoutRoute = () => {
  const isCommercialEntityStructureRoute = useMatch(
    '/v2/applications/:application/business/entity-structure/role-tree/:structure/:node/*'
  );
  const isEntityStructureCreateBusinessRoute = useMatch(
    '/v2/applications/:application/business/entity-structure/role-tree/:structure/:node/business/create'
  );
  const isEntityStructureCreatePersonRoute = useMatch(
    '/v2/applications/:application/business/entity-structure/role-tree/:structure/:node/person/create'
  );

  const isIndividualForBusinessStructureRoute = useMatch(
    '/v2/applications/:application/individual/guarantor/role-tree/:structure/:node/*'
  );
  const isIndividualForBusinessCreateBusinessRoute = useMatch(
    '/v2/applications/:application/individual/guarantor/role-tree/:structure/:node/business/create'
  );
  const isIndividualForBusinessCreatePersonRoute = useMatch(
    '/v2/applications/:application/individual/guarantor/role-tree/:structure/:node/person/create'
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
