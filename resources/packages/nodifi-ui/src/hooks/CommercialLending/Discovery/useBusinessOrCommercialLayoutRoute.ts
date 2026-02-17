import { useMatch } from 'react-router';

export const useBusinessOrCommercialLayoutRoute = () => {
  const isEntitiesRoute = useMatch('/applications/:application/entities/*');
  const isFeasibilityRoute = useMatch('/applications/:application/feasibility');
  const isCreditPapersRoute = useMatch('/applications/:application/credit-papers');

  const isRoute = isEntitiesRoute || isFeasibilityRoute || isCreditPapersRoute;

  return { isRoute };
};
