import { useMatch } from 'react-router-dom';

export const useEntityStructureLayoutRoute = () => {
  const isCommercialEntityStructureRoute = useMatch(
    '/v2/applications/:application/commercial-asset/entity-structure/role-tree/:structure/:node/*'
  );
  const isEntityStructureCreateBusinessRoute = useMatch(
    '/v2/applications/:application/commercial-asset/entity-structure/role-tree/:structure/:node/business/create'
  );
  const isEntityStructureCreatePersonRoute = useMatch(
    '/v2/applications/:application/commercial-asset/entity-structure/role-tree/:structure/:node/person/create'
  );

  const isRoute =
    isCommercialEntityStructureRoute || isEntityStructureCreateBusinessRoute || isEntityStructureCreatePersonRoute;

  return { isRoute };
};
