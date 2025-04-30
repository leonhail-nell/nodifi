import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

interface BoxTokenData {
  boxToken: string;
}

interface UseBoxTokenProps {
  folderId: string;
}

export const useBoxToken = ({ folderId }: UseBoxTokenProps) => {
  return {
    getBoxToken: useQuery<BoxTokenData>({
      queryKey: ['lender-resources', 'box-token', folderId],
      queryFn: () => clientApi.get('lender-resources/box-token', { folderId }),
    }),
  };
};
