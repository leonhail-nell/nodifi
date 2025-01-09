import { useMatch } from 'react-router-dom';

export const useBusinessOrCommercialLayoutRoute = () => {
  const isEntitiesRoute = useMatch('/v2/applications/:application/entities/*');
  const isFeasibilityRoute = useMatch('/v2/applications/:application/feasibility');
  const isCreditPapersRoute = useMatch('/v2/applications/:application/credit-papers');

  const isRoute = isEntitiesRoute || isFeasibilityRoute || isCreditPapersRoute;

  return { isRoute };
};
