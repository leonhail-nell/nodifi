import { useMatch } from 'react-router-dom';

export const useEntitiesLayoutRoute = () => {
  const isEntityDetailsRoute = useMatch('/v2/applications/:application/entities/:structure/:node/*');

  const isRoute = isEntityDetailsRoute;

  return { isRoute };
};
