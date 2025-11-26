import { useMatch } from 'react-router';

export const useEntitiesLayoutRoute = () => {
  const isEntityDetailsRoute = useMatch('/v2/applications/:application/entities/:structure/:node/*');

  const isRoute = isEntityDetailsRoute;

  return { isRoute };
};
